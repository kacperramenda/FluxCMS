<?php

namespace Database\Seeders;

use App\Models\ShopPage;
use Illuminate\Database\Seeder;

class ShopPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $shopPages = [
            [
                'name' => 'Sklep',
                'slug' => 'sklep',
                'type' => 'shop',
                'content' => [
                    [
                        'id' => uniqid(),
                        'type' => 'ProductGrid',
                        'data' => [
                            'columns' => 3,
                            'showFilters' => true,
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Produkt',
                'slug' => 'produkt',
                'type' => 'product',
                'content' => [
                    [
                        'id' => uniqid(),
                        'type' => 'ProductInfo',
                        'data' => [],
                    ],
                ],
            ],
            [
                'name' => 'Koszyk',
                'slug' => 'koszyk',
                'type' => 'cart',
                'content' => [
                    [
                        'id' => uniqid(),
                        'type' => 'Cart',
                        'data' => [],
                    ],
                ],
            ],
            [
                'name' => 'Zamówienie',
                'slug' => 'zamowienie',
                'type' => 'checkout',
                'content' => [
                    [
                        'id' => uniqid(),
                        'type' => 'Checkout',
                        'data' => [],
                    ],
                ],
            ],
            [
                'name' => 'Dziękujemy za zamówienie',
                'slug' => 'dziekujemy-za-zamowienie',
                'type' => 'order-confirmation',
                'content' => [
                    [
                        'id' => uniqid(),
                        'type' => 'OrderConfirmation',
                        'data' => [],
                    ],
                ],
            ],
        ];

        foreach ($shopPages as $pageData) {
            ShopPage::firstOrCreate(
                ['slug' => $pageData['slug']],
                $pageData
            );
        }
    }
}
