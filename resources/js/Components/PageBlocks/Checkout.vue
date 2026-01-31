<template>
    <section class="py-16 px-4">
        <div class="container mx-auto max-w-4xl">
            <h1 class="text-4xl font-bold mb-8">Zamówienie</h1>

            <!-- Success Message -->
            <div
                v-if="orderSuccess"
                class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-lg mb-6"
            >
                <h2 class="text-2xl font-bold mb-2">✓ Zamówienie złożone!</h2>
                <p class="mb-2">
                    Dziękujemy za zamówienie. Numer zamówienia:
                    <strong>{{ orderNumber }}</strong>
                </p>
                <p class="mb-4">
                    Potwierdzenie zostało wysłane na adres email.
                </p>
                <a
                    href="/sklep"
                    class="inline-block bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700"
                >
                    Wróć do sklepu
                </a>
            </div>

            <!-- Error Message -->
            <div
                v-if="errorMessage"
                class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-lg mb-6"
            >
                {{ errorMessage }}
            </div>

            <!-- Empty Cart -->
            <div
                v-if="!orderSuccess && cartItems.length === 0"
                class="bg-gray-100 text-center py-12 rounded-lg"
            >
                <p class="text-gray-600 text-lg mb-4">Twój koszyk jest pusty</p>
                <a
                    href="/sklep"
                    class="inline-block bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700"
                >
                    Przejdź do sklepu
                </a>
            </div>

            <!-- Checkout Form -->
            <div
                v-if="!orderSuccess && cartItems.length > 0"
                class="grid md:grid-cols-3 gap-8"
            >
                <div class="md:col-span-2">
                    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                        <h2 class="text-2xl font-semibold mb-4">
                            Dane do wysyłki
                        </h2>
                        <form @submit.prevent="submitOrder">
                            <div class="grid md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label
                                        class="block text-sm font-medium mb-2"
                                        >Imię</label
                                    >
                                    <input
                                        type="text"
                                        v-model="form.firstName"
                                        required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                                    />
                                </div>
                                <div>
                                    <label
                                        class="block text-sm font-medium mb-2"
                                        >Nazwisko</label
                                    >
                                    <input
                                        type="text"
                                        v-model="form.lastName"
                                        required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                                    />
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium mb-2"
                                    >Email</label
                                >
                                <input
                                    type="email"
                                    v-model="form.email"
                                    required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                                />
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium mb-2"
                                    >Telefon</label
                                >
                                <input
                                    type="tel"
                                    v-model="form.phone"
                                    required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                                />
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium mb-2"
                                    >Adres</label
                                >
                                <input
                                    type="text"
                                    v-model="form.address"
                                    required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                                />
                            </div>

                            <div class="grid md:grid-cols-3 gap-4 mb-4">
                                <div>
                                    <label
                                        class="block text-sm font-medium mb-2"
                                        >Kod pocztowy</label
                                    >
                                    <input
                                        type="text"
                                        v-model="form.postalCode"
                                        required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                                    />
                                </div>
                                <div class="md:col-span-2">
                                    <label
                                        class="block text-sm font-medium mb-2"
                                        >Miasto</label
                                    >
                                    <input
                                        type="text"
                                        v-model="form.city"
                                        required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                                    />
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium mb-2"
                                    >Uwagi do zamówienia (opcjonalnie)</label
                                >
                                <textarea
                                    v-model="form.notes"
                                    rows="3"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                                ></textarea>
                            </div>
                        </form>
                    </div>

                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h2 class="text-2xl font-semibold mb-4">
                            Metoda płatności
                        </h2>
                        <div class="space-y-3">
                            <label
                                class="flex items-center gap-3 cursor-pointer"
                            >
                                <input
                                    type="radio"
                                    v-model="form.paymentMethod"
                                    value="transfer"
                                    class="w-5 h-5"
                                />
                                <span>Przelew bankowy</span>
                            </label>
                            <label
                                class="flex items-center gap-3 cursor-pointer"
                            >
                                <input
                                    type="radio"
                                    v-model="form.paymentMethod"
                                    value="cod"
                                    class="w-5 h-5"
                                />
                                <span>Płatność przy odbiorze</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                        <h2 class="text-2xl font-semibold mb-4">
                            Podsumowanie
                        </h2>

                        <div class="space-y-2 mb-4 pb-4 border-b">
                            <div
                                v-for="item in cartItems"
                                :key="item.id"
                                class="flex justify-between text-sm"
                            >
                                <span
                                    >{{ item.title }} ×
                                    {{ item.quantity }}</span
                                >
                                <span
                                    >{{
                                        (item.price * item.quantity).toFixed(2)
                                    }}
                                    PLN</span
                                >
                            </div>
                        </div>

                        <div class="flex justify-between items-center mb-2">
                            <span>Wysyłka:</span>
                            <span>15.00 PLN</span>
                        </div>

                        <div
                            class="flex justify-between items-center mb-6 pt-4 border-t"
                        >
                            <span class="text-xl font-semibold">Suma:</span>
                            <span class="text-2xl font-bold text-green-600"
                                >{{ totalWithShipping }} PLN</span
                            >
                        </div>

                        <button
                            @click="submitOrder"
                            :disabled="isSubmitting || cartItems.length === 0"
                            class="w-full bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 font-semibold disabled:bg-gray-400 disabled:cursor-not-allowed"
                        >
                            <span v-if="isSubmitting">Przetwarzanie...</span>
                            <span v-else>Złóż zamówienie</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { ref, computed } from "vue";
import { useCart } from "@/composables/useCart";
import axios from "axios";
import { router } from "@inertiajs/vue3";

const props = defineProps({
    data: {
        type: Object,
        default: () => ({}),
    },
});

const form = ref({
    firstName: "",
    lastName: "",
    email: "",
    phone: "",
    address: "",
    postalCode: "",
    city: "",
    notes: "",
    paymentMethod: "transfer",
});

const { cartItems, totalPrice, clearCart } = useCart();
const isSubmitting = ref(false);
const orderSuccess = ref(false);
const orderNumber = ref("");
const errorMessage = ref("");

const shippingCost = 15.0;

const subtotal = computed(() => {
    return parseFloat(totalPrice.value);
});

const totalWithShipping = computed(() => {
    return (subtotal.value + shippingCost).toFixed(2);
});

const submitOrder = async () => {
    if (cartItems.value.length === 0) {
        errorMessage.value = "Twój koszyk jest pusty";
        return;
    }

    if (
        !form.value.firstName ||
        !form.value.lastName ||
        !form.value.email ||
        !form.value.phone ||
        !form.value.address ||
        !form.value.postalCode ||
        !form.value.city
    ) {
        errorMessage.value = "Wypełnij wszystkie wymagane pola";
        return;
    }

    isSubmitting.value = true;
    errorMessage.value = "";

    try {
        const response = await axios.post("/api/orders", {
            customer_name: `${form.value.firstName} ${form.value.lastName}`,
            customer_email: form.value.email,
            customer_phone: form.value.phone,
            shipping_address: `${form.value.address}, ${form.value.postalCode} ${form.value.city}`,
            payment_method: form.value.paymentMethod,
            notes: form.value.notes,
            items: cartItems.value.map((item) => ({
                id: item.id,
                quantity: item.quantity,
            })),
            total_amount: parseFloat(totalWithShipping.value),
        });

        if (response.data.success) {
            orderNumber.value = response.data.order_number;
            orderSuccess.value = true;
            clearCart();

            // Scroll to top to show success message
            window.scrollTo({ top: 0, behavior: "smooth" });
        }
    } catch (error) {
        console.error("Order submission failed:", error);
        errorMessage.value =
            error.response?.data?.message ||
            "Wystąpił błąd podczas składania zamówienia. Spróbuj ponownie.";
    } finally {
        isSubmitting.value = false;
    }
};
</script>
