<!--
component_name: "Sekcja tekstowa"
category: "Treść"
-->
<script setup>
import { computed } from "vue";
import { Link } from "@inertiajs/vue3";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    tytul: String, // name: Tytuł
    podtytul: String, // name: Podtytuł
    tresc: String, // type: rich_text | name: Treść
    przyciskTekst: String, // name: Tekst przycisku
    przyciskLink: String, // name: Link przycisku
    wyrownanie: String, // name: Wyrównanie (left/center)
});

const { headingClasses, buttonClasses, getColor, getSpacing } = useTheme();

const alignClass = computed(() => props.wyrownanie === "center" ? "text-center" : "text-left");

const sectionStyle = computed(() => ({
    paddingTop: getSpacing("section"),
    paddingBottom: getSpacing("section"),
}));

const btnStyle = computed(() => ({
    backgroundColor: getColor("primary"),
    color: "#ffffff",
}));
</script>

<template>
    <div :style="sectionStyle" :class="alignClass">
        <div class="max-w-3xl" :class="{ 'mx-auto': wyrownanie === 'center' }">
            <p
                v-if="podtytul"
                class="uppercase tracking-wide mb-3"
                :style="{
                    fontSize: 'var(--font-size-small)',
                    fontWeight: 500,
                    color: getColor('text-secondary'),
                }"
            >
                {{ podtytul }}
            </p>
            <h2
                v-if="tytul"
                class="mb-6"
                :style="{
                    fontFamily: headingClasses.fontFamily,
                    fontWeight: headingClasses.fontWeight,
                    fontSize: 'var(--font-size-h2)',
                    color: getColor('text'),
                }"
            >
                {{ tytul }}
            </h2>
            <div
                v-if="tresc"
                v-html="tresc"
                class="prose prose-lg max-w-none"
                :style="{
                    fontSize: 'var(--font-size-base)',
                    color: getColor('text'),
                }"
            ></div>
            <Link
                v-if="przyciskTekst"
                :href="przyciskLink || '#'"
                :class="buttonClasses"
                :style="btnStyle"
                class="inline-block mt-8 hover:opacity-90 transition-opacity"
            >
                {{ przyciskTekst }}
            </Link>
        </div>
    </div>
</template>
