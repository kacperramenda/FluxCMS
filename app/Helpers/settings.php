<?php

use App\Models\Settings;
use App\Models\ThemeSettings;

if (!function_exists('settings')) {
    /**
     * Get settings value by key or entire settings object
     */
    function settings(?string $key = null, mixed $default = null): mixed
    {
        $settings = Settings::get();

        if (is_null($key)) {
            return $settings;
        }

        return $settings->{$key} ?? $default;
    }
}

if (!function_exists('theme')) {
    /**
     * Get theme settings value by key or entire theme settings object
     */
    function theme(?string $key = null, mixed $default = null): mixed
    {
        $themeSettings = \Illuminate\Support\Facades\Cache::remember('theme_settings', 3600, function () {
            return ThemeSettings::first() ?? ThemeSettings::create([]);
        });

        if (is_null($key)) {
            return $themeSettings;
        }

        return $themeSettings->{$key} ?? $default;
    }
}
