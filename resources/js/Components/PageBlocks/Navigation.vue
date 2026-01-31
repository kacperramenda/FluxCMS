<!-- 
component_name: "Nawigacja"
category: "navigation"
-->
<script setup>
import { computed } from "vue";
import { Link, usePage } from "@inertiajs/vue3";

const props = defineProps({
    handle: String, // name: Uchwyt menu
    logo: String, // type: image | name: Logo
});

const page = usePage();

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
    <div class="py-6">
        <div class="container mx-auto flex items-center justify-between">
            <img v-if="props.logo" :src="logoUrl" alt="Logo" class="h-8" />
            <nav v-if="menuItems.length > 0" class="container mx-auto flex">
                <ul class="flex gap-6 ml-auto">
                    <li v-for="(item, index) in menuItems" :key="index">
                        <Link :href="item.url">{{ item.label }}</Link>

                        <ul v-if="item.children">
                            <li v-for="child in item.children" :key="child.url">
                                <Link :href="child.url">{{ child.label }}</Link>
                            </li>
                        </ul>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</template>
