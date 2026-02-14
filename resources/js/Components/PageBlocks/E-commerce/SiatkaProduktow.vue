<!--
component_name: "Siatka produktów"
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
    kolumnyMobile: String, // name: Kolumny (mobile)
    kolumnyTablet: String, // name: Kolumny (tablet)
    kolumnyDesktop: String, // name: Kolumny (desktop)
    pokazWyszukiwarke: Boolean, // name: Pokaż wyszukiwarkę
    paginacja: Boolean, // name: Paginacja
    produktyNaStrone: String, // name: Produktów na stronę
    pokazKategorie: Boolean, // name: Pokaż filtr kategorii
});

const { headingClasses, getColor, getSpacing, getBorderRadius } = useTheme();

const products = ref([]);
const categories = ref([]);
const searchQuery = ref("");
const selectedCategory = ref("");
const loading = ref(true);
const error = ref(null);
const currentPage = ref(1);

const filteredProducts = computed(() => {
    let result = products.value;
    if (searchQuery.value) {
        const q = searchQuery.value.toLowerCase();
        result = result.filter(
            (p) =>
                p.title.toLowerCase().includes(q) ||
                p.description?.toLowerCase().includes(q),
        );
    }
    if (selectedCategory.value) {
        result = result.filter(
            (p) =>
                p.category_id === selectedCategory.value ||
                p.category?.slug === selectedCategory.value,
        );
    }
    return result;
});

const productsPerPage = computed(() => {
    const n = Number(props.produktyNaStrone);
    return isNaN(n) || n <= 0 ? 12 : n;
});

const totalPages = computed(() =>
    Math.ceil(filteredProducts.value.length / productsPerPage.value),
);

const paginatedProducts = computed(() => {
    if (!props.paginacja) return filteredProducts.value;
    const start = (currentPage.value - 1) * productsPerPage.value;
    return filteredProducts.value.slice(start, start + productsPerPage.value);
});

const clamp = (v) => Math.min(6, Math.max(1, isNaN(v) ? 1 : v));
const colsDesktop = clamp(Number(props.kolumnyDesktop ?? 4));
const colsTablet = clamp(Number(props.kolumnyTablet ?? 3));
const colsMobile = clamp(Number(props.kolumnyMobile ?? 1));

const gridClass = computed(
    () =>
        `grid gap-6 grid-cols-${colsMobile} md:grid-cols-${colsTablet} lg:grid-cols-${colsDesktop}`,
);

const sectionStyle = computed(() => ({
    paddingTop: getSpacing("section"),
    paddingBottom: getSpacing("section"),
}));

const primaryColor = computed(() => getColor("primary"));

onMounted(async () => {
    const isVB = window.location.pathname.includes("/admin/visual-builder");
    if (isVB) {
        products.value = Array.from({ length: 6 }, (_, i) => ({
            id: i + 1,
            title: `Przykładowy produkt ${i + 1}`,
            slug: `produkt-${i + 1}`,
            description: "Opis przykładowego produktu do podglądu.",
            price: (49.99 + i * 25).toFixed(2),
            image_url: "https://placehold.co/600x600",
        }));
        loading.value = false;
        return;
    }
    try {
        const [prodRes, catRes] = await Promise.all([
            axios.get("/api/products"),
            props.pokazKategorie
                ? axios.get("/api/categories").catch(() => ({ data: [] }))
                : Promise.resolve({ data: [] }),
        ]);
        products.value = prodRes.data;
        categories.value = catRes.data;
    } catch (err) {
        error.value =
            err.response?.data?.message || err.message || "Nieznany błąd";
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

        <!-- Filters -->
        <div
            v-if="(pokazWyszukiwarke || pokazKategorie) && !loading"
            class="flex flex-col sm:flex-row gap-4 mb-8"
        >
            <input
                v-if="pokazWyszukiwarke"
                type="text"
                v-model="searchQuery"
                placeholder="Szukaj produktów..."
                class="flex-1 max-w-md px-4 py-2.5 border outline-none transition-all"
                :style="{
                    borderColor: getColor('text-secondary') + '44',
                    borderRadius: getBorderRadius('md'),
                    color: getColor('text'),
                }"
            />
            <select
                v-if="pokazKategorie && categories.length > 0"
                v-model="selectedCategory"
                class="px-4 py-2.5 border outline-none"
                :style="{
                    borderColor: getColor('text-secondary') + '44',
                    borderRadius: getBorderRadius('md'),
                    color: getColor('text'),
                }"
            >
                <option value="">Wszystkie kategorie</option>
                <option
                    v-for="cat in categories"
                    :key="cat.id"
                    :value="cat.slug || cat.id"
                >
                    {{ cat.name }}
                </option>
            </select>
        </div>

        <!-- Loading -->
        <div v-if="loading" class="text-center py-16">
            <div
                class="inline-block w-10 h-10 border-4 border-t-transparent rounded-full animate-spin mb-4"
                :style="{
                    borderColor: getColor('primary'),
                    borderTopColor: 'transparent',
                }"
            ></div>
            <p :style="{ color: getColor('text-secondary') }">
                Ładowanie produktów...
            </p>
        </div>

        <!-- Error -->
        <div
            v-else-if="error"
            class="text-center py-12 rounded-lg p-6"
            :style="{ backgroundColor: getColor('error') + '10' }"
        >
            <p
                class="text-lg! mb-2"
                :style="{ color: getColor('error') || '#dc2626' }"
            >
                Błąd podczas ładowania produktów
            </p>
            <p
                class="text-sm"
                :style="{ color: getColor('error') || '#dc2626' }"
            >
                {{ error }}
            </p>
        </div>

        <!-- Products Grid -->
        <div v-else-if="paginatedProducts.length > 0" :class="gridClass">
            <Link
                v-for="product in paginatedProducts"
                :key="product.id"
                :href="product.url || `/produkt/${product.slug}`"
                class="group flex flex-col gap-4"
            >
                <div
                    class="aspect-square overflow-hidden shadow-md transition-shadow group-hover:shadow-lg"
                    :style="{ borderRadius: getBorderRadius('lg') }"
                >
                    <img
                        :src="product.image_url"
                        :alt="product.title"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                </div>
                <div class="py-2 flex-1 flex flex-col">
                    <h3
                        class="text-lg! font-semibold mb-2 transition-colors"
                        :style="{ color: getColor('text') }"
                    >
                        {{ product.title }}
                    </h3>
                    <p
                        class="mt-auto font-bold text-xl"
                        :style="{ color: primaryColor }"
                    >
                        {{ product.price }} PLN
                    </p>
                </div>
            </Link>
        </div>

        <!-- Empty -->
        <div v-else class="text-center py-16">
            <svg
                class="w-16 h-16 mx-auto mb-4"
                :style="{ color: getColor('text-secondary') + '66' }"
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
            <p :style="{ color: getColor('text-secondary') }">
                Brak produktów do wyświetlenia.
            </p>
        </div>

        <!-- Pagination -->
        <div
            v-if="paginacja && totalPages > 1"
            class="mt-10 flex justify-center items-center gap-2"
        >
            <button
                @click="currentPage--"
                :disabled="currentPage <= 1"
                class="px-4 py-2 text-sm font-medium transition-opacity disabled:opacity-40"
                :style="{
                    backgroundColor: primaryColor,
                    color: '#fff',
                    borderRadius: getBorderRadius('md'),
                }"
            >
                ← Poprzednia
            </button>
            <span
                class="px-4 py-2 text-sm"
                :style="{ color: getColor('text-secondary') }"
            >
                {{ currentPage }} z {{ totalPages }}
            </span>
            <button
                @click="currentPage++"
                :disabled="currentPage >= totalPages"
                class="px-4 py-2 text-sm font-medium transition-opacity disabled:opacity-40"
                :style="{
                    backgroundColor: primaryColor,
                    color: '#fff',
                    borderRadius: getBorderRadius('md'),
                }"
            >
                Następna →
            </button>
        </div>
    </div>
</template>
