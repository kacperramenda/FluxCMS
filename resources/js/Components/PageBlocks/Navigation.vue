<!-- 
component_name: "Nawigacja"
category: "Nawigacja"
-->
<script setup>
import { computed } from "vue";
import { Link, usePage } from "@inertiajs/vue3";
import { useCart } from "@/composables/useCart";

const props = defineProps({
    handle: String, // name: Uchwyt menu
    logo: String, // type: image | name: Logo
});

const page = usePage();
const { totalItems } = useCart();

const menuItems = computed(() => {
    return page.props.menus?.[props.handle] || [];
});

const logoUrl = computed(() => {
    if (!props.logo) return "";

    if (props.logo.startsWith("https")) return props.logo;
    return `/storage/${props.logo}`;
});
</script>

<template>
    <div class="flex items-center justify-between">
        <img v-if="props.logo" :src="logoUrl" alt="Logo" class="h-8" />
        <nav v-if="menuItems.length > 0" class="container mx-auto flex">
            <ul class="flex gap-6 ml-auto items-center">
                <li v-for="(item, index) in menuItems" :key="index">
                    <Link
                        :href="item.url"
                        class="flex items-center gap-2 relative"
                    >
                        <!-- Ikona koszyka -->
                        <svg
                            v-if="item.icon === 'cart'"
                            class="w-5 h-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"
                            />
                        </svg>
                        <!-- Cart badge -->
                        <span
                            v-if="item.icon === 'cart' && totalItems > 0"
                            class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold"
                        >
                            {{ totalItems }}
                        </span>
                        {{ item.label }}
                    </Link>

                    <ul v-if="item.children">
                        <li v-for="child in item.children" :key="child.url">
                            <Link :href="child.url">{{ child.label }}</Link>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</template>
