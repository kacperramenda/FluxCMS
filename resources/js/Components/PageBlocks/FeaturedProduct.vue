<!--
component_name: "Wyróżniony produkt"
category: "Sklep"
-->
<script setup>
import { computed, onMounted } from "vue";
import { useTheme } from "@/composables/useTheme";
import { Link } from "@inertiajs/vue3";
import { ref } from "vue";

const props = defineProps({
    productSlug: String, // type: String | name: Slug produktu do wyświetlenia
    buttonText: String, // type: String | name: Tekst przycisku
});

const { getColor } = useTheme();

const product = ref(null);
const isLoading = ref(true);

const fetchProduct = async () => {
    if (!props.productSlug) return;

    try {
        const response = await fetch(`/api/products/${props.productSlug}`);
        if (!response.ok) throw new Error("Failed to fetch product");

        product.value = await response.json();
        console.log("Fetched product:", product.value);
    } catch (error) {
        console.error("Error fetching product:", error);
    } finally {
        isLoading.value = false;
    }
};

onMounted(() => {
    fetchProduct();
});

const primaryButtonStyle = computed(() => ({
    backgroundColor: getColor("primary"),
    color: "#ffffff",
}));
</script>

<template>
    <section v-if="product" class="container mx-auto py-12 px-6 my-30">
        <div class="flex flex-col md:flex-row items-center gap-20">
            <img
                :src="product.image_url"
                :alt="product.title"
                class="w-full md:w-1/2 rounded-tr-2xl rounded-bl-2xl object-cover shadow-lg"
            />
            <div class="flex flex-col gap-4 w-full md:w-1/2">
                <h3 class="text-2xl font-semibold">{{ product.title }}</h3>

                <p class="text-3xl font-bold">{{ product.price }} zł</p>

                <div v-html="product.description"></div>

                <Link
                    :href="product.url"
                    :style="primaryButtonStyle"
                    class="px-6 py-3 rounded hover:opacity-90 transition-opacity w-max"
                >
                    {{ buttonText }}
                </Link>
            </div>
        </div>
    </section>

    <div v-else-if="isLoading" class="container mx-auto py-12 px-6 text-center">
        Ładowanie produktu...
    </div>
</template>
