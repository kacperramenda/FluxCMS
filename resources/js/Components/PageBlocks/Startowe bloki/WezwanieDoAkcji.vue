<!--
component_name: "Wezwanie do akcji"
category: "Marketing"
-->
<script setup>
import { computed } from "vue";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    tytul: String, // name: Tytuł
    opis: String, // type: textarea | name: Opis
    przyciskTekst: String, // name: Tekst przycisku
    przyciskUrl: String, // name: URL przycisku
    drugiPrzyciskTekst: String, // name: Tekst drugiego przycisku
    drugIPrzyciskUrl: String, // name: URL drugiego przycisku
    tloKolor: Boolean, // name: Kolorowe tło
});

const { headingClasses, bodyClasses, buttonClasses, getColor, getSpacing, getBorderRadius } = useTheme();

const sectionStyle = computed(() => ({
    paddingTop: getSpacing("section"),
    paddingBottom: getSpacing("section"),
}));

const hasBg = computed(() => props.tloKolor !== false);
</script>

<template>
    <div
        :style="{
            ...sectionStyle,
            backgroundColor: hasBg ? getColor('primary') : 'transparent',
        }"
    >
        <div
            class="text-center max-w-3xl mx-auto"
            :style="{
                padding: hasBg ? '3rem 2rem' : '0',
                borderRadius: hasBg ? getBorderRadius('xl') : '0',
            }"
        >
            <h2
                v-if="tytul"
                class="mb-4"
                :style="{
                    fontFamily: headingClasses.fontFamily,
                    fontWeight: headingClasses.fontWeight,
                    fontSize: 'var(--font-size-h2)',
                    color: hasBg ? '#ffffff' : getColor('text'),
                }"
            >
                {{ tytul }}
            </h2>

            <p
                v-if="opis"
                class="mb-8 max-w-xl mx-auto"
                :style="{
                    fontFamily: bodyClasses.fontFamily,
                    fontSize: 'var(--font-size-body-lg)',
                    color: hasBg ? 'rgba(255,255,255,0.9)' : getColor('text-secondary'),
                }"
            >
                {{ opis }}
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a
                    v-if="przyciskTekst"
                    :href="przyciskUrl || '#'"
                    class="inline-flex items-center justify-center px-8 py-3 font-medium transition-all duration-300 hover:shadow-lg"
                    :style="{
                        backgroundColor: hasBg ? '#ffffff' : getColor('primary'),
                        color: hasBg ? getColor('primary') : '#ffffff',
                        borderRadius: getBorderRadius('md'),
                        fontSize: 'var(--font-size-body)',
                    }"
                >
                    {{ przyciskTekst }}
                </a>

                <a
                    v-if="drugIPrzyciskTekst"
                    :href="drugIPrzyciskUrl || '#'"
                    class="inline-flex items-center justify-center px-8 py-3 font-medium border-2 transition-all duration-300 hover:shadow-lg"
                    :style="{
                        borderColor: hasBg ? '#ffffff' : getColor('primary'),
                        color: hasBg ? '#ffffff' : getColor('primary'),
                        backgroundColor: 'transparent',
                        borderRadius: getBorderRadius('md'),
                        fontSize: 'var(--font-size-body)',
                    }"
                >
                    {{ drugIPrzyciskTekst }}
                </a>
            </div>
        </div>
    </div>
</template>
