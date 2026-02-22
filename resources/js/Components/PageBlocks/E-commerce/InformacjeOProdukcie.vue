<!--
component_name: "Informacje o produkcie"
category: "E-commerce"
-->
<script setup>
import { ref, computed, onMounted } from "vue";
import { usePage } from "@inertiajs/vue3";
import axios from "axios";
import { useCart } from "@/composables/useCart";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    przyciskTekst: String, // name: Tekst przycisku koszyka
    pokazWarianty: Boolean, // name: Pokaż warianty
    pokazStan: Boolean, // name: Pokaż stan magazynowy
    pokazSKU: Boolean, // name: Pokaż SKU
});

const { headingClasses, getColor, getSpacing, getBorderRadius } = useTheme();

const page = usePage();
const product = ref(null);
const selectedVariant = ref(null);
const quantity = ref(1);
const loading = ref(true);
const error = ref(null);
const showSuccess = ref(false);
const selectedImage = ref(0);

const { addToCart: addProductToCart } = useCart();

const activeVariants = computed(() => {
    if (!product.value?.variants) return [];
    return product.value.variants.filter((v) => v.is_active);
});

const currentStock = computed(() => {
    if (selectedVariant.value) return selectedVariant.value.stock || 0;
    return product.value?.stock || 0;
});

const currentPrice = computed(() => {
    if (selectedVariant.value?.price) return selectedVariant.value.price;
    return product.value?.price || 0;
});

const productImages = computed(() => {
    const imgs = [];
    if (product.value?.image_url) imgs.push(product.value.image_url);
    if (product.value?.gallery) imgs.push(...product.value.gallery);
    return imgs.length ? imgs : ["https://placehold.co/600x600"];
});

const sectionStyle = computed(() => ({
    paddingTop: getSpacing("section"),
    paddingBottom: getSpacing("section"),
}));

const selectVariant = (variant) => {
    selectedVariant.value = variant;
    quantity.value = 1;
    if (variant.image_url) {
        const idx = productImages.value.indexOf(variant.image_url);
        if (idx >= 0) selectedImage.value = idx;
    }
};

const addToCart = () => {
    if (!product.value) return;
    const cartItem = selectedVariant.value
        ? {
              ...product.value,
              variant_id: selectedVariant.value.id,
              variant_name: selectedVariant.value.name,
              price: selectedVariant.value.price || product.value.price,
              image_url:
                  selectedVariant.value.image_url || product.value.image_url,
          }
        : product.value;

    addProductToCart(cartItem, quantity.value);
    showSuccess.value = true;
    setTimeout(() => (showSuccess.value = false), 3000);
};

onMounted(async () => {
    const isVB = window.location.pathname.includes("/admin/visual-builder");
    if (isVB) {
        product.value = {
            id: 1,
            title: "Przykładowy Produkt",
            slug: "przykladowy-produkt",
            description:
                "<p>To jest opis przykładowego produktu. Tutaj pojawi się pełny opis produktu z możliwością formatowania tekstu.</p>",
            price: 149.99,
            stock: 25,
            sku: "PRD-001",
            image_url: "https://placehold.co/600x600",
            variants: [
                {
                    id: 1,
                    name: "Mały",
                    price: 129.99,
                    stock: 10,
                    is_active: true,
                    sku: "PRD-001-S",
                },
                {
                    id: 2,
                    name: "Duży",
                    price: 169.99,
                    stock: 5,
                    is_active: true,
                    sku: "PRD-001-L",
                },
            ],
        };
        loading.value = false;
        return;
    }

    try {
        const slug =
            page.props.product?.slug ||
            window.location.pathname.split("/").pop();
        const res = await axios.get(`/api/products/${slug}`);
        product.value = res.data;
    } catch (err) {
        error.value =
            err.response?.data?.message || "Nie udało się załadować produktu";
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <div :style="sectionStyle">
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
                Ładowanie produktu...
            </p>
        </div>

        <!-- Error -->
        <div v-else-if="error" class="text-center py-12">
            <p
                class="text-lg mb-4"
                :style="{ color: getColor('error') || '#dc2626' }"
            >
                {{ error }}
            </p>
            <a
                href="/sklep"
                class="inline-block px-6 py-3 font-medium text-white"
                :style="{
                    backgroundColor: getColor('primary'),
                    borderRadius: getBorderRadius('md'),
                }"
            >
                Wróć do sklepu
            </a>
        </div>

        <!-- Product -->
        <div
            v-else-if="product"
            class="grid grid-cols-1 md:grid-cols-2 gap-10 lg:gap-16"
        >
            <!-- Gallery -->
            <div class="flex flex-col gap-4">
                <div
                    class="aspect-square overflow-hidden"
                    :style="{ borderRadius: getBorderRadius('lg') }"
                >
                    <img
                        :src="productImages[selectedImage]"
                        :alt="product.title"
                        class="w-full h-full object-cover shadow-lg"
                    />
                </div>
                <div
                    v-if="productImages.length > 1"
                    class="flex gap-3 overflow-x-auto"
                >
                    <button
                        v-for="(img, idx) in productImages"
                        :key="idx"
                        @click="selectedImage = idx"
                        class="w-20 h-20 flex-shrink-0 overflow-hidden border-2 transition-all"
                        :style="{
                            borderRadius: getBorderRadius('md'),
                            borderColor:
                                selectedImage === idx
                                    ? getColor('primary')
                                    : getColor('text-secondary') + '33',
                        }"
                    >
                        <img
                            :src="img"
                            alt=""
                            class="w-full h-full object-cover"
                        />
                    </button>
                </div>
            </div>

            <!-- Info -->
            <div class="flex flex-col gap-6">
                <h1
                    :style="{
                        fontFamily: headingClasses.fontFamily,
                        fontWeight: headingClasses.fontWeight,
                        fontSize: 'var(--font-size-h2)',
                        color: getColor('text'),
                    }"
                >
                    {{ product.title }}
                </h1>

                <!-- Variants -->
                <div
                    v-if="pokazWarianty !== false && activeVariants.length > 0"
                >
                    <p
                        class="text-sm font-semibold mb-3"
                        :style="{ color: getColor('text-secondary') }"
                    >
                        Dostępne warianty:
                    </p>
                    <div class="flex flex-wrap gap-2">
                        <button
                            v-for="variant in activeVariants"
                            :key="variant.id"
                            @click="selectVariant(variant)"
                            class="px-4 py-2 border-2 font-medium transition-all"
                            :style="{
                                borderRadius: getBorderRadius('md'),
                                borderColor:
                                    selectedVariant?.id === variant.id
                                        ? getColor('primary')
                                        : getColor('text-secondary') + '44',
                                backgroundColor:
                                    selectedVariant?.id === variant.id
                                        ? getColor('primary') + '10'
                                        : 'transparent',
                                color:
                                    selectedVariant?.id === variant.id
                                        ? getColor('primary')
                                        : getColor('text'),
                            }"
                        >
                            {{ variant.name }}
                        </button>
                    </div>
                </div>

                <!-- Price -->
                <div>
                    <p
                        class="text-3xl font-bold"
                        :style="{ color: getColor('primary') }"
                    >
                        {{ currentPrice }} PLN
                    </p>
                    <p
                        v-if="
                            pokazSKU !== false &&
                            (selectedVariant?.sku || product.sku)
                        "
                        class="text-sm mt-1"
                        :style="{ color: getColor('text-secondary') }"
                    >
                        SKU: {{ selectedVariant?.sku || product.sku }}
                    </p>
                </div>

                <!-- Description -->
                <div
                    v-if="selectedVariant?.description || product.description"
                    v-html="selectedVariant?.description || product.description"
                    class="prose prose-lg max-w-none"
                    :style="{
                        color: getColor('text'),
                        fontSize: 'var(--font-size-base)',
                    }"
                ></div>

                <!-- Stock -->
                <div v-if="pokazStan !== false" class="flex items-center gap-2">
                    <span
                        class="text-sm"
                        :style="{ color: getColor('text-secondary') }"
                        >Stan magazynowy:</span
                    >
                    <span
                        class="text-sm font-semibold"
                        :style="{
                            color:
                                currentStock > 0
                                    ? getColor('success') || '#16a34a'
                                    : getColor('error') || '#dc2626',
                        }"
                    >
                        {{
                            currentStock > 0
                                ? `${currentStock} szt.`
                                : "Brak na stanie"
                        }}
                    </span>
                </div>

                <!-- Success -->
                <Transition name="fade">
                    <div
                        v-if="showSuccess"
                        class="px-4 py-3 text-sm font-medium"
                        :style="{
                            backgroundColor:
                                (getColor('success') || '#16a34a') + '15',
                            color: getColor('success') || '#16a34a',
                            borderRadius: getBorderRadius('md'),
                        }"
                    >
                        ✓ Produkt dodany do koszyka!
                    </div>
                </Transition>

                <!-- Add to cart -->
                <div class="flex gap-4">
                    <input
                        type="number"
                        v-model="quantity"
                        min="1"
                        :max="currentStock || 99"
                        class="w-20 px-3 py-3 border text-center"
                        :style="{
                            borderColor: getColor('text-secondary') + '44',
                            borderRadius: getBorderRadius('md'),
                            color: getColor('text'),
                        }"
                    />
                    <button
                        @click="addToCart"
                        :disabled="currentStock === 0"
                        class="flex-1 px-6 py-3 font-semibold text-white transition-all hover:opacity-90 disabled:opacity-40 disabled:cursor-not-allowed"
                        :style="{
                            backgroundColor: getColor('primary'),
                            borderRadius: getBorderRadius('md'),
                        }"
                    >
                        {{ przyciskTekst || "Dodaj do koszyka" }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Not found -->
        <div v-else class="text-center py-16">
            <p :style="{ color: getColor('text-secondary') }">
                Nie znaleziono produktu.
            </p>
        </div>
    </div>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>
