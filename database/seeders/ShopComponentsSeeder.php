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
        ];

        foreach ($components as $componentData) {
            Component::firstOrCreate(
                ['component_name' => $componentData['component_name']],
                $componentData
            );
        }
    }
}
