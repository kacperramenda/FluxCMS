<script setup>
import { computed } from "vue";

const props = defineProps({
    block: Object,
    path: Array,
    depth: {
        type: Number,
        default: 0,
    },
    selectedPath: Array,
    colors: Object,
    availableComponents: Array,
    pageContent: Array,
    isDarkMode: Boolean,
    isBlockLocked: Function,
    siblingsCount: Number,
    expandedBlocks: Object,
});

const emit = defineEmits([
    "select",
    "delete",
    "move-up",
    "move-down",
    "toggle-expand",
    "extract",
    "move-into",
    "add-child",
]);

const pathKey = computed(() => props.path.join("-"));

const isSelected = computed(() => {
    if (!props.selectedPath || !props.path) return false;
    return (
        props.selectedPath.length === props.path.length &&
        props.selectedPath.every((v, i) => v === props.path[i])
    );
});

const isLayout = computed(() => {
    if (!props.block?.data?.component_name) return false;
    const comp = props.availableComponents?.find(
        (c) =>
            c.component_name === props.block.data.component_name ||
            c.component_name?.toLowerCase() ===
                props.block.data.component_name?.toLowerCase(),
    );
    return comp?.is_layout === true;
});

const isExpanded = computed(() => {
    if (!isLayout.value) return false;
    return props.expandedBlocks[pathKey.value] !== false;
});

const children = computed(() => {
    return props.block?.data?.children || [];
});

const isTemplateBlock = computed(() => {
    return props.block?.data?.is_template_block === true;
});

const currentIndex = computed(() => props.path[props.path.length - 1]);

// True if this block is nested inside a layout (can be extracted)
const isNested = computed(() => props.depth > 0);

// Check if the previous sibling is a layout (can move into it with → arrow)
const aboveLayoutPath = computed(() => {
    if (currentIndex.value <= 0) return null;
    const siblingIndex = currentIndex.value - 1;
    const siblingPath = [...props.path.slice(0, -1), siblingIndex];
    const sibling = getBlockAtPathLocal(siblingPath);
    if (sibling && isLayoutBlock(sibling)) return siblingPath;
    return null;
});

function getBlockAtPathLocal(path) {
    if (!props.pageContent || !path || path.length === 0) return null;
    let current = props.pageContent[path[0]];
    for (let i = 1; i < path.length; i++) {
        if (!current?.data?.children) return null;
        current = current.data.children[path[i]];
    }
    return current || null;
}

function isLayoutBlock(block) {
    if (!block?.data?.component_name) return false;
    const comp = props.availableComponents?.find(
        (c) =>
            c.component_name === block.data.component_name ||
            c.component_name?.toLowerCase() ===
                block.data.component_name?.toLowerCase(),
    );
    return comp?.is_layout === true;
}

const getComponentName = () => {
    if (props.block.type === "component" && props.block.data?.component_id) {
        const component = props.availableComponents?.find(
            (c) => c.id === props.block.data.component_id,
        );
        return (
            component?.name ||
            props.block.data.display_name ||
            props.block.data.component_name ||
            "Component"
        );
    }
    return props.block.data?.display_name || props.block.type;
};
</script>

<template>
    <div>
        <div
            @click="$emit('select', path)"
            class="group relative p-2.5 rounded-lg border cursor-pointer transition-all"
            :style="{
                backgroundColor: isSelected
                    ? colors.selectedBg
                    : isLayout
                      ? isDarkMode
                          ? 'rgba(59, 130, 246, 0.05)'
                          : 'rgba(59, 130, 246, 0.02)'
                      : colors.bg,
                borderColor: isSelected
                    ? colors.selectedBorder
                    : isLayout
                      ? isDarkMode
                          ? 'rgba(59, 130, 246, 0.3)'
                          : 'rgba(147, 197, 253, 0.5)'
                      : colors.border,
                marginLeft: depth > 0 ? `${depth * 16}px` : '0',
            }"
            @mouseenter="
                (e) => {
                    if (!isSelected)
                        e.currentTarget.style.backgroundColor = colors.hoverBg;
                }
            "
            @mouseleave="
                (e) => {
                    if (!isSelected)
                        e.currentTarget.style.backgroundColor = isLayout
                            ? isDarkMode
                                ? 'rgba(59, 130, 246, 0.05)'
                                : 'rgba(59, 130, 246, 0.02)'
                            : colors.bg;
                }
            "
        >
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 flex-1 min-w-0">
                    <!-- Expand/Collapse toggle for layouts -->
                    <button
                        v-if="isLayout"
                        @click.stop="$emit('toggle-expand', pathKey)"
                        class="flex-shrink-0 p-0.5 rounded"
                        :style="{ color: colors.textMuted }"
                    >
                        <svg
                            class="w-3.5 h-3.5 transition-transform"
                            :style="{
                                transform: isExpanded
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
                    </button>

                    <!-- Layout icon -->
                    <svg
                        v-if="isLayout"
                        class="w-4 h-4 flex-shrink-0"
                        :style="{ color: isDarkMode ? '#93c5fd' : '#3b82f6' }"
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

                    <!-- Block icon (non-layout) -->
                    <svg
                        v-else
                        class="w-4 h-4 flex-shrink-0"
                        :style="{ color: colors.textMuted }"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
                        />
                    </svg>

                    <p
                        class="text-sm font-medium truncate"
                        :style="{ color: colors.text }"
                    >
                        {{ getComponentName() }}
                    </p>

                    <!-- Template badge -->
                    <span
                        v-if="isTemplateBlock"
                        class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium flex-shrink-0"
                        style="
                            background-color: rgba(139, 92, 246, 0.1);
                            color: #8b5cf6;
                            border: 1px solid rgba(139, 92, 246, 0.3);
                        "
                    >
                        Szablon
                    </span>

                    <!-- Layout child count -->
                    <span
                        v-if="isLayout"
                        class="text-xs px-1.5 py-0.5 rounded-full flex-shrink-0"
                        :style="{
                            backgroundColor: isDarkMode
                                ? 'rgba(59, 130, 246, 0.15)'
                                : 'rgba(59, 130, 246, 0.1)',
                            color: isDarkMode ? '#93c5fd' : '#3b82f6',
                        }"
                    >
                        {{ children.length }}
                    </span>
                </div>

                <div
                    class="flex items-center gap-0.5 ml-2 opacity-0 group-hover:opacity-100 transition-opacity"
                >
                    <!-- Move up -->
                    <button
                        @click.stop="$emit('move-up', path)"
                        :disabled="currentIndex === 0"
                        class="p-1 disabled:opacity-30 disabled:cursor-not-allowed"
                        :style="{ color: colors.textMuted }"
                        title="Przenieś w górę"
                    >
                        <svg
                            class="w-3.5 h-3.5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M5 15l7-7 7 7"
                            />
                        </svg>
                    </button>

                    <!-- Move down -->
                    <button
                        @click.stop="$emit('move-down', path)"
                        :disabled="currentIndex === siblingsCount - 1"
                        class="p-1 disabled:opacity-30 disabled:cursor-not-allowed"
                        :style="{ color: colors.textMuted }"
                        title="Przenieś w dół"
                    >
                        <svg
                            class="w-3.5 h-3.5"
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

                    <!-- ← Extract from container (only nested blocks) -->
                    <button
                        v-if="isNested"
                        @click.stop="$emit('extract', path)"
                        class="p-1"
                        :style="{ color: isDarkMode ? '#fbbf24' : '#d97706' }"
                        title="Wyciągnij z kontenera (←)"
                    >
                        <svg
                            class="w-3.5 h-3.5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M7 16l-4-4m0 0l4-4m-4 4h18"
                            />
                        </svg>
                    </button>

                    <!-- → Move into layout above (right arrow) -->
                    <button
                        v-if="aboveLayoutPath"
                        @click.stop="$emit('move-into', path, aboveLayoutPath)"
                        class="p-1"
                        :style="{ color: isDarkMode ? '#93c5fd' : '#3b82f6' }"
                        title="Włóż do kontenera powyżej (→)"
                    >
                        <svg
                            class="w-3.5 h-3.5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3"
                            />
                        </svg>
                    </button>

                    <!-- Add child (only for layouts) -->
                    <button
                        v-if="isLayout"
                        @click.stop="$emit('add-child', path)"
                        class="p-1"
                        :style="{ color: isDarkMode ? '#4ade80' : '#16a34a' }"
                        title="Dodaj element do kontenera"
                    >
                        <svg
                            class="w-3.5 h-3.5"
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
                    </button>

                    <!-- Delete -->
                    <button
                        @click.stop="$emit('delete', path)"
                        :disabled="isTemplateBlock"
                        class="p-1 disabled:opacity-30 disabled:cursor-not-allowed"
                        :style="{ color: colors.textMuted }"
                        title="Usuń"
                    >
                        <svg
                            class="w-3.5 h-3.5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                            />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Children (recursive) -->
        <div
            v-if="isLayout && isExpanded && children.length > 0"
            class="mt-1 space-y-1"
        >
            <BlockTreeItem
                v-for="(child, childIndex) in children"
                :key="child.data?.uuid || childIndex"
                :block="child"
                :path="[...path, childIndex]"
                :depth="depth + 1"
                :selected-path="selectedPath"
                :colors="colors"
                :available-components="availableComponents"
                :is-dark-mode="isDarkMode"
                :is-block-locked="isBlockLocked"
                :siblings-count="children.length"
                :expanded-blocks="expandedBlocks"
                :page-content="pageContent"
                @select="$emit('select', $event)"
                @delete="(...args) => $emit('delete', ...args)"
                @move-up="(...args) => $emit('move-up', ...args)"
                @move-down="(...args) => $emit('move-down', ...args)"
                @toggle-expand="$emit('toggle-expand', $event)"
                @extract="$emit('extract', $event)"
                @move-into="(...args) => $emit('move-into', ...args)"
                @add-child="$emit('add-child', $event)"
            />
        </div>

        <!-- Empty layout indicator -->
        <div
            v-if="isLayout && isExpanded && children.length === 0"
            class="text-xs py-2 text-center rounded"
            :style="{
                marginLeft: `${(depth + 1) * 16}px`,
                color: colors.textLight,
            }"
        >
            Pusty kontener
        </div>
    </div>
</template>
