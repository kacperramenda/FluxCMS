<!--
component_name: "Baner bloga"
category: "Blog"
-->
<script setup>
import { computed } from "vue";
import { Link } from "@inertiajs/vue3";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    tytul: String, // name: Tytuł
    podtytul: String, // name: Podtytuł
    opis: String, // type: textarea | name: Opis
    obraz: String, // type: image | name: Obraz tła
    przyciskTekst: String, // name: Tekst przycisku
    przyciskLink: String, // name: Link przycisku
    przyciemnienie: String, // name: Przyciemnienie tła (0-1)
});

const { headingClasses, getColor, getBorderRadius } = useTheme();

const overlayOpacity = computed(() => {
    const val = parseFloat(props.przyciemnienie);
    return isNaN(val) ? 0.4 : Math.min(1, Math.max(0, val));
});

const primaryColor = computed(() => getColor("primary"));
</script>

<template>
    <div class="relative min-h-[50vh] flex items-center overflow-hidden">
        <div v-if="obraz" class="absolute inset-0 z-0">
            <img :src="obraz" class="w-full h-full object-cover" alt="" />
            <div
                class="absolute inset-0 bg-black"
                :style="{ opacity: overlayOpacity }"
            ></div>
        </div>
        <div
            v-else
            class="absolute inset-0 z-0"
            :style="{
                backgroundColor: getColor('background-secondary') || '#f9fafb',
            }"
        ></div>

        <div class="relative z-10 w-full py-16 px-6">
            <div
                class="flex flex-col items-center text-center max-w-3xl mx-auto gap-5"
            >
                <p
                    v-if="podtytul"
                    class="uppercase tracking-widest text-sm"
                    :style="{
                        fontWeight: headingClasses.fontWeight,
                        color: obraz
                            ? 'rgba(255,255,255,0.8)'
                            : getColor('text-secondary'),
                    }"
                >
                    {{ podtytul }}
                </p>
                <h1
                    class="tracking-tight"
                    :style="{
                        fontFamily: headingClasses.fontFamily,
                        fontWeight: headingClasses.fontWeight,
                        lineHeight: headingClasses.lineHeight,
                        fontSize: 'var(--font-size-h1)',
                        color: obraz ? '#ffffff' : getColor('text'),
                    }"
                >
                    {{ tytul || "Blog" }}
                </h1>
                <p
                    v-if="opis"
                    class="max-w-xl"
                    :style="{
                        fontSize: 'var(--font-size-large)',
                        color: obraz
                            ? 'rgba(255,255,255,0.85)'
                            : getColor('text-secondary'),
                    }"
                >
                    {{ opis }}
                </p>
                <Link
                    v-if="przyciskTekst"
                    :href="przyciskLink || '/blog'"
                    class="mt-2 px-8 py-3 font-medium text-white hover:opacity-90 transition-opacity"
                    :style="{
                        backgroundColor: primaryColor,
                        borderRadius: getBorderRadius('md'),
                    }"
                >
                    {{ przyciskTekst }}
                </Link>
            </div>
        </div>
    </div>
</template>
