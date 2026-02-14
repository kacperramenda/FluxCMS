<!--
component_name: "Logo klientów"
category: "Treść"
-->
<script setup>
import { computed } from "vue";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    tytul: String, // name: Tytuł
    podtytul: String, // name: Podtytuł
    logo1: String, // type: image | name: Logo 1
    logo2: String, // type: image | name: Logo 2
    logo3: String, // type: image | name: Logo 3
    logo4: String, // type: image | name: Logo 4
    logo5: String, // type: image | name: Logo 5
    logo6: String, // type: image | name: Logo 6
    szarosc: Boolean, // name: Szare logo (grayscale)
});

const { headingClasses, getColor, getSpacing } = useTheme();

const logos = computed(() => {
    const items = [];
    for (let i = 1; i <= 6; i++) {
        const src = props[`logo${i}`];
        if (src) items.push(src);
    }
    return items;
});

const sectionStyle = computed(() => ({
    paddingTop: getSpacing("section"),
    paddingBottom: getSpacing("section"),
}));
</script>

<template>
    <div :style="sectionStyle">
        <div class="text-center mb-8" v-if="tytul || podtytul">
            <p
                v-if="podtytul"
                class="uppercase tracking-wide mb-2"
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
                :style="{
                    fontFamily: headingClasses.fontFamily,
                    fontWeight: headingClasses.fontWeight,
                    fontSize: 'var(--font-size-h3)',
                    color: getColor('text'),
                }"
            >
                {{ tytul }}
            </h2>
        </div>

        <div class="flex flex-wrap items-center justify-center gap-8 md:gap-12">
            <img
                v-for="(logo, index) in logos"
                :key="index"
                :src="logo"
                :alt="`Logo partnera ${index + 1}`"
                class="h-10 md:h-12 w-auto object-contain transition-all duration-300"
                :class="{
                    'grayscale opacity-60 hover:grayscale-0 hover:opacity-100': szarosc !== false,
                }"
            />
        </div>
    </div>
</template>
