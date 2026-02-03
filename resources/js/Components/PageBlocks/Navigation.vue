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

const rawMenuItems = computed(() => {
    return page.props.menus?.[props.handle] || [];
});

// Build hierarchical menu structure from flat array
const menuItems = computed(() => {
    const items = rawMenuItems.value;
    if (!items || items.length === 0) return [];

    // Filter out items without IDs
    const validItems = items.filter(
        (item) => item.id !== null && item.id !== undefined,
    );

    if (validItems.length === 0) return [];

    // Create a map for quick lookup
    const itemMap = new Map();
    const rootItems = [];

    // Sort by order field first (handle null/undefined as 0)
    const sortedItems = [...validItems].sort((a, b) => {
        const orderA = a.order !== null && a.order !== undefined ? a.order : 0;
        const orderB = b.order !== null && b.order !== undefined ? b.order : 0;
        return orderA - orderB;
    });

    // First pass: create all items with empty children arrays
    sortedItems.forEach((item) => {
        itemMap.set(String(item.id), { ...item, children: [] });
    });

    // Second pass: build the tree structure
    sortedItems.forEach((item) => {
        const treeItem = itemMap.get(String(item.id));
        // Convert parent_id to string for comparison, handle null/undefined
        const parentId =
            item.parent_id !== null && item.parent_id !== undefined
                ? String(item.parent_id)
                : null;

        if (parentId && itemMap.has(parentId)) {
            // This is a child item
            itemMap.get(parentId).children.push(treeItem);
        } else {
            // This is a root item (no parent or parent not found)
            rootItems.push(treeItem);
        }
    });

    return rootItems;
});

const logoUrl = computed(() => {
    if (!props.logo) return "";
    // Backend should always provide full URLs
    return props.logo;
});
</script>

<template>
    <div class="flex items-center justify-between">
        <img v-if="props.logo" :src="logoUrl" alt="Logo" class="h-8" />
        <nav v-if="menuItems.length > 0" class="container mx-auto flex">
            <ul class="flex gap-6 ml-auto items-center">
                <li
                    v-for="item in menuItems"
                    :key="item.id"
                    class="relative group"
                >
                    <Link
                        :href="item.url"
                        class="relative flex items-center gap-2 py-2 transition-colors hover:text-gray-600 dark:hover:text-gray-300"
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
                            class="absolute -top-1 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold pointer-events-none"
                        >
                            {{ totalItems }}
                        </span>

                        <span v-if="item.icon !== 'cart'">{{
                            item.label
                        }}</span>

                        <!-- Chevron down icon if has children -->
                        <svg
                            v-if="item.children && item.children.length > 0"
                            class="w-4 h-4 transition-transform duration-200 group-hover:rotate-180"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M19 9l-7 7-7-7"
                            />
                        </svg>
                    </Link>

                    <!-- Dropdown submenu for children -->
                    <ul
                        v-if="item.children && item.children.length > 0"
                        class="absolute left-0 top-full mt-1 min-w-[200px] bg-white shadow-xl rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform origin-top scale-95 group-hover:scale-100 z-50 border border-gray-100 overflow-hidden"
                    >
                        <li
                            v-for="child in item.children"
                            :key="child.id"
                            class="border-b border-gray-100 last:border-0"
                        >
                            <Link
                                :href="child.url"
                                class="block px-4 py-3 hover:bg-gray-50 transition-colors text-sm"
                            >
                                <span class="flex items-center gap-2">
                                    <!-- Child icon if present -->
                                    <svg
                                        v-if="child.icon === 'cart'"
                                        class="w-4 h-4"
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
                                    <span>{{ child.label }}</span>
                                </span>
                            </Link>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</template>
