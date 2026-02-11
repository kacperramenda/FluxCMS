<template>
    <section class="my-20 px-4 flex flex-col gap-10 items-center">
        <h2 class="mb-8 text-3xl font-bold">Najnowsze produkty</h2>

        <div class="container mx-auto">
            <div v-if="loading" class="text-center py-12">
                <p class="text-gray-500 text-lg">Ładowanie nowości...</p>
            </div>

            <div
                v-else-if="error"
                class="text-center py-12 bg-red-50 rounded-lg p-6"
            >
                <p class="text-red-600 text-lg mb-2">
                    Nie udało się pobrać nowości
                </p>
                <p class="text-red-500 text-sm">{{ error }}</p>
            </div>

            <div
                v-else-if="latestProducts.length > 0"
                class="grid gap-8 grid-cols-1 md:grid-cols-3"
            >
                <Link
                    v-for="product in latestProducts"
                    :key="product.id"
                    :href="product.url || `/products/${product.slug}`"
                    class="bg-white rounded-lg group flex flex-col gap-4 h-full"
                >
                    <div
                        class="overflow-hidden rounded-2xl shadow-md relative aspect-square"
                    >
                        <img
                            :src="product.image_url"
                            :alt="product.title"
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                        />
                        <span
                            class="absolute top-3 left-3 bg-black text-white text-xs font-bold px-3 py-1 rounded-full"
                        >
                            NOWOŚĆ
                        </span>
                    </div>

                    <div class="py-2 flex-1 flex flex-col">
                        <h3
                            class="text-lg! font-semibold mb-2 group-hover:text-gray-700 transition-colors"
                        >
                            {{ product.title }}
                        </h3>
                        <p
                            class="text-gray-500 text-sm line-clamp-2 mb-4"
                            v-html="product.description"
                        ></p>
                        <p
                            class="mt-auto font-bold text-2xl"
                            :style="{ color: colorPrimary }"
                        >
                            {{ product.price }} zł
                        </p>
                    </div>
                </Link>
            </div>

            <div v-else class="text-center py-12">
                <p class="text-gray-500 text-lg">
                    Wkrótce pojawią się nowe produkty.
                </p>
            </div>
        </div>

        <Link
            href="/products"
            :style="primaryButtonStyle"
            class="px-6 py-3 hover:opacity-90 transition-opacity w-max"
        >
            Zobacz wszystkie produkty
        </Link>
    </section>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import axios from "axios";
import { Link } from "@inertiajs/vue3";
import { useTheme } from "@/composables/useTheme";

const products = ref([]);
const loading = ref(true);
const error = ref(null);

const { getColor } = useTheme();

// Obliczamy najnowsze 3 produkty
const latestProducts = computed(() => {
    // Kopiujemy tablicę, sortujemy od najnowszej daty i bierzemy 3 pierwsze
    return [...products.value]
        .sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
        .slice(0, 3);
});

onMounted(async () => {
    // Obsługa Visual Buildera (mock data)
    const isVisualBuilder = window.location.pathname.includes(
        "/admin/visual-builder",
    );

    if (isVisualBuilder) {
        products.value = [
            {
                id: 1,
                title: "Asplenium 'Crispy Wave'",
                slug: "asplenium-crispy-wave",
                description: "Oczyszczająca powietrze paproć.",
                price: 69.0,
                image_url: "https://via.placeholder.com/400x400",
                created_at: "2024-02-15",
            },
            {
                id: 2,
                title: "Fikus Dębolistny",
                slug: "fikus-debolistny",
                description: "Eleganckie drzewko do salonu.",
                price: 75.0,
                image_url: "https://via.placeholder.com/400x400",
                created_at: "2024-02-14",
            },
            {
                id: 3,
                title: "Pilea 'Pieniążek'",
                slug: "pilea-pieniazek",
                description: "Roślina przynosząca szczęście.",
                price: 59.0,
                image_url: "https://via.placeholder.com/400x400",
                created_at: "2024-02-13",
            },
        ];
        loading.value = false;
        return;
    }

    try {
        const response = await axios.get("/api/products");
        // Zakładamy, że API zwraca tablicę produktów
        products.value = response.data;
        loading.value = false;
    } catch (err) {
        console.error("LatestProducts: Failed to load products:", err);
        error.value = err.response?.data?.message || "Błąd ładowania danych";
        loading.value = false;
    }
});

const colorPrimary = computed(() => getColor("primary"));
const primaryButtonStyle = computed(() => ({
    backgroundColor: getColor("primary"),
    color: "#ffffff",
}));
</script>
