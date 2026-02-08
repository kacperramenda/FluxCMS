<template>
    <section class="py-16 px-4">
        <div class="container mx-auto max-w-4xl">
            <!-- Loading State -->
            <div v-if="loading" class="text-center py-12">
                <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-green-600 mb-4"></div>
                <p class="text-gray-600">Ładowanie szczegółów zamówienia...</p>
            </div>

            <!-- Error State -->
            <div v-else-if="error" class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-lg">
                <h2 class="text-2xl font-bold mb-2">❌ Błąd</h2>
                <p>{{ error }}</p>
                <a href="/sklep" class="inline-block mt-4 bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700">
                    Wróć do sklepu
                </a>
            </div>

            <!-- Success State - Payment Successful -->
            <div v-else-if="order">
                <!-- Success Message -->
                <div v-if="order.payment_status === 'paid'" class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-lg mb-6">
                    <h1 class="text-3xl font-bold mb-2">✓ Dziękujemy za zamówienie!</h1>
                    <p class="text-lg mb-2">
                        Twoje zamówienie zostało złożone pomyślnie.
                    </p>
                    <p class="text-sm">
                        Numer zamówienia: <strong class="font-mono">{{ order.order_number }}</strong>
                    </p>
                    <p class="text-sm mt-1">
                        Status płatności: <span class="font-semibold">Opłacone</span>
                    </p>
                </div>

                <!-- Cancelled Payment -->
                <div v-else-if="paymentCancelled && order.payment_status === 'unpaid'" class="bg-orange-100 border border-orange-400 text-orange-800 px-6 py-4 rounded-lg mb-6">
                    <h1 class="text-3xl font-bold mb-2">❌ Płatność została anulowana</h1>
                    <p class="text-lg mb-2">
                        Twoje zamówienie zostało utworzone, ale płatność nie została zrealizowana.
                    </p>
                    <p class="text-sm">
                        Numer zamówienia: <strong class="font-mono">{{ order.order_number }}</strong>
                    </p>
                    <p class="text-sm mt-1">
                        Status płatności: <span class="font-semibold">Oczekuje na płatność</span>
                    </p>
                    
                    <!-- Retry Payment Button for Stripe -->
                    <div v-if="order.payment_method === 'stripe' && stripeConfig.enabled" class="mt-4">
                        <button
                            @click="retryPayment"
                            :disabled="isRetrying"
                            class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 font-semibold disabled:bg-gray-400"
                        >
                            <span v-if="isRetrying">Przekierowywanie...</span>
                            <span v-else">💳 Spróbuj ponownie</span>
                        </button>
                    </div>
                </div>

                <!-- Pending Payment -->
                <div v-else-if="order.payment_status === 'unpaid'" class="bg-yellow-100 border border-yellow-400 text-yellow-800 px-6 py-4 rounded-lg mb-6">
                    <h1 class="text-3xl font-bold mb-2">⏳ Zamówienie oczekuje na płatność</h1>
                    <p class="text-lg mb-2">
                        Twoje zamówienie zostało złożone.
                    </p>
                    <p class="text-sm">
                        Numer zamówienia: <strong class="font-mono">{{ order.order_number }}</strong>
                    </p>
                    <p class="text-sm mt-1">
                        Status płatności: <span class="font-semibold">Oczekuje na płatność</span>
                    </p>
                    
                    <!-- Retry Payment Button for Stripe -->
                    <div v-if="order.payment_method === 'stripe' && stripeConfig.enabled" class="mt-4">
                        <button
                            @click="retryPayment"
                            :disabled="isRetrying"
                            class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 font-semibold disabled:bg-gray-400"
                        >
                            <span v-if="isRetrying">Przekierowywanie...</span>
                            <span v-else>💳 Opłać teraz przez Stripe</span>
                        </button>
                    </div>

                    <!-- Bank Transfer Info -->
                    <div v-else-if="order.payment_method === 'transfer'" class="mt-4 bg-white p-4 rounded border border-yellow-300">
                        <h3 class="font-semibold mb-2">Dane do przelewu:</h3>
                        <p class="text-sm">Numer konta: <strong>12 3456 7890 1234 5678 9012 3456</strong></p>
                        <p class="text-sm">Tytuł: <strong>{{ order.order_number }}</strong></p>
                        <p class="text-sm">Kwota: <strong>{{ order.total_amount }} PLN</strong></p>
                    </div>
                </div>

                <!-- Order Details -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h2 class="text-2xl font-semibold mb-4">Szczegóły zamówienia</h2>
                    
                    <div class="grid md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <h3 class="font-semibold text-gray-700 mb-2">Dane klienta</h3>
                            <p class="text-sm"><strong>Imię i nazwisko:</strong> {{ order.customer_name }}</p>
                            <p class="text-sm"><strong>Email:</strong> {{ order.customer_email }}</p>
                            <p class="text-sm"><strong>Telefon:</strong> {{ order.customer_phone }}</p>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-700 mb-2">Adres dostawy</h3>
                            <p class="text-sm whitespace-pre-line">{{ order.shipping_address }}</p>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-700 mb-2">Metoda płatności</h3>
                        <p class="text-sm">
                            <span v-if="order.payment_method === 'stripe'">💳 Płatność online (Stripe)</span>
                            <span v-else-if="order.payment_method === 'transfer'">🏦 Przelew bankowy</span>
                            <span v-else-if="order.payment_method === 'cod'">💰 Płatność przy odbiorze</span>
                        </p>
                    </div>

                    <div v-if="order.delivery_method" class="mb-6">
                        <h3 class="font-semibold text-gray-700 mb-2">Metoda dostawy</h3>
                        <p class="text-sm">{{ order.delivery_method.name }} - {{ order.delivery_method.price }} PLN</p>
                    </div>

                    <!-- Order Items -->
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-700 mb-3">Zamówione produkty</h3>
                        <div class="space-y-3">
                            <div
                                v-for="item in order.items"
                                :key="item.id"
                                class="flex justify-between items-start p-3 bg-gray-50 rounded"
                            >
                                <div class="flex-1">
                                    <p class="font-medium">{{ item.product_name }}</p>
                                    <p v-if="item.variant_name" class="text-sm text-gray-600">
                                        Wariant: {{ item.variant_name }}
                                        <span v-if="item.variant_sku" class="text-xs">({{ item.variant_sku }})</span>
                                    </p>
                                    <p class="text-sm text-gray-600">
                                        {{ item.quantity }} × {{ item.price }} PLN
                                    </p>
                                </div>
                                <div class="font-semibold">
                                    {{ item.total }} PLN
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Total -->
                    <div class="border-t pt-4">
                        <div class="flex justify-between text-lg mb-2">
                            <span>Suma produktów:</span>
                            <span>{{ itemsTotal }} PLN</span>
                        </div>
                        <div v-if="order.delivery_method" class="flex justify-between text-lg mb-2">
                            <span>Dostawa:</span>
                            <span>{{ order.delivery_method.price }} PLN</span>
                        </div>
                        <div class="flex justify-between text-2xl font-bold text-green-600 pt-2 border-t">
                            <span>Razem:</span>
                            <span>{{ order.total_amount }} PLN</span>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div v-if="order.notes" class="mt-6 pt-6 border-t">
                        <h3 class="font-semibold text-gray-700 mb-2">Uwagi do zamówienia</h3>
                        <p class="text-sm text-gray-600">{{ order.notes }}</p>
                    </div>
                </div>

                <!-- Actions -->
                <div class="text-center">
                    <a
                        href="/sklep"
                        class="inline-block bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 font-semibold"
                    >
                        Kontynuuj zakupy
                    </a>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import axios from "axios";
import { useCart } from "@/composables/useCart";

const props = defineProps({
    data: {
        type: Object,
        default: () => ({}),
    },
});

const order = ref(null);
const loading = ref(true);
const error = ref(null);
const isRetrying = ref(false);
const paymentCancelled = ref(false);
const stripeConfig = ref({
    enabled: false,
});

const { clearCart } = useCart();

const itemsTotal = computed(() => {
    if (!order.value?.items) return '0.00';
    return order.value.items.reduce((sum, item) => sum + parseFloat(item.total), 0).toFixed(2);
});

const loadOrder = async () => {
    const urlParams = new URLSearchParams(window.location.search);
    const orderNumber = urlParams.get('order');
    const sessionId = urlParams.get('session_id');
    paymentCancelled.value = urlParams.get('cancelled') === '1';

    if (!orderNumber && !sessionId) {
        error.value = 'Brak numeru zamówienia. Sprawdź link lub wróć do sklepu.';
        loading.value = false;
        return;
    }

    try {
        let url = '/api/orders/details';
        if (orderNumber) {
            url += `?order_number=${orderNumber}`;
        } else if (sessionId) {
            url += `?session_id=${sessionId}`;
        }

        const response = await axios.get(url);
        order.value = response.data;
        
        console.log('Order loaded:', order.value);
        console.log('Payment status:', order.value.payment_status);
        
        // Clear cart if order is successful
        if (order.value.payment_status === 'paid' || order.value.payment_status === 'unpaid') {
            clearCart();
        }
    } catch (err) {
        console.error('Failed to load order:', err);
        error.value = 'Nie udało się załadować szczegółów zamówienia. Spróbuj ponownie później.';
    } finally {
        loading.value = false;
    }
};

const loadStripeConfig = async () => {
    try {
        const response = await axios.get('/api/stripe/config');
        stripeConfig.value = response.data;
    } catch (err) {
        console.error('Failed to load Stripe config:', err);
    }
};

const retryPayment = async () => {
    if (!order.value || isRetrying.value) return;

    isRetrying.value = true;

    try {
        const response = await axios.post('/api/stripe/create-checkout-session', {
            order_id: order.value.id,
        });

        if (response.data.url) {
            window.location.href = response.data.url;
        }
    } catch (err) {
        console.error('Retry payment failed:', err);
        error.value = 'Nie udało się zainicjować płatności. Spróbuj ponownie.';
        isRetrying.value = false;
    }
};

onMounted(() => {
    loadOrder();
    loadStripeConfig();
});
</script>
