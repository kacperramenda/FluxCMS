<!--
component_name: "Lista funkcji"
category: "Treść"
-->
<script setup>
import { computed } from "vue";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    tytul: String, // name: Tytuł
    podtytul: String, // name: Podtytuł
    kolumny: String, // name: Liczba kolumn (2/3/4)
    funkcja1Tytul: String, // name: Funkcja 1 - Tytuł
    funkcja1Opis: String, // name: Funkcja 1 - Opis
    funkcja2Tytul: String, // name: Funkcja 2 - Tytuł
    funkcja2Opis: String, // name: Funkcja 2 - Opis
    funkcja3Tytul: String, // name: Funkcja 3 - Tytuł
    funkcja3Opis: String, // name: Funkcja 3 - Opis
    funkcja4Tytul: String, // name: Funkcja 4 - Tytuł
    funkcja4Opis: String, // name: Funkcja 4 - Opis
    funkcja5Tytul: String, // name: Funkcja 5 - Tytuł
    funkcja5Opis: String, // name: Funkcja 5 - Opis
    funkcja6Tytul: String, // name: Funkcja 6 - Tytuł
    funkcja6Opis: String, // name: Funkcja 6 - Opis
});

const { headingClasses, getColor, getSpacing } = useTheme();

const features = computed(() => {
    const items = [];
    for (let i = 1; i <= 6; i++) {
        const title = props[`funkcja${i}Tytul`];
        const desc = props[`funkcja${i}Opis`];
        if (title) items.push({ title, description: desc || "" });
    }
    return items;
});

const cols = computed(() => {
    const n = parseInt(props.kolumny);
    return isNaN(n) || n < 2 ? 3 : Math.min(4, n);
});

const gridClass = computed(() => {
    const map = {
        2: "grid-cols-1 md:grid-cols-2",
        3: "grid-cols-1 md:grid-cols-2 lg:grid-cols-3",
        4: "grid-cols-1 md:grid-cols-2 lg:grid-cols-4",
    };
    return map[cols.value] || map[3];
});

const sectionStyle = computed(() => ({
    paddingTop: getSpacing("section"),
    paddingBottom: getSpacing("section"),
}));
</script>

<template>
    <div :style="sectionStyle">
        <div class="text-center mb-12" v-if="tytul || podtytul">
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

        <div class="grid gap-8" :class="gridClass">
            <div
                v-for="(feature, index) in features"
                :key="index"
                class="flex flex-col items-start p-6 border hover:shadow-lg transition-all duration-300"
                :style="{
                    borderRadius: 'var(--border-radius-lg)',
                    borderColor: getColor('text-secondary') + '33',
                }"
            >
                <div
                    class="w-12 h-12 flex items-center justify-center mb-4"
                    :style="{
                        borderRadius: 'var(--border-radius-md)',
                        backgroundColor: getColor('primary'),
                        color: '#ffffff',
                        fontSize: 'var(--font-size-large)',
                        fontWeight: headingClasses.fontWeight,
                    }"
                >
                    {{ index + 1 }}
                </div>
                <h3
                    class="mb-2"
                    :style="{
                        fontSize: 'var(--font-size-h5)',
                        fontWeight: headingClasses.fontWeight,
                        color: getColor('text'),
                    }"
                >
                    {{ feature.title }}
                </h3>
                <p
                    class="leading-relaxed"
                    :style="{
                        fontSize: 'var(--font-size-base)',
                        color: getColor('text-secondary'),
                    }"
                >
                    {{ feature.description }}
                </p>
            </div>
        </div>
    </div>
</template>
