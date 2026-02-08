# System Ustawień Motywu - FluxCMS

System ustawień motywu pozwala na łatwe dostosowanie wyglądu całej witryny z poziomu panelu administratora.

## Dostęp do ustawień

W panelu administratora przejdź do:
**Witryna → Motyw**

## Dostępne ustawienia

### 1. **Kolory**

#### Kolory główne

- **Kolor główny (Primary)** - główny kolor marki, używany dla przycisków, linków
- **Kolor drugorzędny (Secondary)** - dodatkowy kolor akcentujący
- **Kolor akcentujący (Accent)** - kolor dla wyróżnień i CTA

#### Kolory semantyczne

- **Sukces** - kolor dla komunikatów sukcesu
- **Ostrzeżenie** - kolor dla ostrzeżeń
- **Błąd** - kolor dla błędów
- **Informacja** - kolor dla informacji

#### Kolory tła i tekstu

- **Tło główne** - podstawowy kolor tła
- **Tło drugorzędne** - alternatywny kolor tła
- **Tekst główny** - podstawowy kolor tekstu
- **Tekst drugorzędny** - kolor dla mniej ważnych tekstów

### 2. **Typografia**

#### Czcionki

- **Czcionka nagłówków** - krój pisma dla wszystkich nagłówków (H1-H6)
- **Czcionka tekstu** - krój pisma dla treści

#### Rozmiary nagłówków (H1-H6)

Wszystkie rozmiary podawane są w `rem` (1rem = 16px)

- **H1**: 3.75rem (60px) - główny nagłówek
- **H2**: 3rem (48px)
- **H3**: 2.25rem (36px)
- **H4**: 1.875rem (30px)
- **H5**: 1.5rem (24px)
- **H6**: 1.25rem (20px)

#### Rozmiary tekstu

- **Podstawowy**: 1rem (16px)
- **Mały**: 0.875rem (14px)
- **Duży**: 1.125rem (18px)

#### Wagi czcionek

- **Waga nagłówków**: 100-900 (domyślnie 700 - bold)
- **Waga tekstu**: 100-600 (domyślnie 400 - normal)
- **Waga pogrubienia**: 500-800 (domyślnie 600 - semibold)

#### Wysokość linii (Line height)

- **Line height nagłówków**: 1.2
- **Line height tekstu**: 1.6

### 3. **Odstępy**

- **Odstęp bazowy**: podstawowy odstęp używany w komponencie (default: 1rem)
- **Odstęp między sekcjami**: odstęp między głównymi sekcjami strony (default: 5rem)

### 4. **Zaokrąglenia (Border Radius)**

- **Małe**: 0.25rem (4px)
- **Średnie**: 0.5rem (8px)
- **Duże**: 1rem (16px)

### 5. **Komponenty**

- **Styl przycisków**:
    - Zaokrąglone (rounded) - standardowe zaokrąglenia
    - Kwadratowe (square) - bez zaokrągleń
    - Pill - pełne zaokrąglenie
- **Maksymalna szerokość**: maksymalna szerokość kontenera treści (default: 1280px)

## Użycie w komponentach Vue

### Import composable

```javascript
import { useTheme } from "@/composables/useTheme";
```

### Podstawowe użycie

```javascript
const {
    theme, // obiekt z wszystkimi ustawieniami
    cssVariables, // obiekt z CSS variables
    buttonClasses, // klasy dla przycisków
    headingClasses, // style dla nagłówków
    bodyClasses, // style dla tekstu
    getColor, // funkcja do pobierania koloru
    getFontSize, // funkcja do pobierania rozmiaru czcionki
    getSpacing, // funkcja do pobierania odstępów
    getBorderRadius, // funkcja do pobierania zaokrągleń
} = useTheme();
```

### Przykłady użycia

#### 1. Zastosowanie CSS variables

```vue
<template>
    <div :style="cssVariables">
        <!-- Twoja treść -->
    </div>
</template>
```

#### 2. Użycie stylów nagłówków

```vue
<template>
    <h1
        :style="{
            fontFamily: headingClasses.fontFamily,
            fontWeight: headingClasses.fontWeight,
            lineHeight: headingClasses.lineHeight,
            fontSize: 'var(--font-size-h1)',
        }"
    >
        Mój nagłówek
    </h1>
</template>
```

#### 3. Stylowanie przycisków

```vue
<template>
    <Link
        :class="buttonClasses"
        :style="{
            backgroundColor: getColor('primary'),
            color: '#ffffff',
        }"
    >
        Przycisk
    </Link>
</template>
```

#### 4. Użycie konkretnych wartości

```vue
<script setup>
const { getColor, getFontSize, getSpacing } = useTheme();
</script>

<template>
    <section
        :style="{
            backgroundColor: getColor('background'),
            padding: getSpacing('section'),
        }"
    >
        <p
            :style="{
                fontSize: getFontSize('large'),
                color: getColor('text'),
            }"
        >
            Tekst
        </p>
    </section>
</template>
```

## Dostępne CSS Variables

Po zastosowaniu `cssVariables` masz dostęp do następujących zmiennych CSS:

### Kolory

```css
--color-primary
--color-secondary
--color-accent
--color-success
--color-warning
--color-error
--color-info
--color-background
--color-background-secondary
--color-text
--color-text-secondary
```

### Typografia

```css
--font-family-heading
--font-family-body
--font-size-h1 do --font-size-h6
--font-size-base
--font-size-small
--font-size-large
--font-weight-heading
--font-weight-body
--font-weight-bold
--line-height-heading
--line-height-body
```

### Spacing i Border Radius

```css
--spacing-base
--spacing-section
--border-radius-sm
--border-radius-md
--border-radius-lg
--max-content-width
```

### Użycie w CSS/SCSS

```vue
<style scoped>
.my-component {
    background-color: var(--color-primary);
    font-family: var(--font-family-heading);
    padding: var(--spacing-base);
    border-radius: var(--border-radius-md);
}

h2 {
    font-size: var(--font-size-h2);
    font-weight: var(--font-weight-heading);
    color: var(--color-text);
}
</style>
```

## Użycie w PHP/Blade (backend)

### Helper function

```php
// Pobierz cały obiekt ustawień motywu
$theme = theme();

// Pobierz konkretną wartość
$primaryColor = theme('color_primary');
$h1Size = theme('font_size_h1');

// Z wartością domyślną
$accentColor = theme('color_accent', '#f59e0b');
```

### Generowanie CSS variables

```php
// W kontrolerze lub blade
$cssVars = theme()->toCssVariables();
```

## Przywracanie domyślnych ustawień

W panelu administratora w sekcji **Motyw** znajduje się przycisk **"Przywróć domyślne"**, który resetuje wszystkie ustawienia do wartości początkowych.

## Cache

Ustawienia motywu są cache'owane przez 1 godzinę. Po zapisaniu zmian cache jest automatycznie czyszczony.

## Best Practices

1. **Używaj CSS variables** tam gdzie to możliwe - to najprostsze rozwiązanie
2. **Używaj composable useTheme** dla bardziej złożonych przypadków
3. **Zachowaj spójność** - używaj tych samych kolorów i rozmiarów w całej aplikacji
4. **Testuj zmiany** - sprawdź jak ustawienia wpływają na wszystkie komponenty
5. **Dokumentuj niestandardowe użycia** - jeśli tworzysz nowe komponenty, opisz jak używają theme

## Przykładowy komponent z pełną integracją

```vue
<script setup>
import { useTheme } from "@/composables/useTheme";
import { computed } from "vue";

const props = defineProps({
    title: String,
    content: String,
});

const { buttonClasses, headingClasses, getColor, getSpacing } = useTheme();

const sectionStyle = computed(() => ({
    paddingTop: getSpacing("section"),
    paddingBottom: getSpacing("section"),
    backgroundColor: getColor("background"),
}));
</script>

<template>
    <section :style="sectionStyle" class="px-6">
        <div class="max-w-screen-xl mx-auto">
            <h2
                :style="{
                    fontFamily: headingClasses.fontFamily,
                    fontWeight: headingClasses.fontWeight,
                    fontSize: 'var(--font-size-h2)',
                    color: getColor('text'),
                }"
                class="mb-6"
            >
                {{ title }}
            </h2>

            <p
                :style="{
                    fontSize: 'var(--font-size-base)',
                    color: getColor('text-secondary'),
                }"
                class="mb-8"
            >
                {{ content }}
            </p>

            <button
                :class="buttonClasses"
                :style="{
                    backgroundColor: getColor('primary'),
                    color: '#ffffff',
                }"
            >
                Dowiedz się więcej
            </button>
        </div>
    </section>
</template>
```

## Wsparcie

Jeśli masz pytania lub potrzebujesz pomocy z systemem ustawień motywu, skontaktuj się z zespołem deweloperskim.
