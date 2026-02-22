<!--
component_name: "Baner sklepu"
category: "E-commerce"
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
    drugiPrzyciskTekst: String, // name: Tekst drugiego przycisku
    drugiPrzyciskLink: String, // name: Link drugiego przycisku
    przyciemnienie: String, // name: Przyciemnienie tła (0-1)
    wyrownanie: String, // name: Wyrównanie (left/center/right)
});

const { headingClasses, getColor, getBorderRadius } = useTheme();

const overlayOpacity = computed(() => {
    const val = parseFloat(props.przyciemnienie);
    return isNaN(val) ? 0.5 : Math.min(1, Math.max(0, val));
});

const alignmentClass = computed(() => {
    const map = {
        left: "text-left items-start",
        center: "text-center items-center mx-auto",
        right: "text-right items-end ml-auto",
    };
    return map[props.wyrownanie] || map.center;
});

const primaryColor = computed(() => getColor("primary"));
</script>

<template>
    <div class="relative min-h-[60vh] flex items-center overflow-hidden">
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
            :style="{ backgroundColor: getColor('primary') + '15' }"
        ></div>

        <div class="relative z-10 w-full py-20 px-6">
            <div
                :class="[
                    'flex flex-col max-w-3xl w-full gap-6',
                    alignmentClass,
                ]"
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
                    {{ tytul || "Twój sklep online" }}
                </h1>
                <p
                    v-if="opis"
                    :style="{
                        fontSize: 'var(--font-size-large)',
                        color: obraz
                            ? 'rgba(255,255,255,0.9)'
                            : getColor('text-secondary'),
                    }"
                >
                    {{ opis }}
                </p>
                <div
                    v-if="przyciskTekst || drugiPrzyciskTekst"
                    class="flex flex-wrap gap-4 mt-4"
                >
                    <Link
                        v-if="przyciskTekst"
                        :href="przyciskLink || '/sklep'"
                        class="px-8 py-3 font-medium text-white hover:opacity-90 transition-opacity"
                        :style="{
                            backgroundColor: primaryColor,
                            borderRadius: getBorderRadius('md'),
                        }"
                    >
                        {{ przyciskTekst }}
                    </Link>
                    <Link
                        v-if="drugiPrzyciskTekst"
                        :href="drugiPrzyciskLink || '#'"
                        class="px-8 py-3 font-medium border-2 hover:opacity-80 transition-opacity"
                        :style="{
                            borderColor: obraz ? '#ffffff' : primaryColor,
                            color: obraz ? '#ffffff' : primaryColor,
                            borderRadius: getBorderRadius('md'),
                        }"
                    >
                        {{ drugiPrzyciskTekst }}
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>
