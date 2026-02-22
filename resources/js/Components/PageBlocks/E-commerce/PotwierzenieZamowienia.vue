<!--
component_name: "Potwierdzenie zamówienia"
category: "E-commerce"
-->
<script setup>
import { ref, computed, onMounted } from "vue";
import axios from "axios";
import { useCart } from "@/composables/useCart";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    linkSklep: String, // name: Link do sklepu
    przyciskKontynuuj: String, // name: Tekst przycisku kontynuuj
});

const { headingClasses, getColor, getSpacing, getBorderRadius } = useTheme();

const order = ref(null);
const loading = ref(true);
const error = ref(null);
const paymentCancelled = ref(false);
const isRetrying = ref(false);
const stripeConfig = ref({ enabled: false });

const { clearCart } = useCart();

const sectionStyle = computed(() => ({
    paddingTop: getSpacing("section"),
    paddingBottom: getSpacing("section"),
}));

const primaryColor = computed(() => getColor("primary"));

const itemsTotal = computed(() => {
    if (!order.value?.items) return "0.00";
    return order.value.items
        .reduce((sum, item) => sum + parseFloat(item.total || 0), 0)
        .toFixed(2);
});

const retryPayment = async () => {
    if (!order.value) return;
    isRetrying.value = true;
    try {
        const res = await axios.post("/api/stripe/create-checkout-session", {
            order_id: order.value.id,
        });
        if (res.data.url) window.location.href = res.data.url;
    } catch {
        error.value = "Nie udało się ponowić płatności.";
    } finally {
        isRetrying.value = false;
    }
};

onMounted(async () => {
    const params = new URLSearchParams(window.location.search);
    const orderNumber = params.get("order");
    paymentCancelled.value = params.get("cancelled") === "1";

    if (!orderNumber) {
        error.value = "Brak numeru zamówienia.";
        loading.value = false;
        return;
    }

    try {
        const [orderRes, stripeRes] = await Promise.all([
            axios.get(`/api/orders/${orderNumber}`),
            axios
                .get("/api/stripe/config")
                .catch(() => ({ data: { enabled: false } })),
        ]);
        order.value = orderRes.data;
        stripeConfig.value = stripeRes.data;
        if (order.value.payment_status === "paid") clearCart();
    } catch (err) {
        error.value =
            err.response?.data?.message || "Nie udało się pobrać zamówienia.";
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <div :style="sectionStyle" class="max-w-4xl mx-auto">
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
                Ładowanie szczegółów zamówienia...
            </p>
        </div>

        <!-- Error -->
        <div
            v-else-if="error"
            class="text-center py-12 px-6"
            :style="{
                backgroundColor: (getColor('error') || '#dc2626') + '10',
                borderRadius: getBorderRadius('lg'),
            }"
        >
            <p
                class="text-lg font-semibold mb-4"
                :style="{ color: getColor('error') || '#dc2626' }"
            >
                {{ error }}
            </p>
            <a
                :href="linkSklep || '/sklep'"
                class="inline-block px-6 py-3 font-medium text-white hover:opacity-90 transition-opacity"
                :style="{
                    backgroundColor: primaryColor,
                    borderRadius: getBorderRadius('md'),
                }"
            >
                Wróć do sklepu
            </a>
        </div>

        <!-- Order -->
        <div v-else-if="order">
            <!-- Paid -->
            <div
                v-if="order.payment_status === 'paid'"
                class="px-6 py-5 mb-6"
                :style="{
                    backgroundColor: (getColor('success') || '#16a34a') + '10',
                    borderRadius: getBorderRadius('lg'),
                }"
            >
                <h1
                    class="text-2xl font-bold mb-2"
                    :style="{
                        color: getColor('success') || '#16a34a',
                        fontFamily: headingClasses.fontFamily,
                    }"
                >
                    ✓ Dziękujemy za zamówienie!
                </h1>
                <p :style="{ color: getColor('success') || '#16a34a' }">
                    Nr zamówienia:
                    <strong class="font-mono">{{ order.order_number }}</strong>
                </p>
            </div>

            <!-- Cancelled -->
            <div
                v-else-if="
                    paymentCancelled && order.payment_status === 'unpaid'
                "
                class="px-6 py-5 mb-6"
                :style="{
                    backgroundColor: (getColor('warning') || '#d97706') + '10',
                    borderRadius: getBorderRadius('lg'),
                }"
            >
                <h1
                    class="text-2xl font-bold mb-2"
                    :style="{
                        color: getColor('warning') || '#d97706',
                        fontFamily: headingClasses.fontFamily,
                    }"
                >
                    Płatność anulowana
                </h1>
                <p
                    class="mb-3"
                    :style="{ color: getColor('warning') || '#d97706' }"
                >
                    Nr zamówienia:
                    <strong class="font-mono">{{ order.order_number }}</strong>
                </p>
                <button
                    v-if="
                        order.payment_method === 'stripe' &&
                        stripeConfig.enabled
                    "
                    @click="retryPayment"
                    :disabled="isRetrying"
                    class="px-6 py-2.5 font-medium text-white hover:opacity-90 transition-opacity disabled:opacity-40"
                    :style="{
                        backgroundColor: primaryColor,
                        borderRadius: getBorderRadius('md'),
                    }"
                >
                    {{
                        isRetrying
                            ? "Przekierowywanie..."
                            : "💳 Spróbuj ponownie"
                    }}
                </button>
            </div>

            <!-- Pending -->
            <div
                v-else-if="order.payment_status === 'unpaid'"
                class="px-6 py-5 mb-6"
                :style="{
                    backgroundColor: (getColor('warning') || '#d97706') + '10',
                    borderRadius: getBorderRadius('lg'),
                }"
            >
                <h1
                    class="text-2xl font-bold mb-2"
                    :style="{
                        color: getColor('warning') || '#d97706',
                        fontFamily: headingClasses.fontFamily,
                    }"
                >
                    ⏳ Oczekuje na płatność
                </h1>
                <p
                    class="mb-3"
                    :style="{ color: getColor('warning') || '#d97706' }"
                >
                    Nr zamówienia:
                    <strong class="font-mono">{{ order.order_number }}</strong>
                </p>
                <button
                    v-if="
                        order.payment_method === 'stripe' &&
                        stripeConfig.enabled
                    "
                    @click="retryPayment"
                    :disabled="isRetrying"
                    class="px-6 py-2.5 font-medium text-white hover:opacity-90 transition-opacity disabled:opacity-40"
                    :style="{
                        backgroundColor: primaryColor,
                        borderRadius: getBorderRadius('md'),
                    }"
                >
                    {{ isRetrying ? "Przekierowywanie..." : "💳 Opłać teraz" }}
                </button>
                <div
                    v-else-if="order.payment_method === 'transfer'"
                    class="mt-4 p-4 border"
                    :style="{
                        borderRadius: getBorderRadius('md'),
                        borderColor: getColor('text-secondary') + '33',
                    }"
                >
                    <h3
                        class="font-semibold mb-2"
                        :style="{ color: getColor('text') }"
                    >
                        Dane do przelewu:
                    </h3>
                    <p class="text-sm" :style="{ color: getColor('text') }">
                        Tytuł: <strong>{{ order.order_number }}</strong>
                    </p>
                    <p class="text-sm" :style="{ color: getColor('text') }">
                        Kwota: <strong>{{ order.total_amount }} PLN</strong>
                    </p>
                </div>
            </div>

            <!-- Order Details -->
            <div
                class="p-6 border mb-6"
                :style="{
                    borderRadius: getBorderRadius('lg'),
                    borderColor: getColor('text-secondary') + '22',
                }"
            >
                <h2
                    class="text-xl font-semibold mb-6"
                    :style="{
                        color: getColor('text'),
                        fontFamily: headingClasses.fontFamily,
                    }"
                >
                    Szczegóły zamówienia
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <h3
                            class="font-semibold text-sm mb-2"
                            :style="{ color: getColor('text-secondary') }"
                        >
                            Dane klienta
                        </h3>
                        <p class="text-sm" :style="{ color: getColor('text') }">
                            <strong>Imię i nazwisko:</strong>
                            {{ order.customer_name }}
                        </p>
                        <p class="text-sm" :style="{ color: getColor('text') }">
                            <strong>Email:</strong> {{ order.customer_email }}
                        </p>
                        <p class="text-sm" :style="{ color: getColor('text') }">
                            <strong>Telefon:</strong> {{ order.customer_phone }}
                        </p>
                    </div>
                    <div>
                        <h3
                            class="font-semibold text-sm mb-2"
                            :style="{ color: getColor('text-secondary') }"
                        >
                            Adres dostawy
                        </h3>
                        <p
                            class="text-sm whitespace-pre-line"
                            :style="{ color: getColor('text') }"
                        >
                            {{ order.shipping_address }}
                        </p>
                    </div>
                </div>

                <!-- Items -->
                <h3
                    class="font-semibold text-sm mb-3"
                    :style="{ color: getColor('text-secondary') }"
                >
                    Produkty
                </h3>
                <div class="space-y-3 mb-6">
                    <div
                        v-for="item in order.items"
                        :key="item.id"
                        class="flex justify-between items-start p-3"
                        :style="{
                            backgroundColor:
                                getColor('background-secondary') || '#f9fafb',
                            borderRadius: getBorderRadius('md'),
                        }"
                    >
                        <div class="flex-1">
                            <p
                                class="font-medium"
                                :style="{ color: getColor('text') }"
                            >
                                {{ item.product_name }}
                            </p>
                            <p
                                v-if="item.variant_name"
                                class="text-sm"
                                :style="{ color: getColor('text-secondary') }"
                            >
                                Wariant: {{ item.variant_name }}
                            </p>
                            <p
                                class="text-sm"
                                :style="{ color: getColor('text-secondary') }"
                            >
                                {{ item.quantity }} × {{ item.price }} PLN
                            </p>
                        </div>
                        <span
                            class="font-semibold"
                            :style="{ color: getColor('text') }"
                            >{{ item.total }} PLN</span
                        >
                    </div>
                </div>

                <!-- Totals -->
                <div
                    class="border-t pt-4"
                    :style="{ borderColor: getColor('text-secondary') + '22' }"
                >
                    <div
                        class="flex justify-between text-sm mb-2"
                        :style="{ color: getColor('text') }"
                    >
                        <span>Suma produktów:</span
                        ><span>{{ itemsTotal }} PLN</span>
                    </div>
                    <div
                        v-if="order.delivery_method"
                        class="flex justify-between text-sm mb-2"
                        :style="{ color: getColor('text') }"
                    >
                        <span>Dostawa ({{ order.delivery_method.name }}):</span
                        ><span>{{ order.delivery_method.price }} PLN</span>
                    </div>
                    <div
                        class="flex justify-between text-xl font-bold pt-3 border-t"
                        :style="{
                            borderColor: getColor('text-secondary') + '22',
                        }"
                    >
                        <span :style="{ color: getColor('text') }">Razem:</span>
                        <span :style="{ color: getColor('primary') }"
                            >{{ order.total_amount }} PLN</span
                        >
                    </div>
                </div>

                <div
                    v-if="order.notes"
                    class="mt-6 pt-6 border-t"
                    :style="{ borderColor: getColor('text-secondary') + '22' }"
                >
                    <h3
                        class="font-semibold text-sm mb-2"
                        :style="{ color: getColor('text-secondary') }"
                    >
                        Uwagi
                    </h3>
                    <p class="text-sm" :style="{ color: getColor('text') }">
                        {{ order.notes }}
                    </p>
                </div>
            </div>

            <!-- Back -->
            <div class="text-center">
                <a
                    :href="linkSklep || '/sklep'"
                    class="inline-block px-8 py-3 font-semibold text-white hover:opacity-90 transition-opacity"
                    :style="{
                        backgroundColor: primaryColor,
                        borderRadius: getBorderRadius('md'),
                    }"
                >
                    {{ przyciskKontynuuj || "Kontynuuj zakupy" }}
                </a>
            </div>
        </div>
    </div>
</template>
