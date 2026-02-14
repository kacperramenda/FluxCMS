<!--
component_name: "Hero Baner"
category: "Sekcje powitalne"
-->
<script setup>
import { computed } from "vue";
import { Link } from "@inertiajs/vue3";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    tytul: String, // name: Tytuł główny
    podtytul: String, // name: Podtytuł
    opis: String, // name: Opis
    przycisk1Tekst: String, // name: Tekst przycisku głównego
    przycisk1Link: String, // name: Link przycisku głównego
    przycisk2Tekst: String, // name: Tekst przycisku dodatkowego
    przycisk2Link: String, // name: Link przycisku dodatkowego
    obrazTla: String, // type: image | name: Obraz tła
    przyciemnienieTla: String, // name: Przyciemnienie tła (0-1)
    wyrownanie: String, // name: Wyrównanie (left/center/right)
});

const { buttonClasses, headingClasses, getColor } = useTheme();

const overlayOpacity = computed(() => {
    const val = parseFloat(props.przyciemnienieTla);
    return isNaN(val) ? 0.5 : Math.min(1, Math.max(0, val));
});

const alignmentClass = computed(() => {
    const map = {
        left: "text-left items-start",
        center: "text-center items-center mx-auto",
        right: "text-right items-end ml-auto",
    };
    return map[props.wyrownanie] || map.left;
});

const primaryBtnStyle = computed(() => ({
    backgroundColor: getColor("primary"),
    color: "#ffffff",
}));

const secondaryBtnStyle = computed(() => ({
    borderColor: getColor("primary"),
    color: getColor("primary"),
}));
</script>

<template>
    <div class="relative min-h-[70vh] flex items-center overflow-hidden">
        <div v-if="obrazTla" class="absolute inset-0 z-0">
            <img :src="obrazTla" class="w-full h-full object-cover" alt="" />
            <div class="absolute inset-0 bg-black" :style="{ opacity: overlayOpacity }"></div>
        </div>

        <div class="relative z-10 w-full py-20">
            <div :class="['flex flex-col max-w-3xl w-full gap-6', alignmentClass]">
                <p
                    v-if="podtytul"
                    class="uppercase tracking-widest text-sm opacity-80"
                    :style="{ fontWeight: headingClasses.fontWeight }"
                >
                    {{ podtytul }}
                </p>
                <h1
                    v-if="tytul"
                    class="tracking-tighter"
                    :style="{
                        fontFamily: headingClasses.fontFamily,
                        fontWeight: headingClasses.fontWeight,
                        lineHeight: headingClasses.lineHeight,
                        fontSize: 'var(--font-size-h1)',
                    }"
                >
                    {{ tytul }}
                </h1>
                <p
                    v-if="opis"
                    class="opacity-90"
                    :style="{ fontSize: 'var(--font-size-large)' }"
                >
                    {{ opis }}
                </p>

                <div v-if="przycisk1Tekst || przycisk2Tekst" class="flex flex-wrap gap-4 mt-4">
                    <Link
                        v-if="przycisk1Tekst"
                        :href="przycisk1Link || '#'"
                        :class="buttonClasses"
                        :style="primaryBtnStyle"
                        class="hover:opacity-90 transition-opacity"
                    >
                        {{ przycisk1Tekst }}
                    </Link>
                    <Link
                        v-if="przycisk2Tekst"
                        :href="przycisk2Link || '#'"
                        :class="buttonClasses"
                        :style="secondaryBtnStyle"
                        class="border-2 bg-transparent hover:opacity-75 transition-opacity"
                    >
                        {{ przycisk2Tekst }}
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>
