<!--
component_name: "Nawigacja"
category: "Nawigacja"
-->
<script setup>
import { computed, ref, onMounted, onUnmounted, nextTick } from "vue";
import { Link, usePage } from "@inertiajs/vue3";
import { useTheme } from "@/composables/useTheme";
import CartIcon from "@/Components/CartIcon.vue";

const props = defineProps({
    handle: String, // name: Uchwyt menu
    logo: String, // type: image | name: Logo
    contactText: String, // name: Tekst przycisku kontaktowego
    contactLink: String, // name: Link przycisku kontaktowego
    showCart: Boolean, // type: checkbox | name: Pokaż koszyk | helperText: Wyświetl ikonę koszyka w menu
});

const page = usePage();
const mobileMenuOpen = ref(false);
const navOverflows = ref(false);
const navRef = ref(null);
const navItemsRef = ref(null);
const openSubmenu = ref(null);

const toggleMobileMenu = () => {
    mobileMenuOpen.value = !mobileMenuOpen.value;
    if (mobileMenuOpen.value) {
        openSubmenu.value = null;
    }
};

const toggleSubmenu = (id) => {
    openSubmenu.value = openSubmenu.value === id ? null : id;
};

const checkOverflow = () => {
    if (!navRef.value || !navItemsRef.value) return;
    const containerWidth = navRef.value.offsetWidth;
    const itemsWidth = navItemsRef.value.scrollWidth;
    navOverflows.value = itemsWidth > containerWidth - 20;
};

let resizeObserver = null;

onMounted(() => {
    nextTick(() => checkOverflow());
    resizeObserver = new ResizeObserver(() => checkOverflow());
    if (navRef.value) resizeObserver.observe(navRef.value);
    window.addEventListener("resize", checkOverflow);
});

onUnmounted(() => {
    if (resizeObserver) resizeObserver.disconnect();
    window.removeEventListener("resize", checkOverflow);
});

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

const { buttonClasses, getColor } = useTheme();

const primaryButtonStyle = computed(() => ({
    backgroundColor: getColor("primary"),
    color: "#ffffff",
}));
</script>

<template>
    <div class="flex items-center justify-between relative">
        <img v-if="props.logo" :src="logoUrl" alt="Logo" class="h-8" />
        <!-- Desktop Nav -->
        <nav
            v-if="menuItems.length > 0"
            ref="navRef"
            class="mx-auto flex w-full"
            :class="{ invisible: navOverflows }"
        >
            <ul
                ref="navItemsRef"
                class="flex gap-6 ml-auto items-center whitespace-nowrap"
            >
                <li
                    v-for="item in menuItems"
                    :key="item.id"
                    class="relative group"
                >
                    <Link
                        :href="item.url"
                        class="relative flex items-center gap-2 py-2 transition-colors hover:text-gray-600"
                    >
                        <span>{{ item.label }}</span>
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
                                <span>{{ child.label }}</span>
                            </Link>
                        </li>
                    </ul>
                </li>

                <li v-if="showCart">
                    <CartIcon />
                </li>
            </ul>
            <Link
                v-if="contactText"
                :href="contactLink || '#'"
                :class="buttonClasses"
                :style="primaryButtonStyle"
                class="hover:opacity-90 transition-opacity px-4! py-2! flex items-center font-normal ml-6 whitespace-nowrap"
            >
                {{ contactText }}
            </Link>
        </nav>

        <!-- Cart icon outside nav when hamburger visible -->
        <div v-if="showCart && navOverflows" class="ml-auto">
            <CartIcon />
        </div>

        <!-- Hamburger Button (shown when nav overflows) -->
        <button
            v-if="navOverflows || mobileMenuOpen"
            @click="toggleMobileMenu"
            class="p-2 rounded-lg hover:bg-gray-100 transition-colors z-50 relative"
            :class="{
                'ml-auto': !(showCart && navOverflows),
                'ml-2': showCart && navOverflows,
            }"
            aria-label="Menu mobilne"
        >
            <svg
                v-if="!mobileMenuOpen"
                class="w-6 h-6"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M4 6h16M4 12h16M4 18h16"
                />
            </svg>
            <svg
                v-else
                class="w-6 h-6"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M6 18L18 6M6 6l12 12"
                />
            </svg>
        </button>

        <!-- Mobile Menu Overlay -->
        <Transition name="fade">
            <div
                v-if="mobileMenuOpen"
                class="fixed inset-0 bg-black/40 z-40"
                @click="toggleMobileMenu"
            ></div>
        </Transition>

        <!-- Mobile Menu Panel -->
        <Transition name="slide">
            <div
                v-if="mobileMenuOpen"
                class="fixed top-0 right-0 h-full w-80 max-w-[85vw] bg-white shadow-2xl z-50 flex flex-col overflow-y-auto"
            >
                <!-- Header -->
                <div
                    class="flex items-center justify-between p-4 border-b border-gray-200"
                >
                    <img
                        v-if="props.logo"
                        :src="logoUrl"
                        alt="Logo"
                        class="h-6"
                    />
                    <span v-else class="text-lg font-semibold">Menu</span>
                    <button
                        @click="toggleMobileMenu"
                        class="p-2 rounded-lg hover:bg-gray-100 transition-colors"
                    >
                        <svg
                            class="w-5 h-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"
                            />
                        </svg>
                    </button>
                </div>

                <!-- Menu Items -->
                <nav class="flex-1 p-4">
                    <ul class="space-y-1">
                        <li v-for="item in menuItems" :key="item.id">
                            <div class="flex items-center">
                                <Link
                                    :href="item.url"
                                    @click="toggleMobileMenu"
                                    class="flex-1 px-4 py-3 rounded-lg text-base transition-colors hover:bg-gray-100"
                                >
                                    {{ item.label }}
                                </Link>
                                <button
                                    v-if="
                                        item.children &&
                                        item.children.length > 0
                                    "
                                    @click="toggleSubmenu(item.id)"
                                    class="p-3 rounded-lg hover:bg-gray-100 transition-colors"
                                >
                                    <svg
                                        class="w-4 h-4 transition-transform duration-200"
                                        :class="{
                                            'rotate-180':
                                                openSubmenu === item.id,
                                        }"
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
                                </button>
                            </div>

                            <!-- Mobile Submenu -->
                            <Transition name="expand">
                                <ul
                                    v-if="
                                        item.children &&
                                        item.children.length > 0 &&
                                        openSubmenu === item.id
                                    "
                                    class="ml-4 mt-1 space-y-1 border-l-2 border-gray-200"
                                >
                                    <li
                                        v-for="child in item.children"
                                        :key="child.id"
                                    >
                                        <Link
                                            :href="child.url"
                                            @click="toggleMobileMenu"
                                            class="block px-4 py-2.5 rounded-lg text-sm transition-colors hover:bg-gray-100"
                                        >
                                            {{ child.label }}
                                        </Link>
                                    </li>
                                </ul>
                            </Transition>
                        </li>
                    </ul>
                </nav>

                <!-- Mobile CTA -->
                <div v-if="contactText" class="p-4 border-t border-gray-200">
                    <Link
                        :href="contactLink || '#'"
                        :class="buttonClasses"
                        :style="primaryButtonStyle"
                        class="hover:opacity-90 transition-opacity w-full flex items-center justify-center font-normal"
                        @click="toggleMobileMenu"
                    >
                        {{ contactText }}
                    </Link>
                </div>
            </div>
        </Transition>
    </div>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.25s ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}

.slide-enter-active,
.slide-leave-active {
    transition: transform 0.3s ease;
}
.slide-enter-from,
.slide-leave-to {
    transform: translateX(100%);
}

.expand-enter-active,
.expand-leave-active {
    transition: all 0.2s ease;
    overflow: hidden;
}
.expand-enter-from,
.expand-leave-to {
    opacity: 0;
    max-height: 0;
}
.expand-enter-to,
.expand-leave-from {
    opacity: 1;
    max-height: 500px;
}
</style>
