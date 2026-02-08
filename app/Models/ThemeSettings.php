<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ThemeSettings extends Model
{
    protected $fillable = [
        // Kolory
        'color_primary',
        'color_secondary',
        'color_accent',
        'color_success',
        'color_warning',
        'color_error',
        'color_info',
        'color_background',
        'color_background_secondary',
        'color_text',
        'color_text_secondary',

        // Typografia - Czcionki
        'font_family_heading',
        'font_heading_url',
        'font_family_body',
        'font_body_url',
        'auto_load_google_fonts',

        // Typografia - Rozmiary nagłówków
        'font_size_h1',
        'font_size_h2',
        'font_size_h3',
        'font_size_h4',
        'font_size_h5',
        'font_size_h6',

        // Typografia - Rozmiary tekstu
        'font_size_base',
        'font_size_small',
        'font_size_large',

        // Typografia - Wagi czcionek
        'font_weight_heading',
        'font_weight_body',
        'font_weight_bold',

        // Typografia - Line height
        'line_height_heading',
        'line_height_body',

        // Spacing
        'spacing_base',
        'spacing_section',

        // Border Radius
        'border_radius_small',
        'border_radius_medium',
        'border_radius_large',

        // Inne
        'button_style',
        'max_content_width',
    ];

    protected $casts = [
        'font_size_h1' => 'float',
        'font_size_h2' => 'float',
        'font_size_h3' => 'float',
        'font_size_h4' => 'float',
        'font_size_h5' => 'float',
        'font_size_h6' => 'float',
        'font_size_base' => 'float',
        'font_size_small' => 'float',
        'font_size_large' => 'float',
        'font_weight_heading' => 'integer',
        'font_weight_body' => 'integer',
        'font_weight_bold' => 'integer',
        'line_height_heading' => 'float',
        'line_height_body' => 'float',
        'spacing_base' => 'float',
        'spacing_section' => 'float',
        'border_radius_small' => 'float',
        'border_radius_medium' => 'float',
        'border_radius_large' => 'float',
        'max_content_width' => 'integer',
        'auto_load_google_fonts' => 'boolean',
    ];

    protected static function booted()
    {
        static::saved(function () {
            \Illuminate\Support\Facades\Cache::forget('theme_settings');
            // Clear all page caches since theme affects all pages
            clearCmsCache();
        });

        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('theme_settings');
            clearCmsCache();
        });
    }

    /**
     * Pobierz ustawienia motywu jako CSS variables
     */
    public function toCssVariables(): string
    {
        $vars = [];

        // Kolory
        $vars[] = "--color-primary: {$this->color_primary};";
        $vars[] = "--color-secondary: {$this->color_secondary};";
        $vars[] = "--color-accent: {$this->color_accent};";
        $vars[] = "--color-success: {$this->color_success};";
        $vars[] = "--color-warning: {$this->color_warning};";
        $vars[] = "--color-error: {$this->color_error};";
        $vars[] = "--color-info: {$this->color_info};";
        $vars[] = "--color-background: {$this->color_background};";
        $vars[] = "--color-background-secondary: {$this->color_background_secondary};";
        $vars[] = "--color-text: {$this->color_text};";
        $vars[] = "--color-text-secondary: {$this->color_text_secondary};";

        // Typografia
        $vars[] = "--font-family-heading: {$this->font_family_heading};";
        $vars[] = "--font-family-body: {$this->font_family_body};";

        // Rozmiary nagłówków
        $vars[] = "--font-size-h1: {$this->font_size_h1}rem;";
        $vars[] = "--font-size-h2: {$this->font_size_h2}rem;";
        $vars[] = "--font-size-h3: {$this->font_size_h3}rem;";
        $vars[] = "--font-size-h4: {$this->font_size_h4}rem;";
        $vars[] = "--font-size-h5: {$this->font_size_h5}rem;";
        $vars[] = "--font-size-h6: {$this->font_size_h6}rem;";

        // Rozmiary tekstu
        $vars[] = "--font-size-base: {$this->font_size_base}rem;";
        $vars[] = "--font-size-small: {$this->font_size_small}rem;";
        $vars[] = "--font-size-large: {$this->font_size_large}rem;";

        // Wagi czcionek
        $vars[] = "--font-weight-heading: {$this->font_weight_heading};";
        $vars[] = "--font-weight-body: {$this->font_weight_body};";
        $vars[] = "--font-weight-bold: {$this->font_weight_bold};";

        // Line height
        $vars[] = "--line-height-heading: {$this->line_height_heading};";
        $vars[] = "--line-height-body: {$this->line_height_body};";

        // Spacing
        $vars[] = "--spacing-base: {$this->spacing_base}rem;";
        $vars[] = "--spacing-section: {$this->spacing_section}rem;";

        // Border Radius
        $vars[] = "--border-radius-sm: {$this->border_radius_small}rem;";
        $vars[] = "--border-radius-md: {$this->border_radius_medium}rem;";
        $vars[] = "--border-radius-lg: {$this->border_radius_large}rem;";

        // Inne
        $vars[] = "--max-content-width: {$this->max_content_width}px;";

        return implode("\n", $vars);
    }

    /**
     * Pobierz linki do czcionek
     */
    public function getFontLinks(): array
    {
        $links = [];

        if (!$this->auto_load_google_fonts) {
            // Użyj custom URLs jeśli auto load jest wyłączony
            if ($this->font_heading_url) {
                $links[] = $this->font_heading_url;
            }
            if ($this->font_body_url && $this->font_body_url !== $this->font_heading_url) {
                $links[] = $this->font_body_url;
            }
            return $links;
        }

        // Auto-generowanie Google Fonts URLs
        $fonts = [];

        // Wyciągnij nazwę czcionki (bez fallbacks)
        $headingFont = $this->extractFontName($this->font_family_heading);
        $bodyFont = $this->extractFontName($this->font_family_body);

        // Zbierz unikalne czcionki i ich wagi
        if ($headingFont) {
            $fonts[$headingFont] = $fonts[$headingFont] ?? [];
            $fonts[$headingFont][] = $this->font_weight_heading;
        }

        if ($bodyFont) {
            $fonts[$bodyFont] = $fonts[$bodyFont] ?? [];
            $fonts[$bodyFont][] = $this->font_weight_body;
            $fonts[$bodyFont][] = $this->font_weight_bold;
        }

        // Generuj Google Fonts URL
        if (!empty($fonts)) {
            $fontParams = [];
            foreach ($fonts as $fontName => $weights) {
                $uniqueWeights = array_unique($weights);
                sort($uniqueWeights);
                $fontParams[] = str_replace(' ', '+', $fontName) . ':wght@' . implode(';', $uniqueWeights);
            }

            if (!empty($fontParams)) {
                $links[] = 'https://fonts.googleapis.com/css2?family=' . implode('&family=', $fontParams) . '&display=swap';
            }
        }

        // Dodaj custom URLs jeśli są podane
        if ($this->font_heading_url) {
            $links[] = $this->font_heading_url;
        }
        if ($this->font_body_url && $this->font_body_url !== $this->font_heading_url) {
            $links[] = $this->font_body_url;
        }

        return $links;
    }

    /**
     * Wyciąga nazwę czcionki z font-family (bez fallbacks)
     */
    protected function extractFontName(?string $fontFamily): ?string
    {
        if (!$fontFamily) {
            return null;
        }

        // Usuń wszystko po przecinku (fallback fonts)
        $parts = explode(',', $fontFamily);
        $primaryFont = trim($parts[0]);

        // Usuń cudzysłowy jeśli są
        $primaryFont = trim($primaryFont, "'\"");

        // Ignoruj generic fonts
        $genericFonts = ['system-ui', 'sans-serif', 'serif', 'monospace', 'cursive', 'fantasy'];
        if (in_array(strtolower($primaryFont), $genericFonts)) {
            return null;
        }

        return $primaryFont;
    }
}
