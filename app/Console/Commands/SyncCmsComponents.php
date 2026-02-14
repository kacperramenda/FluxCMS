<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Component;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SyncCmsComponents extends Command
{
    protected $signature = 'cms:sync';
    protected $description = 'Synchronizuje komponenty Vue (Props + Metadata + Magic Types) do bazy danych';

    public function handle()
    {
        $vuePaths = [
            resource_path('js/Components/PageBlocks'),
            resource_path('js/Components/PageBlocks2'),
        ];

        $files = [];
        foreach ($vuePaths as $vuePath) {
            if (!File::exists($vuePath)) {
                $this->warn("Folder $vuePath nie istnieje, pomijam.");
                continue;
            }
            $files = array_merge($files, File::files($vuePath));
        }

        if (empty($files)) {
            $this->error('Nie znaleziono żadnych plików komponentów!');
            return;
        }

        foreach ($files as $file) {
            if ($file->getExtension() !== 'vue') continue;

            $content = File::get($file);
            $filename = $file->getFilenameWithoutExtension();

            // 1. Metadane (Nagłówek pliku)
            $metadata = $this->parseMetadata($content);
            $displayName = $metadata['name'] ?? Str::headline($filename);
            $category = $metadata['category'] ?? 'content';

            // 2. Propsy z Magicznymi Komentarzami
            $props = $this->parseVueProps($content);

            $generatedFields = [];
            foreach ($props as $prop) {
                $name = $prop['name'];
                $vueType = $prop['vueType'];
                $forcedType = $prop['forcedType']; // Typ z komentarza (np. 'rich_text')
                $customLabel = $prop['customLabel']; // Polska nazwa z komentarza

                // Logika wyboru typu pola:
                // 1. Jeśli jest komentarz // type: rich_text -> Użyj go
                // 2. Jeśli nie ma -> Zgaduj po nazwie (inferFieldType)
                $finalType = $forcedType
                    ? strtolower($forcedType)
                    : $this->inferFieldType($name, $vueType);

                // Użyj polskiej nazwy z komentarza lub wygeneruj z klucza
                $finalLabel = $customLabel
                    ? $customLabel
                    : Str::title(Str::snake($name, ' '));

                $generatedFields[] = [
                    'name' => $name,
                    'label' => $finalLabel,
                    'type' => $finalType,
                ];
            }

            // 3. Zapis do bazy
            Component::updateOrCreate(
                ['component_name' => $filename],
                [
                    'name' => $displayName,
                    'category' => $category,
                    'fields_definition' => $generatedFields,
                ]
            );

            $this->info("Zsynchronizowano: $displayName ($filename)");
        }

        $this->info("Gotowe!");
    }

    private function parseMetadata(string $content): array
    {
        $metadata = [];

        // Szuka bloku komentarza HTML <!-- ... -->
        if (preg_match('/<!--\s*(.*?)\s*-->/s', $content, $blockMatch)) {
            if (!isset($blockMatch[1])) return [];
            $commentContent = $blockMatch[1];
            $pattern = '/^\s*([a-zA-Z_]+)\s*:\s*["\']?(.*?)["\']?\s*$/m';

            if (preg_match_all($pattern, $commentContent, $lines, PREG_SET_ORDER)) {
                foreach ($lines as $line) {
                    $key = strtolower($line[1]);
                    $value = trim($line[2]);
                    if (in_array($key, ['name', 'component_name'])) $metadata['name'] = $value;
                    if ($key === 'category') $metadata['category'] = $value;
                }
            }
        }
        return $metadata;
    }

    private function parseVueProps(string $content): array
    {
        // Wyciągamy wnętrze defineProps
        preg_match('/defineProps\(\s*(\{[\s\S]*?\})\s*\)/', $content, $matches);
        if (!isset($matches[1])) return [];

        $propsString = $matches[1];
        $results = [];

        // Split by lines to process each prop separately
        $lines = explode("\n", $propsString);

        foreach ($lines as $line) {
            // Match prop definition: name: Type, // comments
            // This pattern ensures we only match actual prop declarations
            if (!preg_match('/^\s*(\w+)\s*:\s*/', $line, $nameMatch)) {
                continue; // Skip lines without prop declarations
            }

            $name = $nameMatch[1];
            $vueType = 'String'; // default

            // Extract Vue type (Boolean, String, {type: X}, [Type1, Type2], etc.)
            if (preg_match('/:\s*\{\s*type\s*:\s*(\w+)/i', $line, $typeMatch)) {
                // Object syntax: { type: String, default: ... }
                $vueType = $typeMatch[1];
            } elseif (preg_match('/:\s*\[([^\]]+)\]/i', $line, $arrayMatch)) {
                // Array syntax: [Boolean, String, Number]
                $types = preg_split('/\s*,\s*/', trim($arrayMatch[1]));
                $vueType = trim($types[0]);
            } elseif (preg_match('/:\s*(\w+)\s*(?:,|\/\/|$)/i', $line, $simpleMatch)) {
                // Simple syntax: String, Boolean, etc.
                $vueType = $simpleMatch[1];
            }

            // Extract forced type from comment: // type: rich_text
            $forcedType = null;
            if (preg_match('/\/\/.*?type:\s*([a-zA-Z_]+)/i', $line, $forceMatch)) {
                $forcedType = $forceMatch[1];
            }

            // Extract custom label from comment: // name: Polish Label
            $customLabel = null;
            if (preg_match('/\/\/.*?name:\s*([^\|\/\n]+)/i', $line, $labelMatch)) {
                $customLabel = trim($labelMatch[1]);
            }

            $results[] = [
                'name' => $name,
                'vueType' => $vueType,
                'forcedType' => $forcedType,
                'customLabel' => $customLabel,
            ];
        }

        return $results;
    }

    private function inferFieldType(string $name, string $vueType): string
    {
        $lowerName = strtolower($name);

        // 1. Obrazki
        if (
            str_contains($lowerName, 'image') ||
            str_contains($lowerName, 'photo') ||
            str_contains($lowerName, 'bg') ||
            str_contains($lowerName, 'background') ||
            str_contains($lowerName, 'banner') ||
            str_contains($lowerName, 'thumbnail') ||
            str_contains($lowerName, 'src')
        ) {
            return 'image';
        }

        // 2. Toggle
        if ($vueType === 'Boolean') return 'toggle';

        // 3. Kolor
        if (str_contains($lowerName, 'color')) return 'color';

        // 4. RICH TEXT (Wysiwyg) - priorytet nad textarea
        // Jeśli pole nazywa się 'content', 'body' lub zawiera 'html'/'wysiwyg'
        if (
            $lowerName === 'content' ||
            $lowerName === 'body' ||
            str_contains($lowerName, 'html') ||
            str_contains($lowerName, 'wysiwyg')
        ) {
            return 'rich_text';
        }

        // 5. Textarea (Zwykły tekst wielowierszowy)
        // Jeśli pole to opis, streszczenie itp.
        if (
            str_contains($lowerName, 'description') ||
            str_contains($lowerName, 'subtitle') ||
            str_contains($lowerName, 'intro') ||
            str_contains($lowerName, 'summary')
        ) {
            return 'textarea';
        }

        // 6. Select
        if ($lowerName === 'alignment' || str_contains($lowerName, 'opacity')) return 'select';

        // Domyślnie zwykły input
        return 'text';
    }
}
