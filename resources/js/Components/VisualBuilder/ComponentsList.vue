<script setup>
import { ref, computed, watch } from "vue";
import BlockTreeItem from "./BlockTreeItem.vue";

const props = defineProps({
    availableComponents: Array,
    pageContent: Array,
    selectedPath: {
        type: Array,
        default: () => [],
    },
    selectedIndex: Number,
    isDarkMode: Boolean,
    addToLayoutPath: {
        type: Array,
        default: null,
    },
    template: {
        type: Object,
        default: () => ({ name: "", locked: false, locked_sections: [] }),
    },
    isBlockLocked: Function,
});

const emit = defineEmits([
    "add-component",
    "select-block",
    "delete-block",
    "move-block",
    "extract-from-container",
    "move-into-layout",
    "add-child-to-layout",
]);

const searchQuery = ref("");
const activeTab = ref("blocks");
const expandedFolders = ref({});
const expandedBlocks = ref({}); // Track expanded layout blocks in tree

// When addToLayoutPath is set, switch to components tab
watch(
    () => props.addToLayoutPath,
    (val) => {
        if (val) activeTab.value = "components";
    },
);

const filteredComponents = computed(() => {
    if (!searchQuery.value) {
        return props.availableComponents;
    }
    return props.availableComponents.filter((component) =>
        component.name.toLowerCase().includes(searchQuery.value.toLowerCase()),
    );
});

// Group by folder first, then by category within each folder
const groupedByFolder = computed(() => {
    const folders = {};
    filteredComponents.value.forEach((component) => {
        const folder = component.folder || "Własne bloki";
        if (!folders[folder]) {
            folders[folder] = {};
        }
        const category = component.category || "Other";
        if (!folders[folder][category]) {
            folders[folder][category] = [];
        }
        folders[folder][category].push(component);
    });
    return folders;
});

const toggleFolder = (folder) => {
    expandedFolders.value[folder] = !expandedFolders.value[folder];
};

const isFolderExpanded = (folder) => {
    if (searchQuery.value) return true;
    if (expandedFolders.value[folder] !== undefined) {
        return expandedFolders.value[folder];
    }
    const folders = Object.keys(groupedByFolder.value);
    return folders.indexOf(folder) === 0;
};

const toggleBlockExpanded = (pathKey) => {
    expandedBlocks.value[pathKey] = !expandedBlocks.value[pathKey];
};

const isBlockExpanded = (pathKey) => {
    return expandedBlocks.value[pathKey] !== false; // default expanded
};

const handleAddComponent = (component) => {
    emit("add-component", component);
};

const handleSelectBlock = (path) => {
    emit("select-block", path);
};

const isTemplateBlock = (block) => {
    return block.data?.is_template_block === true;
};

const handleDeleteBlock = (path) => {
    const block = getBlockAtPath(props.pageContent, path);
    if (!block) return;
    if (isTemplateBlock(block)) {
        alert("Nie można usunąć bloku z szablonu");
        return;
    }
    if (confirm("Czy na pewno chcesz usunąć ten blok?")) {
        emit("delete-block", path);
    }
};

const handleMoveUp = (path) => {
    const block = getBlockAtPath(props.pageContent, path);
    if (!block) return;
    if (isTemplateBlock(block)) {
        alert("Nie można przesuwać bloków z szablonu");
        return;
    }
    const index = path[path.length - 1];
    if (index > 0) {
        emit("move-block", path, "up");
    }
};

const handleMoveDown = (path) => {
    const block = getBlockAtPath(props.pageContent, path);
    if (!block) return;
    if (isTemplateBlock(block)) {
        alert("Nie można przesuwać bloków z szablonu");
        return;
    }
    const siblings = getSiblingsAtPath(props.pageContent, path);
    const index = path[path.length - 1];
    if (index < siblings.length - 1) {
        emit("move-block", path, "down");
    }
};

const handleAddChild = (path) => {
    emit("add-child-to-layout", { parentPath: path });
};

// Helper: get block at path
function getBlockAtPath(content, path) {
    if (!path || path.length === 0) return null;
    let current = content[path[0]];
    for (let i = 1; i < path.length; i++) {
        if (!current?.data?.children) return null;
        current = current.data.children[path[i]];
    }
    return current || null;
}

// Helper: get siblings array for a path
function getSiblingsAtPath(content, path) {
    if (!path || path.length === 0) return content;
    if (path.length === 1) return content;
    const parentPath = path.slice(0, -1);
    const parent = getBlockAtPath(content, parentPath);
    return parent?.data?.children || [];
}

// Check if path is selected
function isPathSelected(path) {
    if (!props.selectedPath || !path) return false;
    return (
        props.selectedPath.length === path.length &&
        props.selectedPath.every((v, i) => v === path[i])
    );
}

// Check if a component is a layout component
function isLayoutComponent(block) {
    if (!block?.data?.component_name) return false;
    const comp = props.availableComponents?.find(
        (c) =>
            c.component_name === block.data.component_name ||
            c.component_name?.toLowerCase() ===
                block.data.component_name?.toLowerCase(),
    );
    return comp?.is_layout === true;
}

const getComponentName = (block) => {
    if (block.type === "component" && block.data?.component_id) {
        const component = props.availableComponents?.find(
            (c) => c.id === block.data.component_id,
        );
        return (
            component?.name ||
            block.data.display_name ||
            block.data.component_name ||
            "Component"
        );
    }
    return block.data?.display_name || block.type;
};

// Color constants based on Filament Green theme
const colors = computed(() => ({
    bg: props.isDarkMode ? "#09090b" : "#ffffff",
    border: props.isDarkMode ? "#27272a" : "#e5e7eb",
    text: props.isDarkMode ? "#fafafa" : "#111827",
    textMuted: props.isDarkMode ? "#71717a" : "#6b7280",
    textLight: props.isDarkMode ? "#52525b" : "#9ca3af",
    primary: props.isDarkMode ? "#3fb950" : "#16a34a",
    primaryHover: props.isDarkMode ? "#4ade80" : "#15803d",
    primaryBg: props.isDarkMode ? "#14532d" : "#dcfce7",
    hoverBg: props.isDarkMode ? "#18181b" : "#f9fafb",
    selectedBg: props.isDarkMode ? "#0f1e13" : "#dcfce7",
    selectedBorder: props.isDarkMode ? "#16a34a" : "#16a34a",
    layoutBg: props.isDarkMode ? "#1a1a2e" : "#eff6ff",
    layoutBorder: props.isDarkMode ? "#3b82f6" : "#93c5fd",
}));
</script>

<template>
    <div
        class="w-80 border-r flex flex-col"
        :style="{
            backgroundColor: colors.bg,
            borderColor: colors.border,
        }"
    >
        <!-- Tabs -->
        <div class="flex border-b" :style="{ borderColor: colors.border }">
            <button
                @click="activeTab = 'blocks'"
                class="flex-1 px-4 py-3 text-sm font-medium transition-colors border-b-2"
                :style="{
                    color:
                        activeTab === 'blocks'
                            ? colors.primary
                            : colors.textMuted,
                    borderColor:
                        activeTab === 'blocks' ? colors.primary : 'transparent',
                }"
            >
                Bloki strony
            </button>
            <button
                @click="activeTab = 'components'"
                class="flex-1 px-4 py-3 text-sm font-medium transition-colors border-b-2"
                :style="{
                    color:
                        activeTab === 'components'
                            ? colors.primary
                            : colors.textMuted,
                    borderColor:
                        activeTab === 'components'
                            ? colors.primary
                            : 'transparent',
                }"
            >
                Dodaj komponenty
            </button>
        </div>

        <!-- Page Blocks Tab -->
        <div v-show="activeTab === 'blocks'" class="flex-1 overflow-y-auto">
            <div class="p-4">
                <h3
                    class="text-sm font-semibold mb-3"
                    :style="{ color: colors.text }"
                >
                    Struktura strony
                </h3>

                <div
                    v-if="pageContent.length === 0"
                    class="text-center py-8"
                    :style="{ color: colors.textLight }"
                >
                    <svg
                        class="mx-auto h-12 w-12 mb-2"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"
                        />
                    </svg>
                    <p class="text-sm">Brak bloków</p>
                    <p class="text-xs mt-1">Dodaj komponenty aby zacząć</p>
                </div>

                <!-- Recursive Block Tree -->
                <div class="space-y-1">
                    <template
                        v-for="(block, index) in pageContent"
                        :key="block.data?.uuid || index"
                    >
                        <BlockTreeItem
                            :block="block"
                            :path="[index]"
                            :depth="0"
                            :selected-path="selectedPath"
                            :colors="colors"
                            :available-components="availableComponents"
                            :page-content="pageContent"
                            :is-dark-mode="isDarkMode"
                            :is-block-locked="isBlockLocked"
                            :siblings-count="pageContent.length"
                            :expanded-blocks="expandedBlocks"
                            @select="handleSelectBlock"
                            @delete="handleDeleteBlock"
                            @move-up="handleMoveUp"
                            @move-down="handleMoveDown"
                            @toggle-expand="toggleBlockExpanded"
                            @extract="
                                (path) => emit('extract-from-container', path)
                            "
                            @move-into="
                                (path, target) =>
                                    emit('move-into-layout', path, target)
                            "
                            @add-child="handleAddChild"
                        />
                    </template>
                </div>
            </div>
        </div>

        <!-- Add Components Tab -->
        <div
            v-show="activeTab === 'components'"
            class="flex-1 flex flex-col overflow-hidden"
        >
            <!-- Adding to layout indicator -->
            <div
                v-if="addToLayoutPath"
                class="px-4 py-2 text-sm flex items-center justify-between"
                :style="{
                    backgroundColor: colors.layoutBg,
                    borderBottom: `1px solid ${colors.layoutBorder}`,
                    color: isDarkMode ? '#93c5fd' : '#2563eb',
                }"
            >
                <div class="flex items-center gap-2">
                    <svg
                        class="w-4 h-4"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"
                        />
                    </svg>
                    <span>Dodawanie do kontenera</span>
                </div>
            </div>

            <div class="p-4 border-b" :style="{ borderColor: colors.border }">
                <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Szukaj komponentów..."
                    class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2"
                    :style="{
                        backgroundColor: colors.bg,
                        borderColor: colors.border,
                        color: colors.text,
                        '::placeholder': { color: colors.textMuted },
                    }"
                />
            </div>

            <div class="flex-1 overflow-y-auto p-4">
                <div
                    v-for="(categories, folder) in groupedByFolder"
                    :key="folder"
                    class="mb-4 last:mb-0"
                >
                    <!-- Folder Header -->
                    <button
                        @click="toggleFolder(folder)"
                        class="w-full flex items-center gap-2 px-3 py-2.5 rounded-lg mb-2 transition-colors"
                        :style="{
                            backgroundColor: isFolderExpanded(folder)
                                ? colors.primaryBg
                                : colors.hoverBg,
                            color: isFolderExpanded(folder)
                                ? colors.primary
                                : colors.text,
                        }"
                        @mouseenter="
                            (e) => {
                                if (!isFolderExpanded(folder))
                                    e.currentTarget.style.backgroundColor =
                                        colors.hoverBg;
                            }
                        "
                        @mouseleave="
                            (e) => {
                                if (!isFolderExpanded(folder))
                                    e.currentTarget.style.backgroundColor =
                                        colors.hoverBg;
                            }
                        "
                    >
                        <svg
                            class="w-4 h-4 transition-transform flex-shrink-0"
                            :style="{
                                transform: isFolderExpanded(folder)
                                    ? 'rotate(90deg)'
                                    : 'rotate(0deg)',
                            }"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 5l7 7-7 7"
                            />
                        </svg>
                        <svg
                            class="w-5 h-5 flex-shrink-0"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                v-if="isFolderExpanded(folder)"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z"
                            />
                            <path
                                v-else
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"
                            />
                        </svg>
                        <span class="text-sm font-semibold truncate">{{
                            folder
                        }}</span>
                        <span
                            class="ml-auto text-xs px-1.5 py-0.5 rounded-full"
                            :style="{
                                backgroundColor: isFolderExpanded(folder)
                                    ? colors.primary + '20'
                                    : colors.border,
                                color: isFolderExpanded(folder)
                                    ? colors.primary
                                    : colors.textMuted,
                            }"
                        >
                            {{ Object.values(categories).flat().length }}
                        </span>
                    </button>

                    <!-- Folder Contents -->
                    <div v-show="isFolderExpanded(folder)" class="pl-2">
                        <div
                            v-for="(components, category) in categories"
                            :key="category"
                            class="mb-4 last:mb-0"
                        >
                            <h4
                                class="text-xs font-semibold uppercase tracking-wider mb-2 pl-2"
                                :style="{ color: colors.textMuted }"
                            >
                                {{ category }}
                            </h4>

                            <div class="space-y-2">
                                <button
                                    v-for="component in components"
                                    :key="component.id"
                                    @click="handleAddComponent(component)"
                                    class="w-full text-left p-3 border rounded-lg transition-all group"
                                    :style="{
                                        backgroundColor: colors.bg,
                                        borderColor: colors.border,
                                    }"
                                    @mouseenter="
                                        (e) => {
                                            e.currentTarget.style.borderColor =
                                                colors.primary;
                                            e.currentTarget.style.backgroundColor =
                                                colors.hoverBg;
                                        }
                                    "
                                    @mouseleave="
                                        (e) => {
                                            e.currentTarget.style.borderColor =
                                                colors.border;
                                            e.currentTarget.style.backgroundColor =
                                                colors.bg;
                                        }
                                    "
                                >
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="flex-shrink-0 w-10 h-10 rounded-lg flex items-center justify-center transition-colors"
                                            :style="{
                                                backgroundColor:
                                                    component.is_layout
                                                        ? colors.layoutBg
                                                        : colors.primaryBg,
                                            }"
                                        >
                                            <!-- Layout icon -->
                                            <svg
                                                v-if="component.is_layout"
                                                class="w-6 h-6"
                                                :style="{
                                                    color: isDarkMode
                                                        ? '#93c5fd'
                                                        : '#3b82f6',
                                                }"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"
                                                />
                                            </svg>
                                            <!-- Regular component icon -->
                                            <svg
                                                v-else
                                                class="w-6 h-6"
                                                :style="{
                                                    color: colors.primary,
                                                }"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6"
                                                />
                                            </svg>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div
                                                class="flex items-center gap-1.5"
                                            >
                                                <p
                                                    class="text-sm font-medium truncate"
                                                    :style="{
                                                        color: colors.text,
                                                    }"
                                                >
                                                    {{ component.name }}
                                                </p>
                                                <span
                                                    v-if="component.is_layout"
                                                    class="text-xs px-1.5 py-0.5 rounded-full flex-shrink-0"
                                                    :style="{
                                                        backgroundColor:
                                                            isDarkMode
                                                                ? 'rgba(59, 130, 246, 0.15)'
                                                                : 'rgba(59, 130, 246, 0.1)',
                                                        color: isDarkMode
                                                            ? '#93c5fd'
                                                            : '#3b82f6',
                                                    }"
                                                >
                                                    Layout
                                                </span>
                                            </div>
                                            <p
                                                class="text-xs truncate"
                                                :style="{
                                                    color: colors.textMuted,
                                                }"
                                            >
                                                {{ component.component_name }}
                                            </p>
                                        </div>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
