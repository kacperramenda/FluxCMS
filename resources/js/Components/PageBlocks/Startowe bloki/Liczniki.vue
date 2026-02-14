<!--
component_name: "Liczniki"
category: "Treść"
-->
<script setup>
import { computed } from "vue";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    tytul: String, // name: Tytuł
    podtytul: String, // name: Podtytuł
    liczba1: String, // name: Liczba 1
    etykieta1: String, // name: Etykieta 1
    liczba2: String, // name: Liczba 2
    etykieta2: String, // name: Etykieta 2
    liczba3: String, // name: Liczba 3
    etykieta3: String, // name: Etykieta 3
    liczba4: String, // name: Liczba 4
    etykieta4: String, // name: Etykieta 4
});

const { headingClasses, bodyClasses, getColor, getSpacing } = useTheme();

const stats = computed(() => {
    const items = [];
    for (let i = 1; i <= 4; i++) {
        const value = props[`liczba${i}`];
        const label = props[`etykieta${i}`];
        if (value) items.push({ value, label: label || "" });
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
        <div class="text-center mb-10" v-if="tytul || podtytul">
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
                    fontSize: 'var(--font-size-h2)',
                    color: getColor('text'),
                }"
            >
                {{ tytul }}
            </h2>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
            <div
                v-for="(stat, index) in stats"
                :key="index"
                class="text-center"
            >
                <div
                    class="mb-2"
                    :style="{
                        fontFamily: headingClasses.fontFamily,
                        fontWeight: 700,
                        fontSize: 'var(--font-size-h1)',
                        color: getColor('primary'),
                        lineHeight: 1.1,
                    }"
                >
                    {{ stat.value }}
                </div>
                <p
                    v-if="stat.label"
                    :style="{
                        fontFamily: bodyClasses.fontFamily,
                        fontSize: 'var(--font-size-body)',
                        color: getColor('text-secondary'),
                    }"
                >
                    {{ stat.label }}
                </p>
            </div>
        </div>
    </div>
</template>
