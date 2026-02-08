<?php

namespace Database\Seeders;

use App\Models\ThemeSettings;
use Illuminate\Database\Seeder;

class ThemeSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ThemeSettings::firstOrCreate(
            ['id' => 1],
            [
                // Kolory
                'color_primary' => '#3b82f6', // blue-500
                'color_secondary' => '#8b5cf6', // violet-500
                'color_accent' => '#f59e0b', // amber-500
                'color_success' => '#10b981', // green-500
                'color_warning' => '#f59e0b', // amber-500
                'color_error' => '#ef4444', // red-500
                'color_info' => '#3b82f6', // blue-500

                // Kolory tła i tekstu
                'color_background' => '#ffffff',
                'color_background_secondary' => '#f9fafb', // gray-50
                'color_text' => '#111827', // gray-900
                'color_text_secondary' => '#6b7280', // gray-500

                // Typografia - Czcionki
                'font_family_heading' => 'Inter, system-ui, sans-serif',
                'font_family_body' => 'Inter, system-ui, sans-serif',
                'auto_load_google_fonts' => true,

                // Typografia - Rozmiary nagłówków
                'font_size_h1' => 3.75, // 60px
                'font_size_h2' => 3.00, // 48px
                'font_size_h3' => 2.25, // 36px
                'font_size_h4' => 1.875, // 30px
                'font_size_h5' => 1.5, // 24px
                'font_size_h6' => 1.25, // 20px

                // Typografia - Rozmiary tekstu
                'font_size_base' => 1.00, // 16px
                'font_size_small' => 0.875, // 14px
                'font_size_large' => 1.125, // 18px

                // Typografia - Wagi czcionek
                'font_weight_heading' => 700, // bold
                'font_weight_body' => 400, // normal
                'font_weight_bold' => 600, // semibold

                // Typografia - Line height
                'line_height_heading' => 1.2,
                'line_height_body' => 1.6,

                // Spacing
                'spacing_base' => 1.00, // 16px
                'spacing_section' => 5.00, // 80px

                // Border Radius
                'border_radius_small' => 0.25, // 4px
                'border_radius_medium' => 0.5, // 8px
                'border_radius_large' => 1.0, // 16px

                // Inne
                'button_style' => 'rounded',
                'max_content_width' => 1280,
            ]
        );
    }
}
