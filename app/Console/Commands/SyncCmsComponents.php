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
        $vuePath = resource_path('js/Components/PageBlocks');

        if (!File::exists($vuePath)) {
            $this->error("Folder $vuePath nie istnieje!");
            return;
        }

        $files = File::files($vuePath);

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

        // Updated pattern to capture name and type from comments
        $pattern = '/(\w+)\s*:\s*(?:{[^}]+}|[\w\[\]]+)(?:.*?\/\/\s*(?:type:\s*([a-zA-Z_]+))?\s*(?:\|\s*)?(?:name:\s*([^\|\/\n]+))?)?/i';

        preg_match_all($pattern, $propsString, $matches, PREG_SET_ORDER);

        foreach ($matches as $match) {
            $name = $match[1];
            $forcedType = isset($match[2]) && $match[2] ? $match[2] : null;
            $customLabel = isset($match[3]) && $match[3] ? trim($match[3]) : null;

            $results[] = [
                'name' => $name,
                'vueType' => 'String',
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
