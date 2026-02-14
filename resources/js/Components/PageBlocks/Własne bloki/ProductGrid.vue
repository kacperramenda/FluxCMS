<script setup>
import { ref, computed, onMounted } from "vue";
import axios from "axios";
import { Link } from "@inertiajs/vue3";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    columnsMobile: String, // name: Liczba kolumn (mobile)
    columnsTablet: String, // name: Liczba kolumn (tablet)
    columnsDesktop: String, // name: Liczba kolumn (desktop)

    showSearch: Boolean, // name: Pokaż wyszukiwarkę

    pagination: Boolean, // name: Paginacja
    productPerPage: String, // name: Liczba produktów na stronę
});

const products = ref([]);
const searchQuery = ref("");
const loading = ref(true);
const error = ref(null);

const { getColor } = useTheme();

const filteredProducts = computed(() => {
    if (!searchQuery.value) {
        return products.value;
    }

    const query = searchQuery.value.toLowerCase();
    return products.value.filter(
        (product) =>
            product.title.toLowerCase().includes(query) ||
            product.description?.toLowerCase().includes(query),
    );
});

// Responsive columns (mobile, tablet, desktop)
const columnsDesktop = Number(props.columnsDesktop ?? props.columns ?? 4);
const columnsTablet = Number(props.columnsTablet ?? props.columns ?? 3);
const columnsMobile = Number(props.columnsMobile ?? props.columns ?? 1);

const gridClass = computed(() => {
    // Clamp values to reasonable range 1..6
    const clamp = (v) => Math.min(6, Math.max(1, isNaN(v) ? 1 : v));
    const md = clamp(columnsTablet);
    const lg = clamp(columnsDesktop);
    const sm = clamp(columnsMobile);

    return `grid gap-6 grid-cols-${sm} md:grid-cols-${md} lg:grid-cols-${lg}`;
});

onMounted(async () => {
    // Show placeholder products in visual builder
    const isVisualBuilder = window.location.pathname.includes(
        "/admin/visual-builder",
    );
    if (isVisualBuilder) {
        products.value = [
            {
                id: 1,
                title: "Przykładowy Produkt 1",
                slug: "przykladowy-produkt-1",
                description: "Opis pierwszego przykładowego produktu",
                price: 99.99,
                image_url: "https://placehold.co/600x400",
            },
            {
                id: 2,
                title: "Przykładowy Produkt 2",
                slug: "przykladowy-produkt-2",
                description: "Opis drugiego przykładowego produktu",
                price: 149.99,
                image_url: "https://placehold.co/600x400",
            },
            {
                id: 3,
                title: "Przykładowy Produkt 3",
                slug: "przykladowy-produkt-3",
                description: "Opis trzeciego przykładowego produktu",
                price: 199.99,
                image_url: "https://placehold.co/600x400",
            },
        ];
        loading.value = false;
        return;
    }

    try {
        const response = await axios.get("/api/products");
        products.value = response.data;
        loading.value = false;
    } catch (err) {
        console.error("ProductGrid: Failed to load products:", err);
        console.error("ProductGrid: Error details:", err.response);
        error.value =
            err.response?.data?.message || err.message || "Nieznany błąd";
        loading.value = false;
        console.error("ProductGrid: Failed to load products:", error);
        console.error("ProductGrid: Error details:", error.response);
    }
});

const colorPrimary = computed(() => getColor("primary"));

// pagination logic
const currentPage = ref(1);
const productsPerPage = computed(() => {
    const perPage = Number(props.productPerPage);
    return isNaN(perPage) || perPage <= 0 ? 10 : perPage;
});
const totalPages = computed(() =>
    Math.ceil(filteredProducts.value.length / productsPerPage.value),
);
const paginatedProducts = computed(() => {
    if (!props.pagination) {
        return filteredProducts.value;
    }
    const start = (currentPage.value - 1) * productsPerPage.value;
    return filteredProducts.value.slice(start, start + productsPerPage.value);
});
</script>

<template>
    <div>
        <h2 class="mb-8">Lista produktów</h2>
        <div class="mb-8" v-if="props.showSearch && !loading">
            <input
                type="text"
                v-model="searchQuery"
                placeholder="Szukaj produktów..."
                class="w-full max-w-md px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
            />
        </div>

        <div v-if="loading" class="text-center py-12">
            <p class="text-gray-500 text-lg">Ładowanie produktów...</p>
        </div>

        <div
            v-else-if="error"
            class="text-center py-12 bg-red-50 rounded-lg p-6"
        >
            <p class="text-red-600 text-lg mb-2">
                Błąd podczas ładowania produktów
            </p>
            <p class="text-red-500 text-sm">{{ error }}</p>
        </div>

        <div v-else-if="paginatedProducts.length > 0" :class="gridClass">
            <Link
                v-for="product in paginatedProducts"
                :key="product.id"
                :href="product.url || `/produkt/${product.slug}`"
                class="bg-white rounded-lg group flex flex-col gap-4"
            >
                <img
                    :src="product.image_url"
                    :alt="product.title"
                    class="w-full aspect-square object-cover rounded-tr-2xl rounded-bl-2xl shadow-md transition-shadow group-hover:shadow-lg"
                />
                <div class="py-2 flex-1 flex flex-col">
                    <h3 class="text-lg! font-semibold mb-2">
                        {{ product.title }}
                    </h3>
                    <p
                        class="mt-auto font-bold text-xl"
                        :style="{ color: colorPrimary }"
                    >
                        {{ product.price }} PLN
                    </p>
                </div>
            </Link>
        </div>

        <!-- Pagination Controls -->
        <div
            v-if="props.pagination && totalPages > 1"
            class="mt-8 flex justify-center"
        >
            <button
                @click="currentPage--"
                :disabled="currentPage <= 1"
                class="px-4 py-2 mx-1 disabled:opacity-50 text-white"
                :style="{
                    background: colorPrimary,
                }"
            >
                Poprzednia
            </button>
            <span class="px-4 py-2 mx-1">
                {{ currentPage }} z {{ totalPages }}
            </span>
            <button
                @click="currentPage++"
                :disabled="currentPage >= totalPages"
                class="px-4 py-2 mx-1 disabled:opacity-50 text-white"
                :style="{
                    background: colorPrimary,
                }"
            >
                Następna
            </button>
        </div>

        <div
            v-else-if="paginatedProducts.length === 0"
            class="text-center py-12"
        >
            <p class="text-gray-500 text-lg">Brak produktów do wyświetlenia</p>
        </div>
    </div>
</template>
