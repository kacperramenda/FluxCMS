<script setup>
import { ref, computed, onMounted } from "vue";
import { Head, router, usePage } from "@inertiajs/vue3";
import { v4 as uuidv4 } from "uuid";
import { useTheme } from "@/composables/useTheme";
import ComponentsList from "../Components/VisualBuilder/ComponentsList.vue";
import ComponentEditor from "../Components/VisualBuilder/ComponentEditor.vue";
import PreviewPanel from "../Components/VisualBuilder/PreviewPanel.vue";

const props = defineProps({
    page: Object,
    template: Object,
    content: Array,
    availableComponents: Array,
});

// Computed property to get the current item (page, post, or template)
const currentItem = computed(() => {
    return props.template || props.page;
});

// Computed property to get the current item type
const itemType = computed(() => {
    if (props.template) return "template";
    if (window.location.pathname.includes("/post/")) return "post";
    if (window.location.pathname.includes("/shop-page/")) return "shop-page";
    return "page";
});

const pageContent = ref([...props.content]);
const selectedBlockPath = ref(null);
const isSaving = ref(false);
const isDarkMode = ref(false);
const addToLayoutPath = ref(null); // Path of parent layout to add child to

// Theme settings for preview
const { cssVariables } = useTheme();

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
    if (!selectedBlockPath.value || selectedBlockPath.value.length === 0)
        return null;
    return getBlockAtPath(pageContent.value, selectedBlockPath.value);
});

// Get the flat top-level index for backward compat
const selectedBlockIndex = computed(() => {
    if (!selectedBlockPath.value || selectedBlockPath.value.length === 0)
        return null;
    return selectedBlockPath.value[0];
});

// Helper: get a block by path
function getBlockAtPath(content, path) {
    if (!path || path.length === 0) return null;
    let current = content[path[0]];
    for (let i = 1; i < path.length; i++) {
        if (!current?.data?.children) return null;
        current = current.data.children[path[i]];
    }
    return current || null;
}

// Helper: get the children array and index for a path
function getParentAndIndex(content, path) {
    if (!path || path.length === 0) return null;
    if (path.length === 1) {
        return { parent: content, index: path[0] };
    }
    const parentPath = path.slice(0, -1);
    const parentBlock = getBlockAtPath(content, parentPath);
    if (!parentBlock?.data?.children) return null;
    return { parent: parentBlock.data.children, index: path[path.length - 1] };
}

const addComponent = (component) => {
    const newBlock = {
        type: "component",
        data: {
            uuid: uuidv4(),
            component_id: component.id,
            component_name: component.component_name,
            display_name: component.name,
            fields_data: {},
            ...(component.is_layout ? { children: [] } : {}),
        },
    };

    // Auto-create Kolumna children when adding Kolumny
    if (component.component_name === "Kolumny") {
        const kolumnaComp = props.availableComponents.find(
            (c) => c.component_name === "Kolumna",
        );
        if (kolumnaComp) {
            const defaultCols = 3;
            newBlock.data.fields_data = { iloscKolumn: String(defaultCols) };
            for (let i = 0; i < defaultCols; i++) {
                newBlock.data.children.push({
                    type: "component",
                    data: {
                        uuid: uuidv4(),
                        component_id: kolumnaComp.id,
                        component_name: kolumnaComp.component_name,
                        display_name: `Kolumna ${i + 1}`,
                        fields_data: {},
                        children: [],
                    },
                });
            }
        }
    }

    // If we're adding into a specific layout container
    if (addToLayoutPath.value) {
        const parentBlock = getBlockAtPath(
            pageContent.value,
            addToLayoutPath.value,
        );
        if (parentBlock?.data) {
            if (!parentBlock.data.children) parentBlock.data.children = [];
            parentBlock.data.children.push(newBlock);
            const childIndex = parentBlock.data.children.length - 1;
            selectedBlockPath.value = [...addToLayoutPath.value, childIndex];
        }
        addToLayoutPath.value = null;
        return;
    }

    pageContent.value.push(newBlock);
    selectedBlockPath.value = [pageContent.value.length - 1];
};

const addChildToLayout = ({ parentPath }) => {
    // Open component picker for this layout
    addToLayoutPath.value = parentPath;
};

const deleteBlock = (path) => {
    if (typeof path === "number") path = [path]; // backward compat
    const info = getParentAndIndex(pageContent.value, path);
    if (!info) return;
    info.parent.splice(info.index, 1);

    // Clear selection if deleted block was selected
    if (
        selectedBlockPath.value &&
        selectedBlockPath.value.length >= path.length &&
        path.every((v, i) => v === selectedBlockPath.value[i])
    ) {
        selectedBlockPath.value = null;
    }
};

const moveBlock = (fromPath, direction) => {
    if (typeof fromPath === "number") {
        // backward compat: (fromIndex, toIndex) style
        const fromIndex = fromPath;
        const toIndex = direction;
        const block = pageContent.value.splice(fromIndex, 1)[0];
        pageContent.value.splice(toIndex, 0, block);
        if (selectedBlockPath.value && selectedBlockPath.value.length === 1) {
            if (selectedBlockPath.value[0] === fromIndex) {
                selectedBlockPath.value = [toIndex];
            }
        }
        return;
    }
    const info = getParentAndIndex(pageContent.value, fromPath);
    if (!info) return;
    const toIndex = direction === "up" ? info.index - 1 : info.index + 1;
    if (toIndex < 0 || toIndex >= info.parent.length) return;

    const block = info.parent.splice(info.index, 1)[0];
    info.parent.splice(toIndex, 0, block);

    // Update selection
    const newPath = [...fromPath];
    newPath[newPath.length - 1] = toIndex;
    selectedBlockPath.value = newPath;
};

// Extract block from container to parent level
const extractFromContainer = (path) => {
    if (!path || path.length < 2) return; // Must be nested

    const info = getParentAndIndex(pageContent.value, path);
    if (!info) return;

    // Remove from current parent
    const block = info.parent.splice(info.index, 1)[0];

    // Insert into grandparent, right after the layout container
    const parentPath = path.slice(0, -1);
    const parentInfo = getParentAndIndex(pageContent.value, parentPath);
    if (!parentInfo) return;

    const insertIndex = parentInfo.index + 1;
    parentInfo.parent.splice(insertIndex, 0, block);

    // Update selection to new position
    const newPath = [...parentPath];
    newPath[newPath.length - 1] = insertIndex;
    selectedBlockPath.value = newPath;
};

// Move block into an adjacent layout container
const moveIntoLayout = (path, targetLayoutPath) => {
    const info = getParentAndIndex(pageContent.value, path);
    if (!info) return;

    const targetBlock = getBlockAtPath(pageContent.value, targetLayoutPath);
    if (!targetBlock?.data) return;

    // Remove from current position
    const block = info.parent.splice(info.index, 1)[0];

    // Add to target layout's children
    if (!targetBlock.data.children) targetBlock.data.children = [];
    targetBlock.data.children.push(block);

    // Update selection
    const childIndex = targetBlock.data.children.length - 1;
    selectedBlockPath.value = [...targetLayoutPath, childIndex];
};

const selectBlock = (path) => {
    if (typeof path === "number") path = [path]; // backward compat
    selectedBlockPath.value = path;
};

const updateBlockData = (data) => {
    if (!selectedBlockPath.value) return;
    const block = getBlockAtPath(pageContent.value, selectedBlockPath.value);
    if (block) {
        // Sync Kolumna children when iloscKolumn changes on a Kolumny block
        if (block.data?.component_name === "Kolumny") {
            const newCount = parseInt(data.iloscKolumn) || 3;
            const currentCount = (block.data.children || []).length;

            if (newCount > currentCount) {
                const kolumnaComp = props.availableComponents.find(
                    (c) => c.component_name === "Kolumna",
                );
                if (kolumnaComp) {
                    if (!block.data.children) block.data.children = [];
                    for (let i = currentCount; i < newCount; i++) {
                        block.data.children.push({
                            type: "component",
                            data: {
                                uuid: uuidv4(),
                                component_id: kolumnaComp.id,
                                component_name: kolumnaComp.component_name,
                                display_name: `Kolumna ${i + 1}`,
                                fields_data: {},
                                children: [],
                            },
                        });
                    }
                }
            } else if (newCount < currentCount) {
                // Remove excess columns from the end
                block.data.children.splice(newCount);
            }
        }

        block.data.fields_data = data;
    }
};

const saveChanges = async () => {
    isSaving.value = true;

    try {
        // Get CSRF token from meta tag
        const token = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content");

        const response = await fetch(
            `/api/visual-builder/${itemType.value}/${currentItem.value.id}`,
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
    if (itemType.value === "template") {
        // Templates don't have preview URL
        return "#";
    }

    if (itemType.value === "shop-page") {
        // For product page type, show with first product as example
        if (currentItem.value.type === "product") {
            return `/produkt/przykladowy-produkt`;
        }
        return `/${currentItem.value.slug}`;
    }

    if (itemType.value === "post") {
        return `/blog/${currentItem.value.slug}`;
    }

    return currentItem.value.slug ? `/${currentItem.value.slug}` : "/";
};
</script>

<template>
    <Head>
        <title>
            Visual Builder - {{ currentItem.title || currentItem.name }}
        </title>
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
                    currentItem.title || currentItem.name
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
                :selected-path="selectedBlockPath"
                :selected-index="selectedBlockIndex"
                :is-dark-mode="isDarkMode"
                :add-to-layout-path="addToLayoutPath"
                @add-component="addComponent"
                @select-block="selectBlock"
                @delete-block="deleteBlock"
                @move-block="moveBlock"
                @extract-from-container="extractFromContainer"
                @move-into-layout="moveIntoLayout"
                @add-child-to-layout="addChildToLayout"
            />

            <!-- Center - Preview -->
            <PreviewPanel
                :page="page"
                :content="pageContent"
                :selected-path="selectedBlockPath"
                :selected-index="selectedBlockIndex"
                :is-dark-mode="isDarkMode"
                :theme-styles="cssVariables"
                :available-components="availableComponents"
                @select-block="selectBlock"
                @add-child="addChildToLayout"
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
