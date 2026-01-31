<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return array_merge(parent::share($request), [
            'menus' => \Illuminate\Support\Facades\Cache::remember('global_menus', 3600, function () {
                // Pobieramy tylko potrzebne pola i indeksujemy po 'handle'
                $menus = \App\Models\Navigation::all(['handle', 'items'])
                    ->keyBy('handle')
                    ->map->items
                    ->toArray();
                
                // Dodaj link do koszyka automatycznie jeśli sklep jest włączony
                if (settings('enable_ecommerce', false)) {
                    foreach ($menus as $handle => &$items) {
                        // Sprawdź czy koszyk już nie istnieje
                        $hasCart = collect($items)->contains(function($item) {
                            return isset($item['url']) && $item['url'] === '/koszyk';
                        });
                        
                        if (!$hasCart) {
                            $items[] = [
                                'label' => 'Koszyk',
                                'type' => 'custom',
                                'url' => '/koszyk',
                                'icon' => 'cart', // Opcjonalna ikona
                            ];
                        }
                    }
                }
                
                return $menus;
            }),
        ]);
    }
}
