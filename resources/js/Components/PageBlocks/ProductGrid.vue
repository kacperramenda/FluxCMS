<template>
    <section class="py-16 px-4">
        <div class="container mx-auto">
            <div class="mb-8" v-if="data.showFilters && !loading">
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

            <div
                v-else-if="filteredProducts.length > 0"
                :class="`grid gap-6 md:grid-cols-${data.columns || 3}`"
            >
                <Link
                    v-for="product in filteredProducts"
                    :key="product.id"
                    :href="`/produkt/${product.slug}`"
                    class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow block"
                >
                    <img
                        :src="
                            product.image
                                ? `/storage/${product.image}`
                                : '/images/placeholder.jpg'
                        "
                        :alt="product.title"
                        class="w-full h-48 object-contain"
                    />
                    <div class="p-4">
                        <h3 class="text-xl font-bold mb-2">
                            {{ product.title }}
                        </h3>
                        <div
                            v-if="product.description"
                            v-html="stripTags(product.description)"
                            class="text-gray-600 mb-4 line-clamp-2"
                        ></div>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold text-green-600"
                                >{{ product.price }} PLN</span
                            >
                            <span
                                class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700"
                            >
                                Zobacz więcej
                            </span>
                        </div>
                    </div>
                </Link>
            </div>

            <div v-else class="text-center py-12">
                <p class="text-gray-500 text-lg">
                    Brak produktów do wyświetlenia
                </p>
            </div>
        </div>
    </section>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import axios from "axios";
import { Link } from "@inertiajs/vue3";

const props = defineProps({
    data: {
        type: Object,
        default: () => ({
            columns: 3,
            showFilters: true,
        }),
    },
});

const products = ref([]);
const searchQuery = ref("");
const loading = ref(true);
const error = ref(null);

const stripTags = (html) => {
    const tmp = document.createElement("DIV");
    tmp.innerHTML = html;
    return tmp.textContent || tmp.innerText || "";
};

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
                image: null,
            },
            {
                id: 2,
                title: "Przykładowy Produkt 2",
                slug: "przykladowy-produkt-2",
                description: "Opis drugiego przykładowego produktu",
                price: 149.99,
                image: null,
            },
            {
                id: 3,
                title: "Przykładowy Produkt 3",
                slug: "przykladowy-produkt-3",
                description: "Opis trzeciego przykładowego produktu",
                price: 199.99,
                image: null,
            },
        ];
        loading.value = false;
        return;
    }

    try {
        console.log("ProductGrid: Fetching products from /api/products");
        const response = await axios.get("/api/products");
        console.log("ProductGrid: Received products:", response.data);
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
</script>
