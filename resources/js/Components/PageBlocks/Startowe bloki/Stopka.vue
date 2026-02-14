<!--
component_name: "Stopka"
category: "Nawigacja"
-->
<script setup>
import { computed } from "vue";
import { Link, usePage } from "@inertiajs/vue3";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    logo: String, // type: image | name: Logo
    nazwaFirmy: String, // name: Nazwa firmy
    opis: String, // name: Opis firmy
    copyright: String, // name: Tekst copyright
    uchwytMenu1: String, // name: Menu główne - uchwyt
    nazwaMenu1: String, // name: Menu główne - nagłówek
    uchwytMenu2: String, // name: Menu dodatkowe - uchwyt
    nazwaMenu2: String, // name: Menu dodatkowe - nagłówek
    email: String, // name: Adres e-mail
    telefon: String, // name: Numer telefonu
    adres: String, // name: Adres firmy
});

const page = usePage();
const { getColor } = useTheme();

const logoUrl = computed(() => {
    if (!props.logo) return "";
    return props.logo;
});

const menu1Items = computed(() => {
    return page.props.menus?.[props.uchwytMenu1] || [];
});

const menu2Items = computed(() => {
    return page.props.menus?.[props.uchwytMenu2] || [];
});

const primaryColor = computed(() => getColor("primary"));
const currentYear = new Date().getFullYear();
</script>

<template>
    <footer>
        <!-- Główna sekcja -->
        <div
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 py-12"
        >
            <!-- Kolumna 1: Logo i opis -->
            <div class="lg:col-span-1">
                <Link href="/" class="inline-block mb-4">
                    <img
                        v-if="logo"
                        :src="logoUrl"
                        :alt="nazwaFirmy || 'Logo'"
                        class="h-10 object-contain"
                    />
                    <span v-else-if="nazwaFirmy" class="text-xl font-bold">{{
                        nazwaFirmy
                    }}</span>
                </Link>
                <p v-if="opis" class="text-sm leading-relaxed opacity-70 mb-6">
                    {{ opis }}
                </p>
            </div>

            <!-- Kolumna 2: Menu główne -->
            <div v-if="menu1Items.length > 0">
                <h4
                    class="font-semibold text-sm uppercase tracking-wider mb-4"
                    :style="{ color: primaryColor }"
                >
                    {{ nazwaMenu1 || "Menu" }}
                </h4>
                <ul class="space-y-3">
                    <li v-for="(item, index) in menu1Items" :key="index">
                        <Link
                            :href="item.url"
                            class="text-sm opacity-70 hover:opacity-100 transition-opacity"
                        >
                            {{ item.label }}
                        </Link>
                    </li>
                </ul>
            </div>

            <!-- Kolumna 3: Menu dodatkowe -->
            <div v-if="menu2Items.length > 0">
                <h4
                    class="font-semibold text-sm uppercase tracking-wider mb-4"
                    :style="{ color: primaryColor }"
                >
                    {{ nazwaMenu2 || "Informacje" }}
                </h4>
                <ul class="space-y-3">
                    <li v-for="(item, index) in menu2Items" :key="index">
                        <Link
                            :href="item.url"
                            class="text-sm opacity-70 hover:opacity-100 transition-opacity"
                        >
                            {{ item.label }}
                        </Link>
                    </li>
                </ul>
            </div>

            <!-- Kolumna 4: Kontakt -->
            <div v-if="email || telefon || adres">
                <h4
                    class="font-semibold text-sm uppercase tracking-wider mb-4"
                    :style="{ color: primaryColor }"
                >
                    Kontakt
                </h4>
                <ul class="space-y-3">
                    <li v-if="email" class="flex items-center gap-3 text-sm">
                        <svg
                            class="w-4 h-4 flex-shrink-0 opacity-50"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                            />
                        </svg>
                        <a
                            :href="'mailto:' + email"
                            class="opacity-70 hover:opacity-100 transition-opacity"
                            >{{ email }}</a
                        >
                    </li>
                    <li v-if="telefon" class="flex items-center gap-3 text-sm">
                        <svg
                            class="w-4 h-4 flex-shrink-0 opacity-50"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"
                            />
                        </svg>
                        <a
                            :href="'tel:' + telefon"
                            class="opacity-70 hover:opacity-100 transition-opacity"
                            >{{ telefon }}</a
                        >
                    </li>
                    <li v-if="adres" class="flex items-start gap-3 text-sm">
                        <svg
                            class="w-4 h-4 flex-shrink-0 opacity-50 mt-0.5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                            />
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                            />
                        </svg>
                        <span class="opacity-70">{{ adres }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Separator -->
        <div
            class="border-t"
            :style="{ borderColor: primaryColor + '20' }"
        ></div>

        <!-- Copyright -->
        <div
            class="flex items-center justify-between py-6 text-sm opacity-60 max-md:flex-col max-md:gap-4 max-md:text-center"
        >
            <p>
                {{
                    copyright ||
                    `© ${currentYear} ${nazwaFirmy || ""}. Wszelkie prawa zastrzeżone.`
                }}
            </p>
            <p v-if="nazwaFirmy" class="text-xs">
                {{ nazwaFirmy }}
            </p>
        </div>
    </footer>
</template>
