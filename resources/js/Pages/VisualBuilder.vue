<script setup>
import { ref, computed, onMounted } from "vue";
import { Head, router, usePage } from "@inertiajs/vue3";
import { v4 as uuidv4 } from "uuid";
import ComponentsList from "../Components/VisualBuilder/ComponentsList.vue";
import ComponentEditor from "../Components/VisualBuilder/ComponentEditor.vue";
import PreviewPanel from "../Components/VisualBuilder/PreviewPanel.vue";

const props = defineProps({
    page: Object,
    content: Array,
    availableComponents: Array,
});

const pageContent = ref([...props.content]);
const selectedBlockIndex = ref(null);
const isSaving = ref(false);
const isDarkMode = ref(false);

onMounted(() => {
    const savedTheme = localStorage.getItem("vb-theme");
    if (
        savedTheme === "dark" ||
        (!savedTheme &&
            window.matchMedia("(prefers-color-scheme: dark)").matches)
    ) {
        isDarkMode.value = true;
    }
});

const toggleDarkMode = () => {
    isDarkMode.value = !isDarkMode.value;
    localStorage.setItem("vb-theme", isDarkMode.value ? "dark" : "light");
};

const selectedBlock = computed(() => {
    if (selectedBlockIndex.value !== null) {
        return pageContent.value[selectedBlockIndex.value];
    }
    return null;
});

const addComponent = (component) => {
    const newBlock = {
        type: "component",
        data: {
            uuid: uuidv4(),
            component_id: component.id,
            component_name: component.component_name,
            display_name: component.name,
            fields_data: {},
        },
    };

    pageContent.value.push(newBlock);
    selectedBlockIndex.value = pageContent.value.length - 1;
};

const deleteBlock = (index) => {
    pageContent.value.splice(index, 1);
    if (selectedBlockIndex.value === index) {
        selectedBlockIndex.value = null;
    } else if (selectedBlockIndex.value > index) {
        selectedBlockIndex.value--;
    }
};

const moveBlock = (fromIndex, toIndex) => {
    const block = pageContent.value.splice(fromIndex, 1)[0];
    pageContent.value.splice(toIndex, 0, block);

    if (selectedBlockIndex.value === fromIndex) {
        selectedBlockIndex.value = toIndex;
    } else if (selectedBlockIndex.value === toIndex) {
        selectedBlockIndex.value =
            fromIndex < toIndex ? toIndex - 1 : toIndex + 1;
    }
};

const selectBlock = (index) => {
    selectedBlockIndex.value = index;
};

const updateBlockData = (data) => {
    if (selectedBlockIndex.value !== null) {
        pageContent.value[selectedBlockIndex.value].data.fields_data = data;
    }
};

const saveChanges = async () => {
    isSaving.value = true;

    try {
        // Get CSRF token from meta tag
        const token = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content");

        // Determine if this is a page or post based on the current URL
        const isPost = window.location.pathname.includes("/post/");
        const isShopPage = window.location.pathname.includes("/shop-page/");
        const resourceType = isShopPage
            ? "shop-page"
            : isPost
              ? "post"
              : "page";

        const response = await fetch(
            `/api/visual-builder/${resourceType}/${props.page.id}`,
            {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": token,
                    "X-Requested-With": "XMLHttpRequest",
                },
                body: JSON.stringify({
                    content: pageContent.value,
                }),
            },
        );

        if (!response.ok) {
            throw new Error("Failed to save changes");
        }

        const result = await response.json();

        // Show success message
        alert("Zmiany zostały zapisane!");
    } catch (error) {
        console.error("Error saving changes:", error);
        alert("Błąd zapisu. Spróbuj ponownie.");
    } finally {
        isSaving.value = false;
    }
};

const exitBuilder = () => {
    window.close();
};

const getPreviewUrl = () => {
    const isPost = window.location.pathname.includes("/post/");
    const isShopPage = window.location.pathname.includes("/shop-page/");

    if (isShopPage) {
        // For product page type, show with first product as example
        if (props.page.type === "product") {
            return `/produkt/przykladowy-produkt`;
        }
        return `/${props.page.slug}`;
    }

    if (isPost) {
        return `/blog/${props.page.slug}`;
    }

    return props.page.slug ? `/${props.page.slug}` : "/";
};
</script>

<template>
    <Head>
        <title>Visual Builder - {{ page.title || page.name }}</title>
    </Head>

    <div
        class="visual-builder h-screen flex flex-col"
        :class="isDarkMode ? 'dark bg-[#0a0a0a]' : 'bg-gray-50'"
    >
        <!-- Header -->
        <header
            class="border-b px-6 py-3 flex items-center justify-between shadow-sm"
            :style="{
                backgroundColor: isDarkMode ? '#09090b' : '#ffffff',
                borderColor: isDarkMode ? '#27272a' : '#e5e7eb',
                color: isDarkMode ? '#fafafa' : '#111827',
            }"
        >
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-0">
                    <div class="text-green-600 dark:text-green-500">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="28"
                            height="28"
                            viewBox="0 0 24 24"
                        >
                            <!-- Icon from Material Design Icons by Pictogrammers - https://github.com/Templarian/MaterialDesign/blob/master/LICENSE -->
                            <path
                                fill="currentColor"
                                d="M2 3h3.5L12 15l6.5-12H22L12 21zm4.5 0h3L12 7.58L14.5 3h3L12 13.08z"
                            />
                        </svg>
                    </div>
                    <h1 class="text-gray-900 font-bold text-xl">FluxCMS</h1>
                </div>
                <span class="text-sm text-gray-600 dark:text-zinc-400">{{
                    page.title || page.name
                }}</span>
            </div>

            <div class="flex items-center gap-3">
                <a
                    :href="getPreviewUrl()"
                    target="_blank"
                    class="px-4 py-2 rounded-lg transition-colors flex items-center gap-2"
                    :style="{
                        backgroundColor: isDarkMode ? '#27272a' : '#e5e7eb',
                        color: isDarkMode ? '#fafafa' : '#374151',
                    }"
                    @mouseenter="
                        (e) =>
                            (e.currentTarget.style.backgroundColor = isDarkMode
                                ? '#3f3f46'
                                : '#d1d5db')
                    "
                    @mouseleave="
                        (e) =>
                            (e.currentTarget.style.backgroundColor = isDarkMode
                                ? '#27272a'
                                : '#e5e7eb')
                    "
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="16"
                        height="16"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path
                            d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"
                        />
                        <polyline points="15 3 21 3 21 9" />
                        <line x1="10" y1="14" x2="21" y2="3" />
                    </svg>
                    Podgląd strony
                </a>
                <button
                    @click="saveChanges"
                    :disabled="isSaving"
                    class="px-4 py-2 text-white rounded-lg disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                    :style="{
                        backgroundColor: isSaving
                            ? isDarkMode
                                ? '#15803d'
                                : '#16a34a'
                            : isDarkMode
                              ? '#16a34a'
                              : '#16a34a',
                    }"
                    @mouseenter="
                        (e) => {
                            if (!isSaving)
                                e.currentTarget.style.backgroundColor =
                                    isDarkMode ? '#15803d' : '#15803d';
                        }
                    "
                    @mouseleave="
                        (e) => {
                            if (!isSaving)
                                e.currentTarget.style.backgroundColor =
                                    '#16a34a';
                        }
                    "
                >
                    {{ isSaving ? "Zapisywanie..." : "Zapisz zmiany" }}
                </button>
                <button
                    @click="exitBuilder"
                    class="px-4 py-2 rounded-lg transition-colors"
                    :style="{
                        backgroundColor: isDarkMode ? '#27272a' : '#e5e7eb',
                        color: isDarkMode ? '#fafafa' : '#374151',
                    }"
                    @mouseenter="
                        (e) =>
                            (e.currentTarget.style.backgroundColor = isDarkMode
                                ? '#3f3f46'
                                : '#d1d5db')
                    "
                    @mouseleave="
                        (e) =>
                            (e.currentTarget.style.backgroundColor = isDarkMode
                                ? '#27272a'
                                : '#e5e7eb')
                    "
                >
                    Wyjdź
                </button>
            </div>
        </header>

        <!-- Main Content -->
        <div class="flex-1 flex overflow-hidden">
            <!-- Left Sidebar - Components List -->
            <ComponentsList
                :available-components="availableComponents"
                :page-content="pageContent"
                :selected-index="selectedBlockIndex"
                :is-dark-mode="isDarkMode"
                @add-component="addComponent"
                @select-block="selectBlock"
                @delete-block="deleteBlock"
                @move-block="moveBlock"
            />

            <!-- Center - Preview -->
            <PreviewPanel
                :page="page"
                :content="pageContent"
                :selected-index="selectedBlockIndex"
                :is-dark-mode="isDarkMode"
                @select-block="selectBlock"
            />

            <!-- Right Sidebar - Component Editor -->
            <ComponentEditor
                :selected-block="selectedBlock"
                :available-components="availableComponents"
                :is-dark-mode="isDarkMode"
                @update="updateBlockData"
            />
        </div>
    </div>
</template>

<style scoped>
.visual-builder {
    font-family:
        -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue",
        Arial, sans-serif;
}
</style>
