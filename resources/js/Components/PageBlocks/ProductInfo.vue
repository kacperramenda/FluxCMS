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
                            selectedVariant?.image_url ||
                            product.image_url ||
                            '/images/placeholder.jpg'
                        "
                        :alt="product.title"
                        class="w-full rounded-lg shadow-lg"
                    />
                </div>

                <div>
                    <h1 class="text-4xl font-bold mb-4">{{ product.title }}</h1>

                    <!-- Product Variants Selector -->
                    <div v-if="activeVariants.length > 0" class="mb-6">
                        <p class="text-sm font-semibold text-gray-700 mb-3">
                            Dostępne warianty:
                        </p>
                        <div class="flex flex-wrap gap-2">
                            <button
                                v-for="variant in activeVariants"
                                :key="variant.id"
                                @click="selectVariant(variant)"
                                :class="[
                                    'px-4 py-2 rounded-lg border-2 font-medium transition',
                                    selectedVariant?.id === variant.id
                                        ? 'border-green-600 bg-green-50 text-green-700'
                                        : 'border-gray-300 bg-white text-gray-700 hover:border-gray-400',
                                ]"
                            >
                                {{ variant.name }}
                            </button>
                        </div>
                    </div>

                    <!-- Price and Stock -->
                    <div v-if="selectedVariant" class="mb-6">
                        <div class="text-3xl font-bold text-green-600 mb-2">
                            {{ selectedVariant.price || product.price }} PLN
                        </div>
                        <div class="text-gray-600">
                            <span v-if="selectedVariant.sku">
                                SKU: {{ selectedVariant.sku }}
                            </span>
                            <span v-else-if="product.sku">
                                SKU: {{ product.sku }}
                            </span>
                        </div>
                    </div>

                    <div v-else class="mb-6">
                        <div class="text-3xl font-bold text-green-600 mb-2">
                            {{ product.price }} PLN
                        </div>
                        <div v-if="product.sku" class="text-gray-600">
                            SKU: {{ product.sku }}
                        </div>
                    </div>

                    <!-- Description -->
                    <div
                        v-if="selectedVariant?.description"
                        v-html="selectedVariant.description"
                        class="prose mb-6"
                    ></div>
                    <div
                        v-else
                        v-html="product.description"
                        class="prose mb-6"
                    ></div>

                    <!-- Stock Status -->
                    <div class="mb-6">
                        <span class="text-gray-600">Stan magazynowy: </span>
                        <span
                            :class="
                                currentStock > 0
                                    ? 'text-green-600'
                                    : 'text-red-600'
                            "
                        >
                            {{
                                currentStock > 0
                                    ? `${currentStock} szt.`
                                    : "Brak na stanie"
                            }}
                        </span>
                    </div>

                    <!-- Add to Cart -->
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
                                :max="currentStock"
                                class="w-20 px-4 py-2 border border-gray-300 rounded-lg"
                            />
                            <button
                                @click="addToCart"
                                :disabled="currentStock === 0"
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
import { ref, onMounted, computed } from "vue";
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
const selectedVariant = ref(null);
const quantity = ref(1);
const loading = ref(true);
const error = ref(null);
const showSuccess = ref(false);

const { addToCart: addProductToCart } = useCart();

// Computed property to get active variants
const activeVariants = computed(() => {
    if (!product.value?.variants) return [];
    return product.value.variants.filter((v) => v.is_active);
});

// Computed property to get current stock
const currentStock = computed(() => {
    if (selectedVariant.value) {
        return selectedVariant.value.stock || 0;
    }
    return product.value?.stock || 0;
});

const selectVariant = (variant) => {
    selectedVariant.value = variant;
    quantity.value = 1;
};

const addToCart = () => {
    if (!product.value) return;

    // Create cart item with variant info if selected
    const cartItem = selectedVariant.value
        ? {
              ...product.value,
              variant_id: selectedVariant.value.id,
              variant_name: selectedVariant.value.name,
              variant_sku: selectedVariant.value.sku,
              variant_image: selectedVariant.value.image,
              sku: selectedVariant.value.sku,
              image_url:
                  selectedVariant.value.image_url || product.value.image_url,
          }
        : product.value;

    const success = addProductToCart(cartItem, parseInt(quantity.value));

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
            variants: [
                {
                    id: 1,
                    name: "Czerwony",
                    sku: "RED-001",
                    stock: 5,
                    is_active: true,
                },
                {
                    id: 2,
                    name: "Niebieski",
                    sku: "BLUE-001",
                    stock: 8,
                    is_active: true,
                },
            ],
        };
        loading.value = false;
        if (product.value.variants.length > 0) {
            selectVariant(product.value.variants[0]);
        }
        return;
    }

    // Check if product is already provided from the backend (for product detail pages)
    if (page.props.product) {
        product.value = page.props.product;
        loading.value = false;
        if (product.value.variants?.length > 0) {
            selectVariant(product.value.variants[0]);
        }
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
            if (product.value.variants?.length > 0) {
                selectVariant(product.value.variants[0]);
            }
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
