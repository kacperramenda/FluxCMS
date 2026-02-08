# System Ustawień Motywu - Podsumowanie implementacji

## Co zostało zaimplementowane

System ustawień motywu dla FluxCMS został w pełni zintegrowany, umożliwiając łatwe dostosowanie wyglądu witryny z poziomu panelu administratora.

## Nowe pliki

### Backend (PHP/Laravel)

1. **Migracja**
    - `database/migrations/2026_02_08_133645_create_theme_settings_table.php`
    - Tabela z wszystkimi ustawieniami motywu (kolory, czcionki, rozmiary, itp.)

2. **Model**
    - `app/Models/ThemeSettings.php`
    - Model z pełną obsługą cache i metodą `toCssVariables()`

3. **Zasób Filament**
    - `app/Filament/Resources/ThemeSettings/ThemeSettingsResource.php`
    - `app/Filament/Resources/ThemeSettings/Pages/ManageThemeSettings.php`
    - `app/Filament/Resources/ThemeSettings/Schemas/ThemeSettingsForm.php`

4. **Seeder**
    - `database/seeders/ThemeSettingsSeeder.php`
    - Domyślne ustawienia motywu

5. **Helper**
    - Zaktualizowany `app/Helpers/settings.php`
    - Nowa funkcja `theme()` do łatwego dostępu do ustawień

### Frontend (Vue.js)

1. **Composable**
    - `resources/js/composables/useTheme.js`
    - Pełna obsługa theme settings w komponentach Vue

2. **Zaktualizowane komponenty**
    - `resources/js/Layouts/MainLayout.vue` - dodane CSS variables
    - `resources/js/Components/PageBlocks/Hero.vue` - wykorzystanie theme
    - `resources/js/Components/PageBlocks/CTA.vue` - wykorzystanie theme
    - `resources/js/Components/PageBlocks/Section.vue` - wykorzystanie theme

3. **CSS**
    - Zaktualizowany `resources/css/app.css` - bazowe style z CSS variables

### Dokumentacja

- `THEME_SETTINGS.md` - pełna dokumentacja systemu ustawień motywu

## Jak używać

### W panelu administratora

1. Zaloguj się do panelu administratora
2. Przejdź do **Witryna → Motyw**
3. Dostosuj ustawienia w zakładkach:
    - **Kolory** - paleta kolorów
    - **Typografia** - czcionki i rozmiary
    - **Odstępy** - spacing i border radius
    - **Komponenty** - style przycisków i szerokość

### W kodzie Vue.js

```vue
<script setup>
import { useTheme } from "@/composables/useTheme";

const { cssVariables, buttonClasses, headingClasses, getColor, getFontSize } =
    useTheme();
</script>

<template>
    <div :style="cssVariables">
        <h1
            :style="{
                fontFamily: headingClasses.fontFamily,
                fontSize: 'var(--font-size-h1)',
            }"
        >
            Tytuł
        </h1>

        <button
            :class="buttonClasses"
            :style="{ backgroundColor: getColor('primary') }"
        >
            Przycisk
        </button>
    </div>
</template>
```

### W kodzie PHP/Blade

```php
// Pobierz całe ustawienia
$theme = theme();

// Pobierz konkretną wartość
$primaryColor = theme('color_primary');

// CSS variables
$cssVars = theme()->toCssVariables();
```

## Dostępne ustawienia

### Kolory

- Primary, Secondary, Accent
- Success, Warning, Error, Info
- Background, Background Secondary
- Text, Text Secondary

### Typografia

- Font Family (Heading, Body)
- Font Sizes (H1-H6, Base, Small, Large)
- Font Weights (Heading, Body, Bold)
- Line Heights (Heading, Body)

### Spacing & Layout

- Base Spacing
- Section Spacing
- Border Radius (Small, Medium, Large)
- Max Content Width

### Komponenty

- Button Style (Rounded, Square, Pill)

## Middleware i Share Data

Ustawienia motywu są automatycznie dostępne we wszystkich komponentach Inertia poprzez:

- `app/Http/Middleware/HandleInertiaRequests.php`

Dane są cache'owane przez 1 godzinę i automatycznie czyszczone po zapisie zmian.

## CSS Variables

Po zastosowaniu `cssVariables` w komponencie masz dostęp do:

```css
--color-primary
--color-secondary
--color-accent
--font-family-heading
--font-family-body
--font-size-h1 do --font-size-h6
--font-size-base
--spacing-base
--spacing-section
--border-radius-sm, -md, -lg
--max-content-width
/* i wiele innych... */
```

## Resetowanie do domyślnych

W panelu administratora znajduje się przycisk **"Przywróć domyślne"**, który resetuje wszystkie ustawienia.

## Cache

- Cache key: `theme_settings`
- TTL: 3600 sekund (1 godzina)
- Automatyczne czyszczenie przy zapisie/usunięciu

## Rozszerzanie systemu

Aby dodać nowe ustawienie:

1. Dodaj kolumnę w migracji
2. Dodaj pole do `$fillable` w modelu
3. Dodaj pole w formularzu Filament
4. Dodaj do seeder'a wartość domyślną
5. (Opcjonalnie) Dodaj do `toCssVariables()` w modelu
6. (Opcjonalnie) Dodaj do composable `useTheme.js`

## Best Practices

1. Używaj CSS variables tam gdzie to możliwe
2. Używaj composable `useTheme` dla bardziej złożonych przypadków
3. Zachowaj spójność w całej aplikacji
4. Testuj zmiany na różnych komponentach
5. Dokumentuj niestandardowe użycia

## Wsparcie

Dla pełnej dokumentacji zobacz `THEME_SETTINGS.md`.

---

**Status:** ✅ W pełni zaimplementowane i gotowe do użycia
**Data:** 8 lutego 2026
