<script setup>
import { computed } from "vue";
import { usePage } from "@inertiajs/vue3";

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
    <nav v-if="menuItems.length > 0">
        <ul>
            <li v-for="(item, index) in menuItems" :key="index">
                <a :href="item.url">{{ item.label }}</a>

                <ul v-if="item.children">
                    <li v-for="child in item.children" :key="child.url">
                        <a :href="child.url">{{ child.label }}</a>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
</template>
