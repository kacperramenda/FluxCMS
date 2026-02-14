<!--
component_name: "Kategorie bloga"
category: "Blog"
-->
<script setup>
import { ref, computed, onMounted } from "vue";
import axios from "axios";
import { Link } from "@inertiajs/vue3";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    tytul: String, // name: Tytuł sekcji
    podtytul: String, // name: Podtytuł
    pokazIloscPostow: Boolean, // name: Pokaż ilość postów
    uklad: String, // name: Układ (siatka, lista)
});

const { headingClasses, getColor, getSpacing, getBorderRadius } = useTheme();

const categories = ref([]);
const loading = ref(true);

const sectionStyle = computed(() => ({
    paddingTop: getSpacing("section"),
    paddingBottom: getSpacing("section"),
}));

const isGrid = computed(() => props.uklad !== "lista");

onMounted(async () => {
    const isVB = window.location.pathname.includes("/admin/visual-builder");
    if (isVB) {
        categories.value = [
            {
                id: 1,
                name: "Technologia",
                slug: "technologia",
                posts_count: 12,
            },
            { id: 2, name: "Lifestyle", slug: "lifestyle", posts_count: 8 },
            { id: 3, name: "Podróże", slug: "podroze", posts_count: 15 },
            { id: 4, name: "Biznes", slug: "biznes", posts_count: 6 },
            { id: 5, name: "Design", slug: "design", posts_count: 10 },
            { id: 6, name: "Marketing", slug: "marketing", posts_count: 4 },
        ];
        loading.value = false;
        return;
    }

    try {
        const res = await axios.get("/api/blog-categories");
        categories.value = res.data;
    } catch {
        // fallback, categories may not have an endpoint
        try {
            const res = await axios.get("/api/categories");
            categories.value = res.data;
        } catch (err) {
            console.error("KategorieBloga:", err);
        }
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
        <div v-if="loading" class="flex flex-wrap gap-3 justify-center">
            <div
                v-for="n in 4"
                :key="n"
                class="animate-pulse h-10 w-32 bg-gray-200 rounded-full"
            ></div>
        </div>

        <!-- Grid layout -->
        <div
            v-else-if="isGrid && categories.length > 0"
            class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4"
        >
            <Link
                v-for="cat in categories"
                :key="cat.id"
                :href="`/blog?kategoria=${cat.slug}`"
                class="group flex flex-col items-center justify-center p-6 border transition-all hover:shadow-md"
                :style="{
                    borderRadius: getBorderRadius('lg'),
                    borderColor: getColor('text-secondary') + '22',
                }"
            >
                <h3
                    class="font-semibold text-center mb-1 group-hover:opacity-80 transition-opacity"
                    :style="{
                        color: getColor('text'),
                        fontSize: 'var(--font-size-base)',
                    }"
                >
                    {{ cat.name }}
                </h3>
                <p
                    v-if="
                        pokazIloscPostow !== false &&
                        cat.posts_count !== undefined
                    "
                    class="text-sm"
                    :style="{ color: getColor('text-secondary') }"
                >
                    {{ cat.posts_count }} wpisów
                </p>
            </Link>
        </div>

        <!-- List / Tags layout -->
        <div
            v-else-if="!isGrid && categories.length > 0"
            class="flex flex-wrap gap-3 justify-center"
        >
            <Link
                v-for="cat in categories"
                :key="cat.id"
                :href="`/blog?kategoria=${cat.slug}`"
                class="px-5 py-2.5 border font-medium transition-all hover:opacity-80"
                :style="{
                    borderRadius: getBorderRadius('full') || '9999px',
                    borderColor: getColor('primary') + '44',
                    color: getColor('primary'),
                    fontSize: 'var(--font-size-small)',
                }"
            >
                {{ cat.name }}
                <span
                    v-if="
                        pokazIloscPostow !== false &&
                        cat.posts_count !== undefined
                    "
                    class="opacity-60 ml-1"
                >
                    ({{ cat.posts_count }})
                </span>
            </Link>
        </div>

        <!-- Empty -->
        <div v-else class="text-center py-8">
            <p :style="{ color: getColor('text-secondary') }">
                Brak kategorii.
            </p>
        </div>
    </div>
</template>
