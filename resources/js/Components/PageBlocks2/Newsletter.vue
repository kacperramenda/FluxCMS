<!--
component_name: "Newsletter"
category: "Marketing"
-->
<script setup>
import { ref, computed } from "vue";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    tytul: String, // name: Tytuł
    opis: String, // type: textarea | name: Opis
    przyciskTekst: String, // name: Tekst przycisku
    placeholderEmail: String, // name: Placeholder pola email
    komunikatSukces: String, // name: Komunikat po zapisie
    pokazIkone: Boolean, // name: Pokaż ikonę koperty
});

const { headingClasses, bodyClasses, getColor, getSpacing, getBorderRadius } = useTheme();

const email = ref("");
const submitted = ref(false);

const sectionStyle = computed(() => ({
    paddingTop: getSpacing("section"),
    paddingBottom: getSpacing("section"),
}));

function handleSubmit() {
    if (email.value) {
        submitted.value = true;
    }
}
</script>

<template>
    <div :style="sectionStyle">
        <div
            class="max-w-2xl mx-auto text-center p-8 md:p-12"
            :style="{
                backgroundColor: getColor('background-secondary') || '#f9fafb',
                borderRadius: getBorderRadius('xl'),
            }"
        >
            <div
                v-if="pokazIkone !== false"
                class="w-16 h-16 mx-auto mb-6 rounded-full flex items-center justify-center"
                :style="{ backgroundColor: getColor('primary') + '15' }"
            >
                <svg
                    class="w-8 h-8"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                    :style="{ color: getColor('primary') }"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.5"
                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                    />
                </svg>
            </div>

            <h2
                v-if="tytul"
                class="mb-3"
                :style="{
                    fontFamily: headingClasses.fontFamily,
                    fontWeight: headingClasses.fontWeight,
                    fontSize: 'var(--font-size-h3)',
                    color: getColor('text'),
                }"
            >
                {{ tytul }}
            </h2>

            <p
                v-if="opis"
                class="mb-6"
                :style="{
                    fontFamily: bodyClasses.fontFamily,
                    fontSize: 'var(--font-size-body)',
                    color: getColor('text-secondary'),
                }"
            >
                {{ opis }}
            </p>

            <Transition name="fade" mode="out-in">
                <div
                    v-if="submitted"
                    class="py-4"
                    :style="{ color: getColor('primary') }"
                >
                    <svg class="w-10 h-10 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <p class="font-medium" :style="{ fontSize: 'var(--font-size-body-lg)' }">
                        {{ komunikatSukces || 'Dziękujemy za zapisanie się!' }}
                    </p>
                </div>

                <form v-else @submit.prevent="handleSubmit" class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
                    <input
                        v-model="email"
                        type="email"
                        required
                        :placeholder="placeholderEmail || 'Twój adres email'"
                        class="flex-1 px-4 py-3 border outline-none transition-all duration-300"
                        :style="{
                            borderColor: getColor('border') || '#e5e7eb',
                            borderRadius: getBorderRadius('md'),
                            fontFamily: bodyClasses.fontFamily,
                            fontSize: 'var(--font-size-body)',
                            color: getColor('text'),
                        }"
                    />
                    <button
                        type="submit"
                        class="px-6 py-3 font-medium text-white transition-all duration-300 hover:shadow-lg whitespace-nowrap"
                        :style="{
                            backgroundColor: getColor('primary'),
                            borderRadius: getBorderRadius('md'),
                            fontSize: 'var(--font-size-body)',
                        }"
                    >
                        {{ przyciskTekst || 'Zapisz się' }}
                    </button>
                </form>
            </Transition>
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
