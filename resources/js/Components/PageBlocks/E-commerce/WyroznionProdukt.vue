<!--
component_name: "Wyróżniony produkt"
category: "E-commerce"
-->
<script setup>
import { computed, ref, onMounted } from "vue";
import { Link } from "@inertiajs/vue3";
import { useTheme } from "@/composables/useTheme";
import { useCart } from "@/composables/useCart";

const props = defineProps({
    slugProduktu: String, // name: Slug produktu
    tytulSekcji: String, // name: Tytuł sekcji
    podtytul: String, // name: Podtytuł
    przyciskTekst: String, // name: Tekst przycisku
    pokazCene: Boolean, // name: Pokaż cenę
    pokazDodajDoKoszyka: Boolean, // name: Pokaż „dodaj do koszyka"
    odwrocKolejnosc: Boolean, // name: Obraz po lewej
});

const { headingClasses, getColor, getSpacing, getBorderRadius } = useTheme();
const { addToCart } = useCart();

const product = ref(null);
const isLoading = ref(true);
const showSuccess = ref(false);

const sectionStyle = computed(() => ({
    paddingTop: getSpacing("section"),
    paddingBottom: getSpacing("section"),
}));

const primaryColor = computed(() => getColor("primary"));

const handleAddToCart = () => {
    if (!product.value) return;
    addToCart(product.value, 1);
    showSuccess.value = true;
    setTimeout(() => (showSuccess.value = false), 3000);
};

onMounted(async () => {
    const isVB = window.location.pathname.includes("/admin/visual-builder");
    if (isVB || !props.slugProduktu) {
        product.value = {
            id: 1,
            title: "Przykładowy wyróżniony produkt",
            slug: "przykladowy-produkt",
            description:
                "<p>Opis wyróżnionego produktu. Tutaj pojawi się pełny opis z formatowaniem.</p>",
            price: 249.99,
            image_url: "https://placehold.co/800x600",
            url: "/produkt/przykladowy-produkt",
        };
        isLoading.value = false;
        return;
    }

    try {
        const res = await fetch(`/api/products/${props.slugProduktu}`);
        if (!res.ok) throw new Error("Failed to fetch");
        product.value = await res.json();
    } catch (e) {
        console.error("FeaturedProduct:", e);
    } finally {
        isLoading.value = false;
    }
});
</script>

<template>
    <div :style="sectionStyle">
        <!-- Header -->
        <div class="text-center mb-10" v-if="tytulSekcji || podtytul">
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
                v-if="tytulSekcji"
                :style="{
                    fontFamily: headingClasses.fontFamily,
                    fontWeight: headingClasses.fontWeight,
                    fontSize: 'var(--font-size-h2)',
                    color: getColor('text'),
                }"
            >
                {{ tytulSekcji }}
            </h2>
        </div>

        <!-- Loading -->
        <div v-if="isLoading" class="text-center py-16">
            <div
                class="inline-block w-10 h-10 border-4 border-t-transparent rounded-full animate-spin"
                :style="{
                    borderColor: getColor('primary'),
                    borderTopColor: 'transparent',
                }"
            ></div>
        </div>

        <!-- Product -->
        <div
            v-else-if="product"
            class="flex flex-col md:flex-row items-center gap-12 lg:gap-20"
            :class="{ 'md:flex-row-reverse': !odwrocKolejnosc }"
        >
            <div class="w-full md:w-1/2">
                <img
                    :src="product.image_url"
                    :alt="product.title"
                    class="w-full object-cover shadow-lg"
                    :style="{ borderRadius: getBorderRadius('lg') }"
                />
            </div>
            <div class="flex flex-col gap-5 w-full md:w-1/2">
                <h3
                    :style="{
                        fontFamily: headingClasses.fontFamily,
                        fontWeight: headingClasses.fontWeight,
                        fontSize: 'var(--font-size-h3)',
                        color: getColor('text'),
                    }"
                >
                    {{ product.title }}
                </h3>

                <p
                    v-if="pokazCene !== false"
                    class="text-3xl font-bold"
                    :style="{ color: primaryColor }"
                >
                    {{ product.price }} PLN
                </p>

                <div
                    v-if="product.description"
                    v-html="product.description"
                    class="prose prose-lg max-w-none"
                    :style="{
                        fontSize: 'var(--font-size-base)',
                        color: getColor('text'),
                    }"
                ></div>

                <Transition name="fade">
                    <div
                        v-if="showSuccess"
                        class="px-4 py-2 text-sm font-medium"
                        :style="{
                            backgroundColor:
                                (getColor('success') || '#16a34a') + '15',
                            color: getColor('success') || '#16a34a',
                            borderRadius: getBorderRadius('md'),
                        }"
                    >
                        ✓ Dodano do koszyka!
                    </div>
                </Transition>

                <div class="flex flex-wrap gap-4 mt-2">
                    <Link
                        :href="product.url || `/produkt/${product.slug}`"
                        class="px-6 py-3 font-medium text-white hover:opacity-90 transition-opacity"
                        :style="{
                            backgroundColor: primaryColor,
                            borderRadius: getBorderRadius('md'),
                        }"
                    >
                        {{ przyciskTekst || "Zobacz produkt" }}
                    </Link>
                    <button
                        v-if="pokazDodajDoKoszyka"
                        @click="handleAddToCart"
                        class="px-6 py-3 font-medium border-2 hover:opacity-80 transition-opacity"
                        :style="{
                            borderColor: primaryColor,
                            color: primaryColor,
                            borderRadius: getBorderRadius('md'),
                        }"
                    >
                        Dodaj do koszyka
                    </button>
                </div>
            </div>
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
