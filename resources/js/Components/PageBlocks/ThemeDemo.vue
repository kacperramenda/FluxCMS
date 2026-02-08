<!--
component_name: "Theme Demo"
category: "Demo"
-->
<script setup>
import { useTheme } from "@/composables/useTheme";
import { computed } from "vue";
import { Link } from "@inertiajs/vue3";

const {
    theme,
    cssVariables,
    buttonClasses,
    headingClasses,
    bodyClasses,
    getColor,
    getFontSize,
    getSpacing,
    getBorderRadius,
} = useTheme();

const props = defineProps({
    showDemo: {
        type: Boolean,
        default: true,
    },
});

const sectionStyle = computed(() => ({
    paddingTop: getSpacing("section"),
    paddingBottom: getSpacing("section"),
    backgroundColor: getColor("background"),
}));

const cardStyle = computed(() => ({
    backgroundColor: getColor("background-secondary"),
    borderRadius: getBorderRadius("medium"),
    padding: getSpacing("base"),
}));

const primaryButtonStyle = computed(() => ({
    backgroundColor: getColor("primary"),
    color: "#ffffff",
}));

const secondaryButtonStyle = computed(() => ({
    backgroundColor: getColor("secondary"),
    color: "#ffffff",
}));

const accentButtonStyle = computed(() => ({
    backgroundColor: getColor("accent"),
    color: "#ffffff",
}));
</script>

<template>
    <section :style="sectionStyle" class="px-6">
        <div class="max-w-screen-xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-12">
                <h1
                    :style="{
                        fontFamily: headingClasses.fontFamily,
                        fontWeight: headingClasses.fontWeight,
                        lineHeight: headingClasses.lineHeight,
                        fontSize: 'var(--font-size-h1)',
                        color: getColor('text'),
                    }"
                    class="mb-4"
                >
                    Theme Settings Demo
                </h1>
                <p
                    :style="{
                        fontSize: 'var(--font-size-large)',
                        color: getColor('text-secondary'),
                    }"
                >
                    Prezentacja systemu ustawień motywu
                </p>
            </div>

            <!-- Color Palette -->
            <div :style="cardStyle" class="mb-8">
                <h2
                    :style="{
                        fontFamily: headingClasses.fontFamily,
                        fontWeight: headingClasses.fontWeight,
                        fontSize: 'var(--font-size-h3)',
                        color: getColor('text'),
                    }"
                    class="mb-6"
                >
                    Paleta kolorów
                </h2>
                <div
                    class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4"
                >
                    <div
                        v-for="color in [
                            'primary',
                            'secondary',
                            'accent',
                            'success',
                            'warning',
                            'error',
                        ]"
                        :key="color"
                        class="flex flex-col items-center"
                    >
                        <div
                            class="w-20 h-20 mb-2 shadow-md"
                            :style="{
                                backgroundColor: getColor(color),
                                borderRadius: getBorderRadius('small'),
                            }"
                        ></div>
                        <span
                            :style="{
                                fontSize: 'var(--font-size-small)',
                                color: getColor('text-secondary'),
                            }"
                            class="capitalize"
                        >
                            {{ color }}
                        </span>
                        <code
                            :style="{ fontSize: 'var(--font-size-small)' }"
                            class="text-xs"
                        >
                            {{ getColor(color) }}
                        </code>
                    </div>
                </div>
            </div>

            <!-- Typography -->
            <div :style="cardStyle" class="mb-8">
                <h2
                    :style="{
                        fontFamily: headingClasses.fontFamily,
                        fontWeight: headingClasses.fontWeight,
                        fontSize: 'var(--font-size-h3)',
                        color: getColor('text'),
                    }"
                    class="mb-6"
                >
                    Typografia
                </h2>

                <div class="space-y-4">
                    <div
                        v-for="level in [1, 2, 3, 4, 5, 6]"
                        :key="level"
                        class="flex items-baseline gap-4"
                    >
                        <component
                            :is="`h${level}`"
                            :style="{
                                fontFamily: headingClasses.fontFamily,
                                fontWeight: headingClasses.fontWeight,
                                fontSize: `var(--font-size-h${level})`,
                                color: getColor('text'),
                            }"
                        >
                            Nagłówek H{{ level }}
                        </component>
                        <code
                            :style="{ fontSize: 'var(--font-size-small)' }"
                            class="text-xs"
                        >
                            {{ getFontSize(`h${level}`) }}
                        </code>
                    </div>

                    <div class="pt-4 border-t">
                        <p
                            :style="{
                                fontSize: 'var(--font-size-large)',
                                color: getColor('text'),
                            }"
                            class="mb-2"
                        >
                            Duży tekst ({{ getFontSize("large") }})
                        </p>
                        <p
                            :style="{
                                fontSize: 'var(--font-size-base)',
                                color: getColor('text'),
                            }"
                            class="mb-2"
                        >
                            Podstawowy tekst ({{ getFontSize("base") }})
                        </p>
                        <p
                            :style="{
                                fontSize: 'var(--font-size-small)',
                                color: getColor('text-secondary'),
                            }"
                        >
                            Mały tekst ({{ getFontSize("small") }})
                        </p>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div :style="cardStyle" class="mb-8">
                <h2
                    :style="{
                        fontFamily: headingClasses.fontFamily,
                        fontWeight: headingClasses.fontWeight,
                        fontSize: 'var(--font-size-h3)',
                        color: getColor('text'),
                    }"
                    class="mb-6"
                >
                    Przyciski
                </h2>

                <div class="flex flex-wrap gap-4">
                    <button
                        :class="buttonClasses"
                        :style="primaryButtonStyle"
                        class="hover:opacity-90 transition-opacity"
                    >
                        Primary Button
                    </button>

                    <button
                        :class="buttonClasses"
                        :style="secondaryButtonStyle"
                        class="hover:opacity-90 transition-opacity"
                    >
                        Secondary Button
                    </button>

                    <button
                        :class="buttonClasses"
                        :style="accentButtonStyle"
                        class="hover:opacity-90 transition-opacity"
                    >
                        Accent Button
                    </button>

                    <button
                        :class="buttonClasses"
                        :style="{
                            borderColor: getColor('primary'),
                            color: getColor('primary'),
                        }"
                        class="border-2 bg-transparent hover:opacity-75 transition-opacity"
                    >
                        Outline Button
                    </button>
                </div>

                <div class="mt-6">
                    <p
                        :style="{
                            fontSize: 'var(--font-size-small)',
                            color: getColor('text-secondary'),
                        }"
                    >
                        Styl przycisków:
                        <strong>{{ theme.button_style }}</strong>
                    </p>
                </div>
            </div>

            <!-- Spacing & Borders -->
            <div :style="cardStyle" class="mb-8">
                <h2
                    :style="{
                        fontFamily: headingClasses.fontFamily,
                        fontWeight: headingClasses.fontWeight,
                        fontSize: 'var(--font-size-h3)',
                        color: getColor('text'),
                    }"
                    class="mb-6"
                >
                    Odstępy i zaokrąglenia
                </h2>

                <div class="space-y-6">
                    <div>
                        <p
                            :style="{
                                fontSize: 'var(--font-size-base)',
                                color: getColor('text'),
                            }"
                            class="mb-3"
                        >
                            Border Radius:
                        </p>
                        <div class="flex gap-4 items-end">
                            <div
                                v-for="size in ['small', 'medium', 'large']"
                                :key="size"
                                class="text-center"
                            >
                                <div
                                    class="w-20 h-20 mb-2"
                                    :style="{
                                        backgroundColor: getColor('primary'),
                                        borderRadius: getBorderRadius(size),
                                    }"
                                ></div>
                                <span
                                    :style="{
                                        fontSize: 'var(--font-size-small)',
                                        color: getColor('text-secondary'),
                                    }"
                                    class="capitalize"
                                >
                                    {{ size }}
                                </span>
                                <br />
                                <code
                                    :style="{
                                        fontSize: 'var(--font-size-small)',
                                    }"
                                    class="text-xs"
                                >
                                    {{ getBorderRadius(size) }}
                                </code>
                            </div>
                        </div>
                    </div>

                    <div>
                        <p
                            :style="{
                                fontSize: 'var(--font-size-base)',
                                color: getColor('text'),
                            }"
                        >
                            Spacing:
                        </p>
                        <ul
                            :style="{
                                fontSize: 'var(--font-size-small)',
                                color: getColor('text-secondary'),
                            }"
                            class="list-disc list-inside"
                        >
                            <li>Base spacing: {{ getSpacing("base") }}</li>
                            <li>
                                Section spacing: {{ getSpacing("section") }}
                            </li>
                        </ul>
                    </div>

                    <div>
                        <p
                            :style="{
                                fontSize: 'var(--font-size-base)',
                                color: getColor('text'),
                            }"
                        >
                            Max content width:
                            <code>{{ theme.max_content_width }}px</code>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Theme Info -->
            <div :style="cardStyle">
                <h2
                    :style="{
                        fontFamily: headingClasses.fontFamily,
                        fontWeight: headingClasses.fontWeight,
                        fontSize: 'var(--font-size-h3)',
                        color: getColor('text'),
                    }"
                    class="mb-6"
                >
                    Informacje o motywie
                </h2>

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <h3
                            :style="{
                                fontSize: 'var(--font-size-h5)',
                                fontWeight: headingClasses.fontWeight,
                                color: getColor('text'),
                            }"
                            class="mb-2"
                        >
                            Czcionki
                        </h3>
                        <ul
                            :style="{
                                fontSize: 'var(--font-size-small)',
                                color: getColor('text-secondary'),
                            }"
                            class="space-y-1"
                        >
                            <li>Nagłówki: {{ theme.font_family_heading }}</li>
                            <li>Tekst: {{ theme.font_family_body }}</li>
                        </ul>
                    </div>

                    <div>
                        <h3
                            :style="{
                                fontSize: 'var(--font-size-h5)',
                                fontWeight: headingClasses.fontWeight,
                                color: getColor('text'),
                            }"
                            class="mb-2"
                        >
                            Wagi czcionek
                        </h3>
                        <ul
                            :style="{
                                fontSize: 'var(--font-size-small)',
                                color: getColor('text-secondary'),
                            }"
                            class="space-y-1"
                        >
                            <li>Nagłówki: {{ theme.font_weight_heading }}</li>
                            <li>Tekst: {{ theme.font_weight_body }}</li>
                            <li>Pogrubienie: {{ theme.font_weight_bold }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
