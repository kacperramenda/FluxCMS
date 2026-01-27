<script setup>
import { computed } from "vue";
import { Link, usePage } from "@inertiajs/vue3";

const props = defineProps({
    handle: String,
});

const page = usePage();

const menuItems = computed(() => {
    return page.props.menus?.[props.handle] || [];
});

console.log(menuItems.value);
</script>

<template>
    <nav v-if="menuItems.length > 0" class="container mx-auto flex">
        <ul class="flex gap-6 py-6 ml-auto">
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
</template>
