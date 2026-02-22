<!--
component_name: "Zamówienie"
category: "E-commerce"
-->
<script setup>
import { ref, computed, onMounted } from "vue";
import { useCart } from "@/composables/useCart";
import { useTheme } from "@/composables/useTheme";
import axios from "axios";

const props = defineProps({
    tytul: String, // name: Tytuł
    linkSklep: String, // name: Link do sklepu
    linkPodziekowanie: String, // name: Link strony podziękowania
});

const { headingClasses, getColor, getSpacing, getBorderRadius } = useTheme();

const { cartItems, totalPrice, clearCart } = useCart();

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
    deliveryMethodId: null,
});

const isSubmitting = ref(false);
const orderSuccess = ref(false);
const orderNumber = ref("");
const errorMessage = ref("");
const deliveryMethods = ref([]);
const stripeConfig = ref({
    enabled: false,
    publishable_key: null,
    test_mode: false,
});

const sectionStyle = computed(() => ({
    paddingTop: getSpacing("section"),
    paddingBottom: getSpacing("section"),
}));

const primaryColor = computed(() => getColor("primary"));

const selectedDeliveryMethod = computed(() =>
    deliveryMethods.value.find((m) => m.id === form.value.deliveryMethodId),
);

const deliveryPrice = computed(() => selectedDeliveryMethod.value?.price || 0);

const totalWithShipping = computed(() =>
    (parseFloat(totalPrice.value) + parseFloat(deliveryPrice.value)).toFixed(2),
);

const stripHtml = (html) => {
    const div = document.createElement("div");
    div.innerHTML = html;
    return div.textContent || div.innerText || "";
};

const loadDeliveryMethods = async () => {
    try {
        const res = await axios.get("/api/delivery-methods");
        deliveryMethods.value = res.data;
        if (deliveryMethods.value.length > 0) {
            form.value.deliveryMethodId = deliveryMethods.value[0].id;
        }
    } catch (e) {
        console.error("Failed to load delivery methods:", e);
    }
};

const loadStripeConfig = async () => {
    try {
        const res = await axios.get("/api/stripe/config");
        stripeConfig.value = res.data;
        if (stripeConfig.value.enabled) form.value.paymentMethod = "stripe";
    } catch (e) {
        console.error("Failed to load Stripe config:", e);
    }
};

const submitOrder = async () => {
    if (cartItems.value.length === 0) {
        errorMessage.value = "Twój koszyk jest pusty";
        return;
    }
    const { firstName, lastName, email, phone, address, postalCode, city } =
        form.value;
    if (
        !firstName ||
        !lastName ||
        !email ||
        !phone ||
        !address ||
        !postalCode ||
        !city
    ) {
        errorMessage.value = "Wypełnij wszystkie wymagane pola";
        return;
    }
    if (!form.value.deliveryMethodId) {
        errorMessage.value = "Wybierz metodę dostawy";
        return;
    }

    isSubmitting.value = true;
    errorMessage.value = "";

    try {
        const res = await axios.post("/api/orders", {
            customer_name: `${firstName} ${lastName}`,
            customer_email: email,
            customer_phone: phone,
            shipping_address: `${address}, ${postalCode} ${city}`,
            payment_method: form.value.paymentMethod,
            delivery_method_id: form.value.deliveryMethodId,
            notes: form.value.notes,
            items: cartItems.value.map((item) => ({
                id: item.id,
                variant_id: item.variant_id || null,
                quantity: item.quantity,
            })),
            total_amount: parseFloat(totalWithShipping.value),
        });

        if (res.data.success) {
            if (
                form.value.paymentMethod === "stripe" &&
                stripeConfig.value.enabled
            ) {
                try {
                    const stripeRes = await axios.post(
                        "/api/stripe/create-checkout-session",
                        { order_id: res.data.order_id },
                    );
                    if (stripeRes.data.url) {
                        window.location.href = stripeRes.data.url;
                        return;
                    }
                } catch {
                    errorMessage.value =
                        "Nie udało się zainicjować płatności Stripe.";
                    isSubmitting.value = false;
                    return;
                }
            }
            window.location.href = `${props.linkPodziekowanie || "/dziekujemy-za-zamowienie"}?order=${res.data.order_number}`;
        }
    } catch (err) {
        errorMessage.value =
            err.response?.data?.message ||
            "Wystąpił błąd podczas składania zamówienia.";
    } finally {
        isSubmitting.value = false;
    }
};

onMounted(() => {
    loadDeliveryMethods();
    loadStripeConfig();
});
</script>

<template>
    <div :style="sectionStyle" class="max-w-4xl mx-auto">
        <h1
            class="mb-8"
            :style="{
                fontFamily: headingClasses.fontFamily,
                fontWeight: headingClasses.fontWeight,
                fontSize: 'var(--font-size-h2)',
                color: getColor('text'),
            }"
        >
            {{ tytul || "Zamówienie" }}
        </h1>

        <!-- Error -->
        <div
            v-if="errorMessage"
            class="px-6 py-4 mb-6"
            :style="{
                backgroundColor: (getColor('error') || '#dc2626') + '10',
                color: getColor('error') || '#dc2626',
                borderRadius: getBorderRadius('md'),
            }"
        >
            {{ errorMessage }}
        </div>

        <!-- Empty -->
        <div
            v-if="cartItems.length === 0"
            class="text-center py-16 border"
            :style="{
                borderRadius: getBorderRadius('lg'),
                borderColor: getColor('text-secondary') + '22',
            }"
        >
            <p
                class="text-lg mb-4"
                :style="{ color: getColor('text-secondary') }"
            >
                Twój koszyk jest pusty
            </p>
            <a
                :href="linkSklep || '/sklep'"
                class="inline-block px-6 py-3 font-medium text-white hover:opacity-90 transition-opacity"
                :style="{
                    backgroundColor: primaryColor,
                    borderRadius: getBorderRadius('md'),
                }"
            >
                Przejdź do sklepu
            </a>
        </div>

        <!-- Checkout Form -->
        <div
            v-if="cartItems.length > 0"
            class="grid grid-cols-1 md:grid-cols-3 gap-8"
        >
            <div class="md:col-span-2 flex flex-col gap-6">
                <!-- Shipping -->
                <div
                    class="p-6 border"
                    :style="{
                        borderRadius: getBorderRadius('lg'),
                        borderColor: getColor('text-secondary') + '22',
                    }"
                >
                    <h2
                        class="text-xl font-semibold mb-4"
                        :style="{
                            color: getColor('text'),
                            fontFamily: headingClasses.fontFamily,
                        }"
                    >
                        Dane do wysyłki
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label
                                class="block text-sm font-medium mb-1.5"
                                :style="{ color: getColor('text') }"
                                >Imię</label
                            >
                            <input
                                v-model="form.firstName"
                                required
                                class="w-full px-4 py-2.5 border outline-none"
                                :style="{
                                    borderColor:
                                        getColor('text-secondary') + '44',
                                    borderRadius: getBorderRadius('md'),
                                    color: getColor('text'),
                                }"
                            />
                        </div>
                        <div>
                            <label
                                class="block text-sm font-medium mb-1.5"
                                :style="{ color: getColor('text') }"
                                >Nazwisko</label
                            >
                            <input
                                v-model="form.lastName"
                                required
                                class="w-full px-4 py-2.5 border outline-none"
                                :style="{
                                    borderColor:
                                        getColor('text-secondary') + '44',
                                    borderRadius: getBorderRadius('md'),
                                    color: getColor('text'),
                                }"
                            />
                        </div>
                    </div>
                    <div class="mb-4">
                        <label
                            class="block text-sm font-medium mb-1.5"
                            :style="{ color: getColor('text') }"
                            >Email</label
                        >
                        <input
                            v-model="form.email"
                            type="email"
                            required
                            class="w-full px-4 py-2.5 border outline-none"
                            :style="{
                                borderColor: getColor('text-secondary') + '44',
                                borderRadius: getBorderRadius('md'),
                                color: getColor('text'),
                            }"
                        />
                    </div>
                    <div class="mb-4">
                        <label
                            class="block text-sm font-medium mb-1.5"
                            :style="{ color: getColor('text') }"
                            >Telefon</label
                        >
                        <input
                            v-model="form.phone"
                            type="tel"
                            required
                            class="w-full px-4 py-2.5 border outline-none"
                            :style="{
                                borderColor: getColor('text-secondary') + '44',
                                borderRadius: getBorderRadius('md'),
                                color: getColor('text'),
                            }"
                        />
                    </div>
                    <div class="mb-4">
                        <label
                            class="block text-sm font-medium mb-1.5"
                            :style="{ color: getColor('text') }"
                            >Adres</label
                        >
                        <input
                            v-model="form.address"
                            required
                            class="w-full px-4 py-2.5 border outline-none"
                            :style="{
                                borderColor: getColor('text-secondary') + '44',
                                borderRadius: getBorderRadius('md'),
                                color: getColor('text'),
                            }"
                        />
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label
                                class="block text-sm font-medium mb-1.5"
                                :style="{ color: getColor('text') }"
                                >Kod pocztowy</label
                            >
                            <input
                                v-model="form.postalCode"
                                required
                                class="w-full px-4 py-2.5 border outline-none"
                                :style="{
                                    borderColor:
                                        getColor('text-secondary') + '44',
                                    borderRadius: getBorderRadius('md'),
                                    color: getColor('text'),
                                }"
                            />
                        </div>
                        <div class="sm:col-span-2">
                            <label
                                class="block text-sm font-medium mb-1.5"
                                :style="{ color: getColor('text') }"
                                >Miasto</label
                            >
                            <input
                                v-model="form.city"
                                required
                                class="w-full px-4 py-2.5 border outline-none"
                                :style="{
                                    borderColor:
                                        getColor('text-secondary') + '44',
                                    borderRadius: getBorderRadius('md'),
                                    color: getColor('text'),
                                }"
                            />
                        </div>
                    </div>
                    <div>
                        <label
                            class="block text-sm font-medium mb-1.5"
                            :style="{ color: getColor('text') }"
                            >Uwagi (opcjonalnie)</label
                        >
                        <textarea
                            v-model="form.notes"
                            rows="3"
                            class="w-full px-4 py-2.5 border outline-none resize-none"
                            :style="{
                                borderColor: getColor('text-secondary') + '44',
                                borderRadius: getBorderRadius('md'),
                                color: getColor('text'),
                            }"
                        ></textarea>
                    </div>
                </div>

                <!-- Payment -->
                <div
                    class="p-6 border"
                    :style="{
                        borderRadius: getBorderRadius('lg'),
                        borderColor: getColor('text-secondary') + '22',
                    }"
                >
                    <h2
                        class="text-xl font-semibold mb-4"
                        :style="{
                            color: getColor('text'),
                            fontFamily: headingClasses.fontFamily,
                        }"
                    >
                        Metoda płatności
                    </h2>
                    <div class="space-y-3">
                        <label
                            v-if="stripeConfig.enabled"
                            class="flex items-start gap-3 cursor-pointer p-3 border transition-colors"
                            :style="{
                                borderRadius: getBorderRadius('md'),
                                borderColor:
                                    form.paymentMethod === 'stripe'
                                        ? getColor('primary')
                                        : getColor('text-secondary') + '33',
                            }"
                        >
                            <input
                                type="radio"
                                v-model="form.paymentMethod"
                                value="stripe"
                                class="w-5 h-5 mt-0.5"
                            />
                            <div>
                                <span
                                    class="font-semibold"
                                    :style="{ color: getColor('text') }"
                                    >Płatność kartą (Stripe)</span
                                >
                                <p
                                    class="text-sm"
                                    :style="{
                                        color: getColor('text-secondary'),
                                    }"
                                >
                                    Bezpieczna płatność online
                                </p>
                                <p
                                    v-if="stripeConfig.test_mode"
                                    class="text-xs mt-1"
                                    :style="{
                                        color: getColor('warning') || '#d97706',
                                    }"
                                >
                                    ⚠️ Tryb testowy
                                </p>
                            </div>
                        </label>
                        <label
                            class="flex items-center gap-3 cursor-pointer p-3 border transition-colors"
                            :style="{
                                borderRadius: getBorderRadius('md'),
                                borderColor:
                                    form.paymentMethod === 'transfer'
                                        ? getColor('primary')
                                        : getColor('text-secondary') + '33',
                            }"
                        >
                            <input
                                type="radio"
                                v-model="form.paymentMethod"
                                value="transfer"
                                class="w-5 h-5"
                            />
                            <span
                                class="font-medium"
                                :style="{ color: getColor('text') }"
                                >Przelew bankowy</span
                            >
                        </label>
                        <label
                            class="flex items-center gap-3 cursor-pointer p-3 border transition-colors"
                            :style="{
                                borderRadius: getBorderRadius('md'),
                                borderColor:
                                    form.paymentMethod === 'cod'
                                        ? getColor('primary')
                                        : getColor('text-secondary') + '33',
                            }"
                        >
                            <input
                                type="radio"
                                v-model="form.paymentMethod"
                                value="cod"
                                class="w-5 h-5"
                            />
                            <span
                                class="font-medium"
                                :style="{ color: getColor('text') }"
                                >Płatność przy odbiorze</span
                            >
                        </label>
                    </div>
                </div>

                <!-- Delivery -->
                <div
                    class="p-6 border"
                    :style="{
                        borderRadius: getBorderRadius('lg'),
                        borderColor: getColor('text-secondary') + '22',
                    }"
                >
                    <h2
                        class="text-xl font-semibold mb-4"
                        :style="{
                            color: getColor('text'),
                            fontFamily: headingClasses.fontFamily,
                        }"
                    >
                        Metoda dostawy
                    </h2>
                    <div v-if="deliveryMethods.length > 0" class="space-y-3">
                        <label
                            v-for="method in deliveryMethods"
                            :key="method.id"
                            class="flex items-start gap-3 cursor-pointer p-3 border transition-colors"
                            :style="{
                                borderRadius: getBorderRadius('md'),
                                borderColor:
                                    form.deliveryMethodId === method.id
                                        ? getColor('primary')
                                        : getColor('text-secondary') + '33',
                            }"
                        >
                            <input
                                type="radio"
                                v-model="form.deliveryMethodId"
                                :value="method.id"
                                class="w-5 h-5 mt-0.5"
                            />
                            <div class="flex-1">
                                <p
                                    class="font-semibold"
                                    :style="{ color: getColor('text') }"
                                >
                                    {{ method.name }}
                                </p>
                                <p
                                    v-if="method.description"
                                    class="text-sm"
                                    :style="{
                                        color: getColor('text-secondary'),
                                    }"
                                >
                                    {{ stripHtml(method.description) }}
                                </p>
                                <p
                                    v-if="method.estimated_days"
                                    class="text-xs mt-0.5"
                                    :style="{
                                        color: getColor('text-secondary'),
                                    }"
                                >
                                    Przesyłka w {{ method.estimated_days }} dniu
                                </p>
                            </div>
                            <span
                                class="font-semibold flex-shrink-0"
                                :style="{ color: getColor('primary') }"
                                >{{ method.price }} PLN</span
                            >
                        </label>
                    </div>
                    <p v-else :style="{ color: getColor('text-secondary') }">
                        Ładowanie metod dostawy...
                    </p>
                </div>
            </div>

            <!-- Order Summary Sidebar -->
            <div>
                <div
                    class="sticky top-4 p-6 border"
                    :style="{
                        borderRadius: getBorderRadius('lg'),
                        borderColor: getColor('text-secondary') + '22',
                    }"
                >
                    <h2
                        class="text-xl font-semibold mb-4"
                        :style="{
                            color: getColor('text'),
                            fontFamily: headingClasses.fontFamily,
                        }"
                    >
                        Podsumowanie
                    </h2>
                    <div
                        class="space-y-2 mb-4 pb-4 border-b"
                        :style="{
                            borderColor: getColor('text-secondary') + '22',
                        }"
                    >
                        <div
                            v-for="item in cartItems"
                            :key="item.id"
                            class="flex justify-between text-sm"
                            :style="{ color: getColor('text') }"
                        >
                            <span class="truncate mr-2"
                                >{{ item.title }} × {{ item.quantity }}</span
                            >
                            <span class="flex-shrink-0"
                                >{{
                                    (item.price * item.quantity).toFixed(2)
                                }}
                                PLN</span
                            >
                        </div>
                    </div>
                    <div
                        class="flex justify-between items-center mb-2 text-sm"
                        :style="{ color: getColor('text') }"
                    >
                        <span>Wysyłka:</span>
                        <span>{{ deliveryPrice }} PLN</span>
                    </div>
                    <div
                        class="flex justify-between items-center mb-6 pt-4 border-t"
                        :style="{
                            borderColor: getColor('text-secondary') + '22',
                        }"
                    >
                        <span
                            class="text-lg font-semibold"
                            :style="{ color: getColor('text') }"
                            >Suma:</span
                        >
                        <span
                            class="text-2xl font-bold"
                            :style="{ color: getColor('primary') }"
                            >{{ totalWithShipping }} PLN</span
                        >
                    </div>
                    <button
                        @click="submitOrder"
                        :disabled="isSubmitting || cartItems.length === 0"
                        class="w-full px-6 py-3 font-semibold text-white transition-all hover:opacity-90 disabled:opacity-40 disabled:cursor-not-allowed"
                        :style="{
                            backgroundColor: primaryColor,
                            borderRadius: getBorderRadius('md'),
                        }"
                    >
                        <span v-if="isSubmitting">Przetwarzanie...</span>
                        <span v-else>Złóż zamówienie</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
