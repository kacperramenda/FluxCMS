import { usePage } from "@inertiajs/vue3";
import { computed } from "vue";

export function useTheme() {
    const page = usePage();
    const theme = computed(() => page.props.theme || {});

    // Generuj CSS variables na podstawie ustawień motywu
    const cssVariables = computed(() => {
        const t = theme.value;
        if (!t) return {};

        return {
            // Kolory
            "--color-primary": t.color_primary,
            "--color-secondary": t.color_secondary,
            "--color-accent": t.color_accent,
            "--color-success": t.color_success,
            "--color-warning": t.color_warning,
            "--color-error": t.color_error,
            "--color-info": t.color_info,
            "--color-background": t.color_background,
            "--color-background-secondary": t.color_background_secondary,
            "--color-text": t.color_text,
            "--color-text-secondary": t.color_text_secondary,

            // Typografia - Czcionki
            "--font-family-heading": t.font_family_heading,
            "--font-family-body": t.font_family_body,

            // Typografia - Rozmiary nagłówków
            "--font-size-h1": `${t.font_size_h1}rem`,
            "--font-size-h2": `${t.font_size_h2}rem`,
            "--font-size-h3": `${t.font_size_h3}rem`,
            "--font-size-h4": `${t.font_size_h4}rem`,
            "--font-size-h5": `${t.font_size_h5}rem`,
            "--font-size-h6": `${t.font_size_h6}rem`,

            // Typografia - Rozmiary tekstu
            "--font-size-base": `${t.font_size_base}rem`,
            "--font-size-small": `${t.font_size_small}rem`,
            "--font-size-large": `${t.font_size_large}rem`,

            // Typografia - Wagi czcionek
            "--font-weight-heading": t.font_weight_heading,
            "--font-weight-body": t.font_weight_body,
            "--font-weight-bold": t.font_weight_bold,

            // Typografia - Line height
            "--line-height-heading": t.line_height_heading,
            "--line-height-body": t.line_height_body,

            // Spacing
            "--spacing-base": `${t.spacing_base}rem`,
            "--spacing-section": `${t.spacing_section}rem`,

            // Border Radius
            "--border-radius-sm": `${t.border_radius_small}rem`,
            "--border-radius-md": `${t.border_radius_medium}rem`,
            "--border-radius-lg": `${t.border_radius_large}rem`,

            // Inne
            "--max-content-width": `${t.max_content_width}px`,
        };
    });

    // Klasy utility dla przycisków
    const buttonClasses = computed(() => {
        const style = theme.value.button_style || "rounded";

        const baseClasses = "px-8 py-4 font-bold transition-colors shadow-lg";

        const styleClasses = {
            rounded: "rounded-lg",
            square: "rounded-none",
            pill: "rounded-full",
        };

        return `${baseClasses} ${styleClasses[style] || styleClasses.rounded}`;
    });

    // Klasy utility dla stylów typografii
    const headingClasses = computed(() => ({
        fontFamily: theme.value.font_family_heading,
        fontWeight: theme.value.font_weight_heading,
        lineHeight: theme.value.line_height_heading,
    }));

    const bodyClasses = computed(() => ({
        fontFamily: theme.value.font_family_body,
        fontWeight: theme.value.font_weight_body,
        lineHeight: theme.value.line_height_body,
    }));

    // Helper functions
    const getColor = (colorKey) => {
        return theme.value[`color_${colorKey}`] || null;
    };

    const getFontSize = (size) => {
        return theme.value[`font_size_${size}`]
            ? `${theme.value[`font_size_${size}`]}rem`
            : null;
    };

    const getSpacing = (type) => {
        return theme.value[`spacing_${type}`]
            ? `${theme.value[`spacing_${type}`]}rem`
            : null;
    };

    const getBorderRadius = (size) => {
        return theme.value[`border_radius_${size}`]
            ? `${theme.value[`border_radius_${size}`]}rem`
            : null;
    };

    return {
        theme,
        cssVariables,
        buttonClasses,
        headingClasses,
        bodyClasses,
        getColor,
        getFontSize,
        getSpacing,
        getBorderRadius,
    };
}
