<!--
component_name: "Footer"
category: "Nawigacja"
-->
<script setup>
import { computed } from "vue";
import { Link, usePage } from "@inertiajs/vue3";

const props = defineProps({
    logo: String, // type: image | name: Logo
    company_name: String, // type: text | name: Nazwa firmy
    copyright: String, // type: text | name: Copyright
    about: String, // type: textarea | name: Informacje o firmie
    menu_handle_1: String, // type: text | name: Menu 1 - uchwyt
    menu_handle_2: String, // type: text | name: Menu 2 - uchwyt
    menu_handle_3: String, // type: text | name: Menu 3 - uchwyt
});

const page = usePage();

const logoUrl = computed(() => {
    if (!props.logo) return "";
    if (props.logo.startsWith("https")) return props.logo;
    return `/storage/${props.logo}`;
});

const menu1Items = computed(() => {
    return page.props.menus?.[props.menu_handle_1] || [];
});

const menu2Items = computed(() => {
    return page.props.menus?.[props.menu_handle_2] || [];
});

const menu3Items = computed(() => {
    return page.props.menus?.[props.menu_handle_3] || [];
});

const currentYear = new Date().getFullYear();
</script>

<template>
    <footer class="py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <!-- Kolumna z logo i informacjami o firmie -->
                <div class="md:col-span-1">
                    <img
                        v-if="props.logo"
                        :src="logoUrl"
                        :alt="props.company_name || 'Logo'"
                        class="h-12 mb-4 brightness-0 invert"
                    />
                    <h3
                        v-else-if="props.company_name"
                        class="text-xl font-bold mb-4"
                    >
                        {{ props.company_name }}
                    </h3>
                    <p v-if="props.about" class="text-sm">
                        {{ props.about }}
                    </p>
                </div>

                <!-- Kolumna menu 1 -->
                <div v-if="menu1Items.length > 0">
                    <h4 class="font-semibold mb-4">Menu</h4>
                    <ul class="space-y-2">
                        <li v-for="(item, index) in menu1Items" :key="index">
                            <Link
                                :href="item.url"
                                class="text-sm transition-colors"
                            >
                                {{ item.label }}
                            </Link>
                        </li>
                    </ul>
                </div>

                <!-- Kolumna menu 2 -->
                <div v-if="menu2Items.length > 0">
                    <h4 class="font-semibold mb-4">Menu</h4>
                    <ul class="space-y-2">
                        <li v-for="(item, index) in menu2Items" :key="index">
                            <Link
                                :href="item.url"
                                class="text-sm transition-colors"
                            >
                                {{ item.label }}
                            </Link>
                        </li>
                    </ul>
                </div>

                <!-- Kolumna menu 3 -->
                <div v-if="menu3Items.length > 0">
                    <h4 class="font-semibold mb-4">Menu</h4>
                    <ul class="space-y-2">
                        <li v-for="(item, index) in menu3Items" :key="index">
                            <Link
                                :href="item.url"
                                class="text-sm hover: transition-colors"
                            >
                                {{ item.label }}
                            </Link>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Copyright -->
            <div class="pt-8 text-center text-sm">
                <p>
                    {{
                        props.copyright ||
                        `© ${currentYear} ${props.company_name || ""}. Wszelkie prawa zastrzeżone.`
                    }}
                </p>
            </div>
        </div>
    </footer>
</template>
