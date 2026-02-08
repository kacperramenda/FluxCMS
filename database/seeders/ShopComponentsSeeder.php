<?php

namespace Database\Seeders;

use App\Models\Component;
use Illuminate\Database\Seeder;

class ShopComponentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $components = [
            [
                'name' => 'Siatka produktów',
                'component_name' => 'ProductGrid',
                'category' => 'Sklep',
                'image' => null,
                'fields_definition' => [
                    [
                        'name' => 'columns',
                        'type' => 'select',
                        'label' => 'Liczba kolumn',
                        'options' => [
                            ['value' => 2, 'label' => '2 kolumny'],
                            ['value' => 3, 'label' => '3 kolumny'],
                            ['value' => 4, 'label' => '4 kolumny'],
                        ],
                        'default' => 3,
                    ],
                    [
                        'name' => 'showFilters',
                        'type' => 'toggle',
                        'label' => 'Pokaż filtry',
                        'default' => true,
                    ],
                ],
            ],
            [
                'name' => 'Informacje o produkcie',
                'component_name' => 'ProductInfo',
                'category' => 'Sklep',
                'image' => null,
                'fields_definition' => [],
            ],
            [
                'name' => 'Koszyk',
                'component_name' => 'Cart',
                'category' => 'Sklep',
                'image' => null,
                'fields_definition' => [],
            ],
            [
                'name' => 'Zamówienie',
                'component_name' => 'Checkout',
                'category' => 'Sklep',
                'image' => null,
                'fields_definition' => [],
            ],
            [
                'name' => 'Potwierdzenie zamówienia',
                'component_name' => 'OrderConfirmation',
                'category' => 'Sklep',
                'image' => null,
                'fields_definition' => [],
            ],
        ];

        foreach ($components as $componentData) {
            $component = Component::firstOrCreate([
                'component_name' => $componentData['component_name']
            ], $componentData);

            // Ensure responsive columns fields exist for ProductGrid (idempotent update)
            if ($component->component_name === 'ProductGrid') {
                $fields = $component->fields_definition ?? [];

                // Helper to check if field exists
                $exists = fn($name) => collect($fields)->contains(fn($f) => ($f['name'] ?? null) === $name);

                $responsiveFields = [
                    [
                        'name' => 'columnsDesktop',
                        'type' => 'select',
                        'label' => 'Kolumny (desktop)',
                        'options' => array_map(fn($n) => ['value' => $n, 'label' => "{$n} kolumn"], [1, 2, 3, 4, 5, 6]),
                        'default' => 4,
                    ],
                    [
                        'name' => 'columnsTablet',
                        'type' => 'select',
                        'label' => 'Kolumny (tablet)',
                        'options' => array_map(fn($n) => ['value' => $n, 'label' => "{$n} kolumn"], [1, 2, 3, 4, 5, 6]),
                        'default' => 3,
                    ],
                    [
                        'name' => 'columnsMobile',
                        'type' => 'select',
                        'label' => 'Kolumny (mobile)',
                        'options' => array_map(fn($n) => ['value' => $n, 'label' => "{$n} kolumn"], [1, 2, 3, 4, 5, 6]),
                        'default' => 1,
                    ],
                ];

                $changed = false;
                foreach ($responsiveFields as $field) {
                    if (! $exists($field['name'])) {
                        $fields[] = $field;
                        $changed = true;
                    }
                }

                if ($changed) {
                    $component->fields_definition = $fields;
                    $component->save();
                }
            }
        }
    }
}
