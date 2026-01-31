<template>
    <section class="py-16 px-4">
        <div class="container mx-auto">
            <div v-if="loading" class="text-center py-12">
                <p class="text-gray-500 text-lg">Ładowanie produktu...</p>
            </div>

            <div
                v-else-if="error"
                class="text-center py-12 bg-red-50 rounded-lg p-6"
            >
                <p class="text-red-600 text-lg mb-2">
                    Błąd podczas ładowania produktu
                </p>
                <p class="text-red-500 text-sm">{{ error }}</p>
            </div>

            <div v-else-if="product" class="grid md:grid-cols-2 gap-8">
                <div>
                    <img
                        :src="
                            product.image
                                ? `/storage/${product.image}`
                                : '/images/placeholder.jpg'
                        "
                        :alt="product.title"
                        class="w-full rounded-lg shadow-lg"
                    />
                </div>

                <div>
                    <h1 class="text-4xl font-bold mb-4">{{ product.title }}</h1>
                    <div class="text-3xl font-bold text-green-600 mb-6">
                        {{ product.price }} PLN
                    </div>

                    <div v-html="product.description" class="prose mb-6"></div>

                    <div class="mb-6">
                        <span class="text-gray-600">Stan magazynowy: </span>
                        <span
                            :class="
                                product.stock > 0
                                    ? 'text-green-600'
                                    : 'text-red-600'
                            "
                        >
                            {{
                                product.stock > 0
                                    ? `${product.stock} szt.`
                                    : "Brak na stanie"
                            }}
                        </span>
                    </div>

                    <div class="mb-4">
                        <div
                            v-if="showSuccess"
                            class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4"
                        >
                            ✓ Produkt dodany do koszyka!
                        </div>

                        <div class="flex gap-4">
                            <input
                                type="number"
                                v-model="quantity"
                                min="1"
                                :max="product.stock"
                                class="w-20 px-4 py-2 border border-gray-300 rounded-lg"
                            />
                            <button
                                @click="addToCart"
                                :disabled="product.stock === 0"
                                class="flex-1 bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 disabled:bg-gray-400 disabled:cursor-not-allowed font-semibold"
                            >
                                Dodaj do koszyka
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div v-else class="text-center py-12">
                <p class="text-gray-500 text-lg">Nie znaleziono produktu</p>
            </div>
        </div>
    </section>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { usePage } from "@inertiajs/vue3";
import axios from "axios";
import { useCart } from "@/composables/useCart";

const props = defineProps({
    data: {
        type: Object,
        default: () => ({}),
    },
});

const page = usePage();
const product = ref(null);
const quantity = ref(1);
const loading = ref(true);
const error = ref(null);
const showSuccess = ref(false);

const { addToCart: addProductToCart } = useCart();

const addToCart = () => {
    if (!product.value) return;

    const success = addProductToCart(product.value, parseInt(quantity.value));

    if (success) {
        showSuccess.value = true;
        setTimeout(() => {
            showSuccess.value = false;
        }, 3000);

        // Reset quantity to 1 after adding
        quantity.value = 1;
    }
};

onMounted(async () => {
    // Don't try to load product in visual builder
    const isVisualBuilder = window.location.pathname.includes(
        "/admin/visual-builder",
    );
    if (isVisualBuilder) {
        // Show placeholder data in visual builder
        product.value = {
            title: "Przykładowy Produkt",
            price: 99.99,
            description:
                "To jest opis produktu. W edytorze wizualnym wyświetlany jest przykładowy produkt.",
            stock: 10,
            image: null,
        };
        loading.value = false;
        return;
    }

    // Check if product is already provided from the backend (for product detail pages)
    if (page.props.product) {
        product.value = page.props.product;
        loading.value = false;
        return;
    }

    // Otherwise, try to fetch from URL (fallback for standalone usage)
    try {
        const pathParts = window.location.pathname.split("/");
        const slug = pathParts[pathParts.length - 1];

        // Only fetch if we have a valid slug
        if (slug && slug !== "produkt") {
            console.log("ProductInfo: Fetching product:", slug);
            const response = await axios.get(`/api/products/${slug}`);
            console.log("ProductInfo: Received product:", response.data);
            product.value = response.data;
        }
        loading.value = false;
    } catch (err) {
        console.error("ProductInfo: Failed to load product:", err);
        console.error("ProductInfo: Error details:", err.response);
        error.value =
            err.response?.data?.message || err.message || "Nieznany błąd";
        loading.value = false;
    }
});
</script>
