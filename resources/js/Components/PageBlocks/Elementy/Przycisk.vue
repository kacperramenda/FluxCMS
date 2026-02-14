<!--
component_name: "Przycisk"
category: "Elementy"
-->
<script setup>
import { computed } from "vue";
import { useTheme } from "@/composables/useTheme";

const { getColor, getBorderRadius } = useTheme();

const props = defineProps({
    tekst: String, // name: Tekst przycisku | placeholder: Kliknij tutaj
    link: String, // name: URL linku | placeholder: https://example.com
    wariant: String, // name: Wariant | type: select | options: primary:Główny,secondary:Obramowany,ghost:Przezroczysty,dark:Ciemny,light:Jasny
    rozmiar: String, // name: Rozmiar | type: select | options: xs:Bardzo mały,sm:Mały,md:Średni,lg:Duży,xl:Bardzo duży
    pelnaWidth: Boolean, // name: Pełna szerokość
    ikonaZLewej: String, // name: Ikona z lewej | placeholder: np. ★, →
    ikonaZPrawej: String, // name: Ikona z prawej | placeholder: np. →, ✓
    kolorTla: String, // type: color | name: Kolor tła
    kolorTekstu: String, // type: color | name: Kolor tekstu
    zaokraglenie: String, // name: Zaokrąglenie rogów | placeholder: np. 8px, 9999px
    nowyTab: Boolean, // name: Otwórz w nowej karcie
});

const sizeClasses = computed(() => {
    const sizes = {
        xs: "px-3 py-1.5 text-xs",
        sm: "px-4 py-2 text-sm",
        md: "px-6 py-2.5 text-base",
        lg: "px-8 py-3 text-lg",
        xl: "px-10 py-4 text-xl",
    };
    return sizes[props.rozmiar] || sizes.md;
});

const style = computed(() => {
    const s = {
        display: "inline-flex",
        alignItems: "center",
        justifyContent: "center",
        gap: "0.5rem",
        fontWeight: "600",
        transition: "all 0.2s",
        cursor: "pointer",
        textDecoration: "none",
    };

    if (props.pelnaWidth) {
        s.width = "100%";
        s.display = "flex";
    }

    s.borderRadius = props.zaokraglenie || getBorderRadius("md") || "0.5rem";

    const variant = props.wariant || "primary";

    if (variant === "primary") {
        s.backgroundColor = props.kolorTla || getColor("primary") || "#16a34a";
        s.color = props.kolorTekstu || "#ffffff";
        s.border = "none";
    } else if (variant === "secondary") {
        s.backgroundColor = props.kolorTla || "transparent";
        s.color = props.kolorTekstu || getColor("primary") || "#16a34a";
        s.border = `2px solid ${props.kolorTekstu || getColor("primary") || "#16a34a"}`;
    } else if (variant === "ghost") {
        s.backgroundColor = "transparent";
        s.color = props.kolorTekstu || getColor("primary") || "#16a34a";
        s.border = "none";
    } else if (variant === "dark") {
        s.backgroundColor = props.kolorTla || "#111827";
        s.color = props.kolorTekstu || "#ffffff";
        s.border = "none";
    } else if (variant === "light") {
        s.backgroundColor = props.kolorTla || "#f3f4f6";
        s.color = props.kolorTekstu || "#111827";
        s.border = "none";
    }

    return s;
});
</script>

<template>
    <component
        :is="link ? 'a' : 'button'"
        :href="link || undefined"
        :target="nowyTab ? '_blank' : undefined"
        :rel="nowyTab ? 'noopener noreferrer' : undefined"
        :style="style"
        :class="sizeClasses"
    >
        <span v-if="ikonaZLewej">{{ ikonaZLewej }}</span>
        <span>{{ tekst || "Przycisk" }}</span>
        <span v-if="ikonaZPrawej">{{ ikonaZPrawej }}</span>
    </component>
</template>
