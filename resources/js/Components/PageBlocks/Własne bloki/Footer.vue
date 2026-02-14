<!--
component_name: "Footer"
category: "Nawigacja"
-->
<script setup>
import { computed } from "vue";
import { Link, usePage } from "@inertiajs/vue3";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    logo: String, // type: image | name: Logo
    company_name: String, // type: text | name: Nazwa firmy
    copyright: String, // type: text | name: Copyright
    menu_handle_1: String, // type: text | name: Menu 1 - uchwyt
    menu_handle_2: String, // type: text | name: Menu 2 - uchwyt
    ctaText: String, // name: Tekst przycisku CTA
    ctaLink: String, // name: Link przycisku CTA
});

const page = usePage();

const { buttonClasses, getColor } = useTheme();

const logoUrl = computed(() => {
    if (!props.logo) return "";
    // Backend should always provide full URLs
    return props.logo;
});

const menu1Items = computed(() => {
    return page.props.menus?.[props.menu_handle_1] || [];
});

const menu2Items = computed(() => {
    return page.props.menus?.[props.menu_handle_2] || [];
});

const secondaryButtonStyle = computed(() => ({
    backgroundColor: getColor("secondary"),
    color: "#ffffff",
}));

const secondaryColor = computed(() => getColor("secondary"));

const currentYear = new Date().getFullYear();
</script>

<template>
    <footer>
        <div
            class="py-10 flex items-center justify-between gap-10 border-b max-md:flex-col"
            :style="{ borderColor: secondaryColor }"
        >
            <img
                v-if="props.logo"
                :src="logoUrl"
                :alt="props.company_name || 'Logo'"
                class="h-12 mb-4 object-contain"
            />
            <div v-if="menu1Items.length > 0">
                <ul class="flex gap-8 items-center flex-wrap max-md:flex-col">
                    <li v-for="(item, index) in menu1Items" :key="index">
                        <Link
                            :href="item.url"
                            class="text-md transition-colors"
                        >
                            {{ item.label }}
                        </Link>
                    </li>
                    <Link
                        v-if="ctaText"
                        :href="ctaLink || '#'"
                        :class="buttonClasses"
                        :style="secondaryButtonStyle"
                        class="hover:opacity-90 transition-opacity ml-auto"
                    >
                        {{ ctaText }}
                    </Link>
                </ul>
            </div>
        </div>

        <!-- Copyright -->
        <div
            class="flex items-center justify-between py-8 text-center text-sm max-md:flex-col-reverse max-md:gap-9"
            :style="{
                color: secondaryColor,
            }"
        >
            <p>
                {{
                    props.copyright ||
                    `© ${currentYear} ${props.company_name || ""}. Wszelkie prawa zastrzeżone.`
                }}
            </p>
            <div v-if="menu2Items.length > 0">
                <ul
                    class="flex gap-2 items-center max-md:justify-between w-full"
                >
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
        </div>
    </footer>
</template>
