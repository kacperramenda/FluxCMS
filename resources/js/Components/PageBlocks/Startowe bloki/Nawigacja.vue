<!--
component_name: "Nawigacja Startowa"
category: "Nawigacja"
-->
<script setup>
import { computed, ref, onMounted, onUnmounted, nextTick } from "vue";
import { Link, usePage } from "@inertiajs/vue3";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    uchwytMenu: String, // name: Uchwyt menu
    logo: String, // type: image | name: Logo
    nazwaFirmy: String, // name: Nazwa firmy
    przyciskTekst: String, // name: Tekst przycisku CTA
    przyciskLink: String, // name: Link przycisku CTA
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
    return page.props.menus?.[props.uchwytMenu] || [];
});

const menuItems = computed(() => {
    const items = rawMenuItems.value;
    if (!items || items.length === 0) return [];

    const validItems = items.filter(
        (item) => item.id !== null && item.id !== undefined,
    );
    if (validItems.length === 0) return [];

    const itemMap = new Map();
    const rootItems = [];

    const sortedItems = [...validItems].sort((a, b) => {
        const orderA = a.order !== null && a.order !== undefined ? a.order : 0;
        const orderB = b.order !== null && b.order !== undefined ? b.order : 0;
        return orderA - orderB;
    });

    sortedItems.forEach((item) => {
        itemMap.set(String(item.id), { ...item, children: [] });
    });

    sortedItems.forEach((item) => {
        const treeItem = itemMap.get(String(item.id));
        const parentId =
            item.parent_id !== null && item.parent_id !== undefined
                ? String(item.parent_id)
                : null;

        if (parentId && itemMap.has(parentId)) {
            itemMap.get(parentId).children.push(treeItem);
        } else {
            rootItems.push(treeItem);
        }
    });

    return rootItems;
});

const logoUrl = computed(() => {
    if (!props.logo) return "";
    return props.logo;
});

const { buttonClasses, getColor } = useTheme();

const primaryBtnStyle = computed(() => ({
    backgroundColor: getColor("primary"),
    color: "#ffffff",
}));
</script>

<template>
    <div class="flex items-center justify-between py-4 relative">
        <!-- Logo -->
        <Link href="/" class="flex items-center gap-3 flex-shrink-0">
            <img
                v-if="logo"
                :src="logoUrl"
                :alt="nazwaFirmy || 'Logo'"
                class="h-8 object-contain"
            />
            <span v-if="nazwaFirmy" class="text-lg font-bold">{{
                nazwaFirmy
            }}</span>
        </Link>

        <!-- Desktop Nav -->
        <nav
            v-if="menuItems.length > 0"
            ref="navRef"
            class="flex-1 flex justify-end overflow-hidden ml-8"
            :class="{ invisible: navOverflows }"
        >
            <ul
                ref="navItemsRef"
                class="flex gap-1 items-center whitespace-nowrap"
            >
                <li
                    v-for="item in menuItems"
                    :key="item.id"
                    class="relative group"
                >
                    <Link
                        :href="item.url"
                        class="flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-medium transition-colors hover:bg-gray-100 dark:hover:bg-gray-800"
                    >
                        <span>{{ item.label }}</span>
                        <svg
                            v-if="item.children && item.children.length > 0"
                            class="w-3.5 h-3.5 transition-transform duration-200 group-hover:rotate-180"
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

                    <!-- Desktop Dropdown -->
                    <ul
                        v-if="item.children && item.children.length > 0"
                        class="absolute left-0 top-full mt-1 min-w-[220px] bg-white dark:bg-gray-900 shadow-xl rounded-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform origin-top scale-95 group-hover:scale-100 z-50 border border-gray-100 dark:border-gray-700 overflow-hidden p-1"
                    >
                        <li v-for="child in item.children" :key="child.id">
                            <Link
                                :href="child.url"
                                class="block px-4 py-2.5 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors text-sm"
                            >
                                {{ child.label }}
                            </Link>
                        </li>
                    </ul>
                </li>
            </ul>

            <Link
                v-if="przyciskTekst"
                :href="przyciskLink || '#'"
                :class="buttonClasses"
                :style="primaryBtnStyle"
                class="hover:opacity-90 transition-opacity px-5 py-2 flex items-center font-medium ml-4 whitespace-nowrap rounded-lg text-sm"
            >
                {{ przyciskTekst }}
            </Link>
        </nav>

        <!-- Hamburger -->
        <button
            v-if="navOverflows || mobileMenuOpen"
            @click="toggleMobileMenu"
            class="ml-auto p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors z-50 relative"
            aria-label="Menu"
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

        <!-- Mobile Overlay -->
        <Transition name="fade">
            <div
                v-if="mobileMenuOpen"
                class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40"
                @click="toggleMobileMenu"
            ></div>
        </Transition>

        <!-- Mobile Panel -->
        <Transition name="slide">
            <div
                v-if="mobileMenuOpen"
                class="fixed top-0 right-0 h-full w-80 max-w-[85vw] bg-white dark:bg-gray-900 shadow-2xl z-50 flex flex-col overflow-y-auto"
            >
                <!-- Header -->
                <div
                    class="flex items-center justify-between p-5 border-b border-gray-100 dark:border-gray-800"
                >
                    <Link
                        href="/"
                        class="flex items-center gap-2"
                        @click="toggleMobileMenu"
                    >
                        <img
                            v-if="logo"
                            :src="logoUrl"
                            :alt="nazwaFirmy || 'Logo'"
                            class="h-6 object-contain"
                        />
                        <span v-if="nazwaFirmy" class="text-base font-bold">{{
                            nazwaFirmy
                        }}</span>
                    </Link>
                    <button
                        @click="toggleMobileMenu"
                        class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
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

                <!-- Menu -->
                <nav class="flex-1 p-4">
                    <ul class="space-y-1">
                        <li v-for="item in menuItems" :key="item.id">
                            <div class="flex items-center">
                                <Link
                                    :href="item.url"
                                    @click="toggleMobileMenu"
                                    class="flex-1 px-4 py-3 rounded-lg text-base font-medium transition-colors hover:bg-gray-100 dark:hover:bg-gray-800"
                                >
                                    {{ item.label }}
                                </Link>
                                <button
                                    v-if="
                                        item.children &&
                                        item.children.length > 0
                                    "
                                    @click="toggleSubmenu(item.id)"
                                    class="p-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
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

                            <Transition name="expand">
                                <ul
                                    v-if="
                                        item.children &&
                                        item.children.length > 0 &&
                                        openSubmenu === item.id
                                    "
                                    class="ml-4 mt-1 space-y-0.5 border-l-2 pl-2"
                                    :style="{
                                        borderColor: getColor('primary') + '40',
                                    }"
                                >
                                    <li
                                        v-for="child in item.children"
                                        :key="child.id"
                                    >
                                        <Link
                                            :href="child.url"
                                            @click="toggleMobileMenu"
                                            class="block px-4 py-2.5 rounded-lg text-sm transition-colors hover:bg-gray-100 dark:hover:bg-gray-800"
                                        >
                                            {{ child.label }}
                                        </Link>
                                    </li>
                                </ul>
                            </Transition>
                        </li>
                    </ul>
                </nav>

                <!-- CTA -->
                <div
                    v-if="przyciskTekst"
                    class="p-4 border-t border-gray-100 dark:border-gray-800"
                >
                    <Link
                        :href="przyciskLink || '#'"
                        :class="buttonClasses"
                        :style="primaryBtnStyle"
                        class="hover:opacity-90 transition-opacity w-full flex items-center justify-center font-medium py-3 rounded-lg"
                        @click="toggleMobileMenu"
                    >
                        {{ przyciskTekst }}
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
