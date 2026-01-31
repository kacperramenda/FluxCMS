<template>
    <section class="py-16 px-4">
        <div class="container mx-auto max-w-4xl">
            <h1 class="text-4xl font-bold mb-8">Koszyk</h1>

            <div v-if="cartItems.length > 0">
                <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
                    <div
                        v-for="item in cartItems"
                        :key="item.id"
                        class="flex gap-4 p-4 border-b last:border-b-0"
                    >
                        <img
                            :src="item.image || '/images/placeholder.jpg'"
                            :alt="item.title"
                            class="w-24 h-24 object-cover rounded"
                        />
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold mb-2">
                                {{ item.title }}
                            </h3>
                            <p class="text-gray-600">{{ item.price }} PLN</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="flex items-center gap-2">
                                <button
                                    @click="decreaseQuantity(item)"
                                    class="w-8 h-8 bg-gray-200 rounded hover:bg-gray-300"
                                >
                                    -
                                </button>
                                <span class="w-12 text-center">{{
                                    item.quantity
                                }}</span>
                                <button
                                    @click="increaseQuantity(item)"
                                    class="w-8 h-8 bg-gray-200 rounded hover:bg-gray-300"
                                >
                                    +
                                </button>
                            </div>
                            <div class="w-24 text-right font-semibold">
                                {{
                                    (item.price * item.quantity).toFixed(2)
                                }}
                                PLN
                            </div>
                            <button
                                @click="removeItem(item)"
                                class="text-red-600 hover:text-red-800"
                            >
                                <svg
                                    class="w-6 h-6"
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

                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-xl font-semibold">Suma:</span>
                        <span class="text-3xl font-bold text-green-600"
                            >{{ totalPrice }} PLN</span
                        >
                    </div>
                    <a
                        href="/zamowienie"
                        class="block w-full bg-green-600 text-white text-center px-6 py-3 rounded-lg hover:bg-green-700 font-semibold"
                    >
                        Przejdź do zamówienia
                    </a>
                </div>
            </div>

            <div v-else class="text-center py-12 bg-white rounded-lg shadow-md">
                <p class="text-gray-500 text-lg mb-4">Twój koszyk jest pusty</p>
                <a
                    href="/sklep"
                    class="inline-block bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700"
                >
                    Przejdź do sklepu
                </a>
            </div>
        </div>
    </section>
</template>

<script setup>
import { ref, computed } from "vue";

const props = defineProps({
    data: {
        type: Object,
        default: () => ({}),
    },
});

// TODO: Replace with actual cart state management (Pinia/Vuex)
const cartItems = ref([
    // Example data
    // { id: 1, title: 'Product 1', price: 99.99, quantity: 2, image: '/images/product1.jpg' }
]);

const totalPrice = computed(() => {
    return cartItems.value
        .reduce((sum, item) => sum + item.price * item.quantity, 0)
        .toFixed(2);
});

const increaseQuantity = (item) => {
    item.quantity++;
};

const decreaseQuantity = (item) => {
    if (item.quantity > 1) {
        item.quantity--;
    }
};

const removeItem = (item) => {
    const index = cartItems.value.findIndex((i) => i.id === item.id);
    if (index > -1) {
        cartItems.value.splice(index, 1);
    }
};
</script>
