<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Component;
use App\Services\CmsComponentRegistry;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SyncCmsComponents extends Command
{
    protected $signature = 'cms:sync';
    protected $description = 'Synchronizuje komponenty Vue (Props + Metadata HTML) do bazy danych';

    public function handle()
    {
        $vuePath = resource_path('js/Components/PageBlocks');

        if (!File::exists($vuePath)) {
            $this->error("Folder $vuePath nie istnieje!");
            return;
        }

        $files = File::files($vuePath);
        $commonFields = CmsComponentRegistry::getCommonFields();

        foreach ($files as $file) {
            if ($file->getExtension() !== 'vue') continue;

            $content = File::get($file);
            $filename = $file->getFilenameWithoutExtension(); // np. HeroSection

            // 1. Parsowanie Metadanych z komentarza HTML
            $metadata = $this->parseMetadata($content);

            // Logika nazw:
            // 'name' w bazie = Display Name (np. "Prosty Hero")
            // 'component_name' w bazie = Nazwa pliku (np. HeroSection)
            $displayName = $metadata['name'] ?? Str::headline($filename);
            $category = $metadata['category'] ?? 'content';

            // 2. Parsowanie Propsów
            $props = $this->parseVueProps($content);

            $generatedFields = [];
            foreach ($props as $propName => $propType) {
                // Pomijamy pola, które są w CommonFields
                $isCommon = collect($commonFields)->contains('name', $propName);
                if ($isCommon) continue;

                $generatedFields[] = [
                    'name' => $propName,
                    'label' => Str::title(Str::snake($propName, ' ')),
                    'type' => $this->inferFieldType($propName, $propType),
                ];
            }

            // Dodanie pól wspólnych (marginesy, paddingi)
            $existingNames = array_column($generatedFields, 'name');
            foreach ($commonFields as $common) {
                if (!in_array($common['name'], $existingNames)) {
                    $generatedFields[] = $common;
                }
            }

            // 3. Zapis do bazy
            Component::updateOrCreate(
                ['component_name' => $filename], // Klucz techniczny (zawsze nazwa pliku)
                [
                    'name' => $displayName,      // Nazwa wyświetlana
                    'category' => $category,
                    'fields_definition' => $generatedFields,
                ]
            );

            $this->info("Zsynchronizowano: $displayName ($filename.vue)");
        }

        $this->info("Gotowe!");
    }

    /**
     * Parsuje blok komentarza HTML */
    private function parseMetadata(string $content): array
    {
        $metadata = [];

        // KROK 1: Znajdź pierwszy blok komentarza HTML
        // [\s\S]*? - łapie wszystko (w tym nowe linie), leniwie
        if (preg_match('/<!--([\s\S]*?)-->/', $content, $blockMatch)) {
            $commentContent = $blockMatch[1];

            // KROK 2: Wewnątrz komentarza szukaj par klucz: "wartość"
            // ^\s* -> początek linii (z wcięciami)
            // ([a-zA-Z_]+) -> klucz
            // \s*:\s* -> dwukropek
            // ["']?(.*?)["']? -> wartość (opcjonalne cudzysłowy)
            $pattern = '/^\s*([a-zA-Z_]+)\s*:\s*["\']?(.*?)["\']?\s*$/m';

            if (preg_match_all($pattern, $commentContent, $lines, PREG_SET_ORDER)) {
                foreach ($lines as $line) {
                    $key = strtolower($line[1]);
                    $value = trim($line[2]);

                    if ($key === 'component_name' || $key === 'name') {
                        $metadata['name'] = $value;
                    }
                    if ($key === 'category') {
                        $metadata['category'] = $value;
                    }
                    if ($key === 'icon') {
                        $metadata['icon'] = $value;
                    }
                }
            }
        }

        return $metadata;
    }

    private function parseVueProps(string $content): array
    {
        preg_match('/defineProps\(\s*(\{[\s\S]*?\})\s*\)/', $content, $matches);
        if (!isset($matches[1])) return [];

        $propsString = $matches[1];
        $props = [];
        preg_match_all('/(\w+)\s*:\s*({[^}]+}|[\w]+)/', $propsString, $matches, PREG_SET_ORDER);

        foreach ($matches as $match) {
            $name = $match[1];
            $definition = $match[2];
            $type = trim($definition);
            if (str_contains($definition, '{')) {
                preg_match('/type\s*:\s*(\w+)/', $definition, $typeMatch);
                $type = $typeMatch[1] ?? 'String';
            }
            $props[$name] = $type;
        }
        return $props;
    }

    private function inferFieldType(string $name, string $vueType): string
    {
        $lowerName = strtolower($name);
        if ($vueType === 'Boolean') return 'toggle';
        if (str_contains($lowerName, 'image') || str_contains($lowerName, 'photo')) return 'image';
        if (str_contains($lowerName, 'color')) return 'color';
        if (str_contains($lowerName, 'description') || str_contains($lowerName, 'content')) return 'textarea';
        if ($lowerName === 'alignment' || str_contains($lowerName, 'opacity')) return 'select';
        return 'text';
    }
}
