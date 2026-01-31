<script setup>
import { ref, computed } from "vue";

const props = defineProps({
    availableComponents: Array,
    pageContent: Array,
    selectedIndex: Number,
});

const emit = defineEmits([
    "add-component",
    "select-block",
    "delete-block",
    "move-block",
]);

const searchQuery = ref("");
const activeTab = ref("blocks"); // 'blocks' or 'components'

const filteredComponents = computed(() => {
    if (!searchQuery.value) {
        return props.availableComponents;
    }

    return props.availableComponents.filter((component) =>
        component.name.toLowerCase().includes(searchQuery.value.toLowerCase()),
    );
});

const groupedComponents = computed(() => {
    const groups = {};

    filteredComponents.value.forEach((component) => {
        const category = component.category || "Other";
        if (!groups[category]) {
            groups[category] = [];
        }
        groups[category].push(component);
    });

    return groups;
});

const handleAddComponent = (component) => {
    emit("add-component", component);
};

const handleSelectBlock = (index) => {
    emit("select-block", index);
};

const handleDeleteBlock = (index, event) => {
    event.stopPropagation();
    if (confirm("Are you sure you want to delete this block?")) {
        emit("delete-block", index);
    }
};

const handleMoveUp = (index, event) => {
    event.stopPropagation();
    if (index > 0) {
        emit("move-block", index, index - 1);
    }
};

const handleMoveDown = (index, event) => {
    event.stopPropagation();
    if (index < props.pageContent.length - 1) {
        emit("move-block", index, index + 1);
    }
};

const getComponentName = (block) => {
    if (block.type === "component") {
        return block.data.component_name || "Component";
    }
    return block.type;
};
</script>

<template>
    <div class="w-80 bg-white border-r border-gray-200 flex flex-col">
        <!-- Tabs -->
        <div class="flex border-b border-gray-200">
            <button
                @click="activeTab = 'blocks'"
                :class="[
                    'flex-1 px-4 py-3 text-sm font-medium transition-colors',
                    activeTab === 'blocks'
                        ? 'text-blue-600 border-b-2 border-blue-600'
                        : 'text-gray-500 hover:text-gray-700',
                ]"
            >
                Page Blocks
            </button>
            <button
                @click="activeTab = 'components'"
                :class="[
                    'flex-1 px-4 py-3 text-sm font-medium transition-colors',
                    activeTab === 'components'
                        ? 'text-blue-600 border-b-2 border-blue-600'
                        : 'text-gray-500 hover:text-gray-700',
                ]"
            >
                Add Components
            </button>
        </div>

        <!-- Page Blocks Tab -->
        <div v-show="activeTab === 'blocks'" class="flex-1 overflow-y-auto">
            <div class="p-4">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">
                    Page Structure
                </h3>

                <div
                    v-if="pageContent.length === 0"
                    class="text-center py-8 text-gray-400"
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
                    <p class="text-sm">No blocks yet</p>
                    <p class="text-xs mt-1">Add components to get started</p>
                </div>

                <div class="space-y-2">
                    <div
                        v-for="(block, index) in pageContent"
                        :key="block.data?.uuid || index"
                        @click="handleSelectBlock(index)"
                        :class="[
                            'group relative p-3 rounded-lg border cursor-pointer transition-all',
                            selectedIndex === index
                                ? 'bg-blue-50 border-blue-500 shadow-sm'
                                : 'bg-white border-gray-200 hover:border-gray-300 hover:shadow-sm',
                        ]"
                    >
                        <div class="flex items-start justify-between">
                            <div class="flex-1 min-w-0">
                                <p
                                    class="text-sm font-medium text-gray-900 truncate"
                                >
                                    {{ getComponentName(block) }}
                                </p>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    Block {{ index + 1 }}
                                </p>
                            </div>

                            <div class="flex items-center gap-1 ml-2">
                                <!-- Move Up -->
                                <button
                                    @click="handleMoveUp(index, $event)"
                                    :disabled="index === 0"
                                    class="p-1 text-gray-400 hover:text-gray-600 disabled:opacity-30 disabled:cursor-not-allowed"
                                    title="Move up"
                                >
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
                                            d="M5 15l7-7 7 7"
                                        />
                                    </svg>
                                </button>

                                <!-- Move Down -->
                                <button
                                    @click="handleMoveDown(index, $event)"
                                    :disabled="index === pageContent.length - 1"
                                    class="p-1 text-gray-400 hover:text-gray-600 disabled:opacity-30 disabled:cursor-not-allowed"
                                    title="Move down"
                                >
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
                                            d="M19 9l-7 7-7-7"
                                        />
                                    </svg>
                                </button>

                                <!-- Delete -->
                                <button
                                    @click="handleDeleteBlock(index, $event)"
                                    class="p-1 text-gray-400 hover:text-red-600"
                                    title="Delete"
                                >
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
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                                        />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Components Tab -->
        <div
            v-show="activeTab === 'components'"
            class="flex-1 flex flex-col overflow-hidden"
        >
            <!-- Search -->
            <div class="p-4 border-b border-gray-200">
                <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Search components..."
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
            </div>

            <!-- Components List -->
            <div class="flex-1 overflow-y-auto p-4">
                <div
                    v-for="(components, category) in groupedComponents"
                    :key="category"
                    class="mb-6 last:mb-0"
                >
                    <h4
                        class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2"
                    >
                        {{ category }}
                    </h4>

                    <div class="space-y-2">
                        <button
                            v-for="component in components"
                            :key="component.id"
                            @click="handleAddComponent(component)"
                            class="w-full text-left p-3 bg-white border border-gray-200 rounded-lg hover:border-blue-500 hover:shadow-sm transition-all group"
                        >
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex-shrink-0 w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center group-hover:bg-blue-100 transition-colors"
                                >
                                    <svg
                                        class="w-6 h-6 text-blue-600"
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
                                    <p
                                        class="text-sm font-medium text-gray-900"
                                    >
                                        {{ component.name }}
                                    </p>
                                    <p class="text-xs text-gray-500 truncate">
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
</template>
