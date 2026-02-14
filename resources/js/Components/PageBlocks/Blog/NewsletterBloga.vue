<!--
component_name: "Newsletter bloga"
category: "Blog"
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
    tloKolorowe: Boolean, // name: Kolorowe tło
});

const { headingClasses, bodyClasses, getColor, getSpacing, getBorderRadius } = useTheme();

const email = ref("");
const submitted = ref(false);

const sectionStyle = computed(() => ({
    paddingTop: getSpacing("section"),
    paddingBottom: getSpacing("section"),
}));

const hasBg = computed(() => props.tloKolorowe !== false);
const primaryColor = computed(() => getColor("primary"));

function handleSubmit() {
    if (email.value) submitted.value = true;
}
</script>

<template>
    <div :style="sectionStyle">
        <div
            class="max-w-2xl mx-auto text-center p-8 md:p-12"
            :style="{
                backgroundColor: hasBg ? getColor('primary') + '08' : 'transparent',
                borderRadius: getBorderRadius('xl'),
                border: hasBg ? 'none' : `1px solid ${getColor('text-secondary')}22`,
            }"
        >
            <div
                class="w-14 h-14 mx-auto mb-5 rounded-full flex items-center justify-center"
                :style="{ backgroundColor: getColor('primary') + '15' }"
            >
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" :style="{ color: primaryColor }">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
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
                {{ tytul || 'Subskrybuj nasz blog' }}
            </h2>

            <p
                v-if="opis"
                class="mb-6"
                :style="{
                    fontFamily: bodyClasses.fontFamily,
                    fontSize: 'var(--font-size-base)',
                    color: getColor('text-secondary'),
                }"
            >
                {{ opis }}
            </p>

            <Transition name="fade" mode="out-in">
                <div
                    v-if="submitted"
                    class="py-4"
                    :style="{ color: getColor('success') || '#16a34a' }"
                >
                    <svg class="w-10 h-10 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <p class="font-medium">
                        {{ komunikatSukces || 'Dziękujemy za zapisanie się!' }}
                    </p>
                </div>

                <form v-else @submit.prevent="handleSubmit" class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
                    <input
                        v-model="email"
                        type="email"
                        required
                        :placeholder="placeholderEmail || 'Twój adres email'"
                        class="flex-1 px-4 py-3 border outline-none transition-all"
                        :style="{
                            borderColor: getColor('text-secondary') + '44',
                            borderRadius: getBorderRadius('md'),
                            fontFamily: bodyClasses.fontFamily,
                            fontSize: 'var(--font-size-base)',
                            color: getColor('text'),
                        }"
                    />
                    <button
                        type="submit"
                        class="px-6 py-3 font-medium text-white transition-all hover:opacity-90 whitespace-nowrap"
                        :style="{
                            backgroundColor: primaryColor,
                            borderRadius: getBorderRadius('md'),
                            fontSize: 'var(--font-size-base)',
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
.fade-enter-active, .fade-leave-active { transition: opacity 0.3s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>
