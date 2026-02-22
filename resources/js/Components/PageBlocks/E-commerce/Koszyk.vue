<!--
component_name: "Koszyk"
category: "E-commerce"
-->
<script setup>
import { computed } from "vue";
import { Link } from "@inertiajs/vue3";
import { useCart } from "@/composables/useCart";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    tytul: String, // name: Tytuł
    przyciskZamowienie: String, // name: Tekst przycisku zamówienia
    przyciskSklep: String, // name: Tekst przycisku „wróć do sklepu"
    linkZamowienie: String, // name: Link do strony zamówienia
    linkSklep: String, // name: Link do sklepu
});

const { headingClasses, getColor, getSpacing, getBorderRadius } = useTheme();

const {
    cartItems,
    totalPrice,
    increaseQuantity: increase,
    decreaseQuantity: decrease,
    removeFromCart,
} = useCart();

const sectionStyle = computed(() => ({
    paddingTop: getSpacing("section"),
    paddingBottom: getSpacing("section"),
}));

const primaryColor = computed(() => getColor("primary"));
</script>

<template>
    <div :style="sectionStyle">
        <h1
            class="mb-8"
            :style="{
                fontFamily: headingClasses.fontFamily,
                fontWeight: headingClasses.fontWeight,
                fontSize: 'var(--font-size-h2)',
                color: getColor('text'),
            }"
        >
            {{ tytul || "Koszyk" }}
        </h1>

        <!-- Cart Items -->
        <div v-if="cartItems.length > 0">
            <div
                class="overflow-hidden mb-6 border"
                :style="{
                    borderRadius: getBorderRadius('lg'),
                    borderColor: getColor('text-secondary') + '22',
                }"
            >
                <div
                    v-for="item in cartItems"
                    :key="item.id"
                    class="flex flex-col sm:flex-row gap-4 p-4 border-b last:border-b-0 items-start sm:items-center"
                    :style="{ borderColor: getColor('text-secondary') + '22' }"
                >
                    <img
                        :src="item.image || '/images/placeholder.jpg'"
                        :alt="item.title"
                        class="w-24 h-24 object-cover flex-shrink-0"
                        :style="{ borderRadius: getBorderRadius('md') }"
                    />
                    <div class="flex-1 min-w-0">
                        <h3
                            class="text-lg font-semibold mb-1 truncate"
                            :style="{ color: getColor('text') }"
                        >
                            {{ item.title }}
                        </h3>
                        <p
                            class="text-sm"
                            :style="{ color: getColor('text-secondary') }"
                        >
                            {{ item.price }} PLN / szt.
                        </p>
                    </div>
                    <div class="flex items-center gap-4 flex-shrink-0">
                        <div class="flex items-center gap-1">
                            <button
                                @click="decrease(item.id)"
                                class="w-8 h-8 flex items-center justify-center border transition-colors hover:opacity-80"
                                :style="{
                                    borderRadius: getBorderRadius('sm'),
                                    borderColor:
                                        getColor('text-secondary') + '44',
                                    color: getColor('text'),
                                }"
                            >
                                −
                            </button>
                            <span
                                class="w-10 text-center text-sm font-medium"
                                :style="{ color: getColor('text') }"
                            >
                                {{ item.quantity }}
                            </span>
                            <button
                                @click="increase(item.id)"
                                class="w-8 h-8 flex items-center justify-center border transition-colors hover:opacity-80"
                                :style="{
                                    borderRadius: getBorderRadius('sm'),
                                    borderColor:
                                        getColor('text-secondary') + '44',
                                    color: getColor('text'),
                                }"
                            >
                                +
                            </button>
                        </div>
                        <div
                            class="w-24 text-right font-semibold"
                            :style="{ color: getColor('text') }"
                        >
                            {{ (item.price * item.quantity).toFixed(2) }} PLN
                        </div>
                        <button
                            @click="removeFromCart(item.id)"
                            class="p-1 transition-opacity hover:opacity-70"
                            :style="{ color: getColor('error') || '#dc2626' }"
                        >
                            <svg
                                class="w-5 h-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"
                                />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Summary -->
            <div
                class="p-6 border"
                :style="{
                    borderRadius: getBorderRadius('lg'),
                    borderColor: getColor('text-secondary') + '22',
                }"
            >
                <div class="flex justify-between items-center mb-6">
                    <span
                        class="text-lg font-semibold"
                        :style="{ color: getColor('text') }"
                    >
                        Suma:
                    </span>
                    <span
                        class="text-3xl font-bold"
                        :style="{ color: getColor('primary') }"
                    >
                        {{ totalPrice }} PLN
                    </span>
                </div>
                <Link
                    :href="linkZamowienie || '/zamowienie'"
                    class="block w-full text-center px-6 py-3 font-semibold text-white transition-all hover:opacity-90"
                    :style="{
                        backgroundColor: primaryColor,
                        borderRadius: getBorderRadius('md'),
                    }"
                >
                    {{ przyciskZamowienie || "Przejdź do zamówienia" }}
                </Link>
            </div>
        </div>

        <!-- Empty Cart -->
        <div
            v-else
            class="text-center py-16 border"
            :style="{
                borderRadius: getBorderRadius('lg'),
                borderColor: getColor('text-secondary') + '22',
            }"
        >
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
                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"
                />
            </svg>
            <p
                class="text-lg mb-4"
                :style="{ color: getColor('text-secondary') }"
            >
                Twój koszyk jest pusty
            </p>
            <Link
                :href="linkSklep || '/sklep'"
                class="inline-block px-6 py-3 font-medium text-white transition-all hover:opacity-90"
                :style="{
                    backgroundColor: primaryColor,
                    borderRadius: getBorderRadius('md'),
                }"
            >
                {{ przyciskSklep || "Przejdź do sklepu" }}
            </Link>
        </div>
    </div>
</template>
