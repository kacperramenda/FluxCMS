<?php

use App\Models\Settings;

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
