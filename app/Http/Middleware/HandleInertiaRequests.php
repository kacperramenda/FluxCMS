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

                return $menus;
            }),
            'settings' => \Illuminate\Support\Facades\Cache::remember('global_settings', 3600, function () {
                return \App\Models\Settings::get();
            }),
            'theme' => \App\Models\ThemeSettings::first() ?? \App\Models\ThemeSettings::create([]),
        ]);
    }
}
