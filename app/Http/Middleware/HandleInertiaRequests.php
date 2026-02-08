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
        // Create a version hash based on theme and settings last update
        $themeUpdated = \App\Models\ThemeSettings::first()?->updated_at?->timestamp ?? 0;
        $settingsUpdated = \App\Models\Settings::first()?->updated_at?->timestamp ?? 0;
        $navUpdated = \App\Models\Navigation::max('updated_at') ?? 0;
        
        // Combine with parent version (usually mix-manifest or vite manifest)
        return md5(parent::version($request) . $themeUpdated . $settingsUpdated . $navUpdated);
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
                        // Sprawdź czy koszyk z ikoną już nie istnieje
                        $hasCartIcon = collect($items)->contains(function ($item) {
                            return isset($item['icon']) && $item['icon'] === 'cart';
                        });

                        if (!$hasCartIcon) {
                            // Znajdź maksymalną kolejność w menu
                            $maxOrder = collect($items)->max('order') ?? 0;

                            // Znajdź następny wolny ID (największy ID + 1)
                            $maxId = collect($items)->pluck('id')->filter()->map(fn($id) => (int)$id)->max() ?? 0;

                            $items[] = [
                                'id' => (string)($maxId + 1),
                                'label' => 'Koszyk',
                                'type' => 'custom',
                                'url' => '/koszyk',
                                'icon' => 'cart',
                                'parent_id' => null, // Element główny
                                'order' => $maxOrder + 1, // Na końcu menu
                            ];
                        }
                    }
                }

                return $menus;
            }),
            'settings' => \Illuminate\Support\Facades\Cache::remember('global_settings', 3600, function () {
                return \App\Models\Settings::get();
            }),
            'theme' => \App\Models\ThemeSettings::first() ?? \App\Models\ThemeSettings::create([]),
        ]);
    }
}
