<!--
component_name: "Kategorie produktów"
category: "E-commerce"
-->
<script setup>
import { ref, computed, onMounted } from "vue";
import axios from "axios";
import { Link } from "@inertiajs/vue3";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    tytul: String, // name: Tytuł sekcji
    podtytul: String, // name: Podtytuł
    kolumny: String, // name: Liczba kolumn (2, 3, 4)
    linkSklep: String, // name: Bazowy link sklepu
});

const { headingClasses, getColor, getSpacing, getBorderRadius } = useTheme();

const categories = ref([]);
const loading = ref(true);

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

onMounted(async () => {
    const isVB = window.location.pathname.includes("/admin/visual-builder");
    if (isVB) {
        categories.value = [
            {
                id: 1,
                name: "Elektronika",
                slug: "elektronika",
                image: "https://placehold.co/600x400",
                products_count: 24,
            },
            {
                id: 2,
                name: "Moda",
                slug: "moda",
                image: "https://placehold.co/600x400",
                products_count: 18,
            },
            {
                id: 3,
                name: "Dom i ogród",
                slug: "dom-i-ogrod",
                image: "https://placehold.co/600x400",
                products_count: 32,
            },
        ];
        loading.value = false;
        return;
    }

    try {
        const res = await axios.get("/api/categories");
        categories.value = res.data;
    } catch (e) {
        console.error("Failed to load categories:", e);
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <div :style="sectionStyle">
        <!-- Header -->
        <div class="text-center mb-10" v-if="tytul || podtytul">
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

        <!-- Loading -->
        <div v-if="loading" :class="['grid gap-8', gridClass]">
            <div v-for="n in cols" :key="n" class="animate-pulse">
                <div
                    class="aspect-video bg-gray-200 mb-3"
                    :style="{ borderRadius: getBorderRadius('lg') }"
                ></div>
                <div class="h-5 bg-gray-200 rounded w-1/2 mx-auto"></div>
            </div>
        </div>

        <!-- Categories -->
        <div
            v-else-if="categories.length > 0"
            :class="['grid gap-8', gridClass]"
        >
            <Link
                v-for="cat in categories"
                :key="cat.id"
                :href="`${linkSklep || '/sklep'}?kategoria=${cat.slug}`"
                class="group relative overflow-hidden"
                :style="{ borderRadius: getBorderRadius('lg') }"
            >
                <div class="aspect-video overflow-hidden">
                    <img
                        v-if="cat.image"
                        :src="cat.image"
                        :alt="cat.name"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                    />
                    <div
                        v-else
                        class="w-full h-full flex items-center justify-center"
                        :style="{ backgroundColor: getColor('primary') + '15' }"
                    >
                        <svg
                            class="w-12 h-12"
                            :style="{ color: getColor('primary') }"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
                            />
                        </svg>
                    </div>
                </div>
                <div
                    class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-5"
                >
                    <div>
                        <h3 class="text-white text-lg font-semibold">
                            {{ cat.name }}
                        </h3>
                        <p
                            v-if="cat.products_count"
                            class="text-white/70 text-sm"
                        >
                            {{ cat.products_count }} produktów
                        </p>
                    </div>
                </div>
            </Link>
        </div>

        <!-- Empty -->
        <div v-else class="text-center py-12">
            <p :style="{ color: getColor('text-secondary') }">
                Brak kategorii do wyświetlenia.
            </p>
        </div>
    </div>
</template>
