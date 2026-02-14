<script setup>
import { computed } from "vue";
import BlockWrapper from "../BlockWrapper.vue";

const props = defineProps({
    block: Object,
    blockComponents: Object,
    selectedPath: {
        type: Array,
        default: () => [],
    },
    currentPath: {
        type: Array,
        default: () => [],
    },
    colors: Object,
    availableComponents: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(["select-block", "add-child"]);

const isSelected = computed(() => {
    if (!props.selectedPath || !props.currentPath) return false;
    return (
        props.selectedPath.length === props.currentPath.length &&
        props.selectedPath.every((v, i) => v === props.currentPath[i])
    );
});

const isLayout = computed(() => {
    if (!props.block?.data) return false;
    const componentName = props.block.data.component_name;
    if (!componentName) return false;
    // Check availableComponents for is_layout flag
    const comp = props.availableComponents.find(
        (c) =>
            c.component_name === componentName ||
            c.component_name?.toLowerCase() === componentName?.toLowerCase(),
    );
    return comp?.is_layout === true;
});

const resolvedComponent = computed(() => {
    const name = props.block?.data?.component_name;
    if (!name) return null;
    return (
        props.blockComponents[name] ||
        props.blockComponents[name?.toLowerCase()]
    );
});

const children = computed(() => {
    return props.block?.data?.children || [];
});

const handleClick = (e) => {
    e.stopPropagation();
    emit("select-block", [...props.currentPath]);
};

const handleChildSelect = (path) => {
    emit("select-block", path);
};

const handleAddChild = (data) => {
    emit("add-child", data);
};

const handleDropZoneClick = (e) => {
    e.stopPropagation();
    emit("add-child", { parentPath: [...props.currentPath] });
};
</script>

<template>
    <div
        @click="handleClick"
        class="relative cursor-pointer transition-all"
        :style="{
            boxShadow: isSelected
                ? `inset 0 0 0 2px ${colors.primary}`
                : 'none',
        }"
        @mouseenter="
            (e) => {
                if (!isSelected)
                    e.currentTarget.style.boxShadow = `inset 0 0 0 2px ${colors.textMuted}`;
            }
        "
        @mouseleave="
            (e) => {
                if (!isSelected) e.currentTarget.style.boxShadow = 'none';
            }
        "
    >
        <!-- Block Label -->
        <div
            v-if="isSelected"
            class="absolute top-0 left-0 text-white text-xs px-2 py-1 rounded-br z-10"
            :style="{ backgroundColor: colors.primary }"
        >
            {{
                block.data?.display_name ||
                block.data?.component_name ||
                block.type
            }}
        </div>

        <!-- Custom Code Block -->
        <div v-if="block.type === 'custom_code'" v-html="block.data.code"></div>

        <!-- Layout Component with children slot -->
        <BlockWrapper
            v-else-if="isLayout && resolvedComponent"
            :block-data="block.data"
        >
            <component
                :is="resolvedComponent"
                v-bind="block.data.fields_data || {}"
            >
                <!-- Render children inside the layout's slot -->
                <div
                    v-for="(child, childIndex) in children"
                    :key="child.data?.uuid || childIndex"
                    style="flex: 1 1 0%; min-width: 0"
                >
                    <RecursiveBlock
                        :block="child"
                        :block-components="blockComponents"
                        :selected-path="selectedPath"
                        :current-path="[...currentPath, childIndex]"
                        :colors="colors"
                        :available-components="availableComponents"
                        @select-block="handleChildSelect"
                        @add-child="handleAddChild"
                    />
                </div>

                <!-- Add element drop zone (only in empty containers) -->
                <div
                    v-if="children.length === 0"
                    @click.stop="handleDropZoneClick"
                    class="w-full border-2 border-dashed rounded-lg flex items-center justify-center transition-colors cursor-pointer hover:border-green-400 hover:bg-green-50/50"
                    :style="{
                        borderColor: '#d1d5db',
                        minHeight: '60px',
                        padding: '1.5rem 0',
                        flex: '1 1 0%',
                    }"
                >
                    <div class="flex items-center gap-2 text-gray-400">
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
                        <span class="text-xs">Dodaj element</span>
                    </div>
                </div>
            </component>
        </BlockWrapper>

        <!-- Regular Component Block -->
        <BlockWrapper v-else-if="resolvedComponent" :block-data="block.data">
            <component
                :is="resolvedComponent"
                v-bind="block.data.fields_data || {}"
            />
        </BlockWrapper>

        <!-- Unknown Block -->
        <div v-else class="p-8 bg-gray-50 text-gray-500 text-center">
            <svg
                class="mx-auto h-8 w-8 mb-2"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
                />
            </svg>
            <p class="text-sm">Component not found:</p>
            <p class="text-xs text-gray-400 mt-1">
                {{ block.data?.component_name || block.type }}
            </p>
        </div>
    </div>
</template>
