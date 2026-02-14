<!--
component_name: "Najnowsze produkty"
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
    iloscProduktow: String, // name: Ilość produktów do wyświetlenia
    przyciskTekst: String, // name: Tekst przycisku „zobacz więcej"
    przyciskLink: String, // name: Link przycisku
    pokazOdznake: Boolean, // name: Pokaż odznakę „Nowość"
});

const { headingClasses, getColor, getSpacing, getBorderRadius } = useTheme();

const products = ref([]);
const loading = ref(true);
const error = ref(null);

const count = computed(() => {
    const n = parseInt(props.iloscProduktow);
    return isNaN(n) || n <= 0 ? 3 : n;
});

const latestProducts = computed(() => {
    return [...products.value]
        .sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
        .slice(0, count.value);
});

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
            title: `Nowy produkt ${i + 1}`,
            slug: `nowy-produkt-${i + 1}`,
            description: "Opis nowego produktu w ofercie.",
            price: (59 + i * 20).toFixed(2),
            image_url: "https://placehold.co/400x400",
            created_at: new Date(Date.now() - i * 86400000).toISOString(),
        }));
        loading.value = false;
        return;
    }

    try {
        const res = await axios.get("/api/products");
        products.value = res.data;
    } catch (err) {
        error.value = err.response?.data?.message || "Błąd ładowania";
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
        <div v-if="loading" class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div v-for="n in count" :key="n" class="animate-pulse">
                <div
                    class="aspect-square bg-gray-200 mb-4"
                    :style="{ borderRadius: getBorderRadius('lg') }"
                ></div>
                <div class="h-4 bg-gray-200 rounded w-2/3 mb-2"></div>
                <div class="h-6 bg-gray-200 rounded w-1/3"></div>
            </div>
        </div>

        <!-- Error -->
        <div v-else-if="error" class="text-center py-12">
            <p :style="{ color: getColor('error') || '#dc2626' }">
                {{ error }}
            </p>
        </div>

        <!-- Products -->
        <div
            v-else-if="latestProducts.length > 0"
            class="grid gap-8 grid-cols-1 md:grid-cols-3"
        >
            <Link
                v-for="product in latestProducts"
                :key="product.id"
                :href="product.url || `/produkt/${product.slug}`"
                class="group flex flex-col gap-4 h-full"
            >
                <div
                    class="overflow-hidden shadow-md relative aspect-square"
                    :style="{ borderRadius: getBorderRadius('lg') }"
                >
                    <img
                        :src="product.image_url"
                        :alt="product.title"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <span
                        v-if="pokazOdznake !== false"
                        class="absolute top-3 left-3 text-xs font-bold px-3 py-1 rounded-full text-white"
                        :style="{ backgroundColor: primaryColor }"
                    >
                        NOWOŚĆ
                    </span>
                </div>
                <div class="py-2 flex-1 flex flex-col">
                    <h3
                        class="text-lg! font-semibold mb-2 transition-colors"
                        :style="{ color: getColor('text') }"
                    >
                        {{ product.title }}
                    </h3>
                    <p
                        v-if="product.description"
                        class="text-sm line-clamp-2 mb-4"
                        :style="{ color: getColor('text-secondary') }"
                        v-html="product.description"
                    ></p>
                    <p
                        class="mt-auto font-bold text-2xl"
                        :style="{ color: primaryColor }"
                    >
                        {{ product.price }} PLN
                    </p>
                </div>
            </Link>
        </div>

        <!-- Empty -->
        <div v-else class="text-center py-12">
            <p :style="{ color: getColor('text-secondary') }">
                Wkrótce pojawią się nowe produkty.
            </p>
        </div>

        <!-- CTA Button -->
        <div v-if="przyciskTekst" class="text-center mt-10">
            <Link
                :href="przyciskLink || '/sklep'"
                class="inline-block px-8 py-3 font-medium text-white hover:opacity-90 transition-opacity"
                :style="{
                    backgroundColor: primaryColor,
                    borderRadius: getBorderRadius('md'),
                }"
            >
                {{ przyciskTekst }}
            </Link>
        </div>
    </div>
</template>
