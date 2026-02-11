<script setup>
import { ref, computed, onUnmounted } from "vue";
import { Link } from "@inertiajs/vue3";
import { useCart } from "@/composables/useCart";
import { useTheme } from "@/composables/useTheme";

const {
    cartItems: items,
    totalItems,
    totalPrice: total,
    removeFromCart: removeItem,
} = useCart();
const { getColor } = useTheme();
const isOpen = ref(false);
let closeTimeout = null;

const cartColor = computed(() => getColor("primary"));

const openDropdown = () => {
    if (closeTimeout) {
        clearTimeout(closeTimeout);
        closeTimeout = null;
    }
    isOpen.value = true;
};

const closeDropdown = () => {
    closeTimeout = setTimeout(() => {
        isOpen.value = false;
    }, 200); // 200ms delay before closing
};

const handleMouseEnter = () => {
    openDropdown();
};

const handleMouseLeave = () => {
    closeDropdown();
};

// Clean up timeout on component unmount
onUnmounted(() => {
    if (closeTimeout) {
        clearTimeout(closeTimeout);
    }
});
</script>

<template>
    <div
        class="cart-dropdown-container relative"
        @mouseenter="handleMouseEnter"
        @mouseleave="handleMouseLeave"
    >
        <div
            class="relative flex items-center gap-2 p-2 rounded-lg transition-colors cursor-pointer"
            :style="{ color: isOpen ? cartColor : 'inherit' }"
            aria-label="Koszyk"
        >
            <svg
                xmlns="http://www.w3.org/2000/svg"
                class="h-6 w-6"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="2"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"
                />
            </svg>
            <span
                v-if="totalItems > 0"
                class="absolute -top-1 -right-1 flex items-center justify-center w-5 h-5 text-xs font-bold text-white rounded-full"
                :style="{ backgroundColor: cartColor }"
            >
                {{ totalItems }}
            </span>
        </div>

        <!-- Dropdown -->
        <Transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0 translate-y-1"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition ease-in duration-150"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 translate-y-1"
        >
            <div
                v-if="isOpen"
                class="absolute right-0 top-full mt-2 w-80 bg-white rounded-lg shadow-xl border border-gray-200 z-50"
            >
                <!-- Header -->
                <div class="px-4 py-3 border-b border-gray-200">
                    <h3 class="text-lg! font-semibold">
                        Koszyk
                        <span class="text-sm text-gray-500"
                            >({{ totalItems }}
                            {{
                                totalItems === 1 ? "produkt" : "produkty"
                            }})</span
                        >
                    </h3>
                </div>

                <!-- Cart Items -->
                <div class="max-h-96 overflow-y-auto">
                    <div
                        v-if="items.length === 0"
                        class="px-4 py-8 text-center"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-12 w-12 mx-auto text-gray-400 mb-2"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"
                            />
                        </svg>
                        <p class="text-gray-500">Koszyk jest pusty</p>
                    </div>

                    <div v-else class="divide-y divide-gray-200">
                        <div
                            v-for="item in items"
                            :key="item.id"
                            class="px-4 py-3 hover:bg-gray-50 transition-colors"
                        >
                            <div class="flex gap-3">
                                <img
                                    v-if="item.image"
                                    :src="item.image"
                                    :alt="item.title"
                                    class="w-16 h-16 object-cover rounded"
                                />
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm! font-medium truncate">
                                        {{ item.title }}
                                    </h4>
                                    <div
                                        class="flex items-center justify-between mt-1"
                                    >
                                        <span class="text-sm text-gray-600">
                                            {{ item.quantity }} x
                                            {{ item.price }} PLN
                                        </span>
                                        <button
                                            @click="removeItem(item.id)"
                                            class="text-red-500 hover:text-red-700 transition-colors"
                                            aria-label="Usuń z koszyka"
                                        >
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                                                />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div
                    v-if="items.length > 0"
                    class="px-4 py-3 border-t border-gray-200"
                >
                    <div class="flex justify-between items-center mb-3">
                        <span class="font-semibold">Suma:</span>
                        <span
                            class="text-xl font-bold"
                            :style="{ color: cartColor }"
                        >
                            {{ total }} PLN
                        </span>
                    </div>
                    <Link
                        href="/koszyk"
                        @click="closeDropdown"
                        class="block w-full text-center px-4 py-2 rounded-lg text-white font-medium transition-colors"
                        :style="{ backgroundColor: cartColor }"
                    >
                        Przejdź do koszyka
                    </Link>
                </div>
            </div>
        </Transition>
    </div>
</template>

<style scoped>
.cart-dropdown-container {
    position: relative;
}
</style>
