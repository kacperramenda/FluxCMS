<script setup>
import { ref, computed } from "vue";

const props = defineProps({
    availableComponents: Array,
    pageContent: Array,
    selectedIndex: Number,
    isDarkMode: Boolean,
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
]);

const searchQuery = ref("");
const activeTab = ref("blocks");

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

const isTemplateBlock = (block) => {
    return block.data?.is_template_block === true;
};

const handleDeleteBlock = (index, event) => {
    event.stopPropagation();
    const block = props.pageContent[index];
    if (isTemplateBlock(block)) {
        alert("Nie można usunąć bloku z szablonu");
        return;
    }
    if (confirm("Czy na pewno chcesz usunąć ten blok?")) {
        emit("delete-block", index);
    }
};

const handleMoveUp = (index, event) => {
    event.stopPropagation();
    const block = props.pageContent[index];
    if (isTemplateBlock(block)) {
        alert("Nie można przesuwać bloków z szablonu");
        return;
    }
    if (index > 0) {
        emit("move-block", index, index - 1);
    }
};

const handleMoveDown = (index, event) => {
    event.stopPropagation();
    const block = props.pageContent[index];
    if (isTemplateBlock(block)) {
        alert("Nie można przesuwać bloków z szablonu");
        return;
    }
    if (index < props.pageContent.length - 1) {
        emit("move-block", index, index + 1);
    }
};

const getComponentName = (block) => {
    if (block.type === "component" && block.data?.component_id) {
        // Find the component in availableComponents to get the Polish name
        const component = props.availableComponents?.find(
            (c) => c.id === block.data.component_id,
        );
        return component?.name || block.data.component_name || "Component";
    }
    return block.type;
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

                <div class="space-y-2">
                    <div
                        v-for="(block, index) in pageContent"
                        :key="block.data?.uuid || index"
                        @click="handleSelectBlock(index)"
                        class="group relative p-3 rounded-lg border cursor-pointer transition-all"
                        :class="{
                            'ring-2 ring-yellow-500/20':
                                isBlockLocked && isBlockLocked(index),
                            'ring-2 ring-blue-500/20':
                                block?.data?.component_name === 'PageContent',
                        }"
                        :style="{
                            backgroundColor:
                                selectedIndex === index
                                    ? colors.selectedBg
                                    : isBlockLocked && isBlockLocked(index)
                                      ? isDarkMode
                                          ? 'rgba(234, 179, 8, 0.05)'
                                          : 'rgba(234, 179, 8, 0.03)'
                                      : block?.data?.component_name ===
                                          'PageContent'
                                        ? isDarkMode
                                            ? 'rgba(59, 130, 246, 0.05)'
                                            : 'rgba(59, 130, 246, 0.03)'
                                        : colors.bg,
                            borderColor:
                                selectedIndex === index
                                    ? colors.selectedBorder
                                    : isBlockLocked && isBlockLocked(index)
                                      ? 'rgba(234, 179, 8, 0.3)'
                                      : block?.data?.component_name ===
                                          'PageContent'
                                        ? 'rgba(59, 130, 246, 0.3)'
                                        : colors.border,
                        }"
                        @mouseenter="
                            (e) => {
                                if (selectedIndex !== index) {
                                    const isLocked =
                                        isBlockLocked && isBlockLocked(index);
                                    const isContent =
                                        block?.data?.component_name ===
                                        'PageContent';
                                    e.currentTarget.style.backgroundColor =
                                        isLocked
                                            ? isDarkMode
                                                ? 'rgba(234, 179, 8, 0.08)'
                                                : 'rgba(234, 179, 8, 0.06)'
                                            : isContent
                                              ? isDarkMode
                                                  ? 'rgba(59, 130, 246, 0.08)'
                                                  : 'rgba(59, 130, 246, 0.06)'
                                              : colors.hoverBg;
                                }
                            }
                        "
                        @mouseleave="
                            (e) => {
                                if (selectedIndex !== index) {
                                    const isLocked =
                                        isBlockLocked && isBlockLocked(index);
                                    const isContent =
                                        block?.data?.component_name ===
                                        'PageContent';
                                    e.currentTarget.style.backgroundColor =
                                        isLocked
                                            ? isDarkMode
                                                ? 'rgba(234, 179, 8, 0.05)'
                                                : 'rgba(234, 179, 8, 0.03)'
                                            : isContent
                                              ? isDarkMode
                                                  ? 'rgba(59, 130, 246, 0.05)'
                                                  : 'rgba(59, 130, 246, 0.03)'
                                              : colors.bg;
                                }
                            }
                        "
                    >
                        <div class="flex items-start justify-between">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <!-- Component Name -->
                                    <p
                                        class="text-sm font-medium truncate"
                                        :style="{ color: colors.text }"
                                    >
                                        {{ getComponentName(block) }}
                                    </p>

                                    <!-- Template Block Badge -->
                                    <span
                                        v-if="isTemplateBlock(block)"
                                        class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-xs font-medium"
                                        style="
                                            background-color: rgba(
                                                139,
                                                92,
                                                246,
                                                0.1
                                            );
                                            color: #8b5cf6;
                                            border: 1px solid
                                                rgba(139, 92, 246, 0.3);
                                        "
                                        title="Blok z szablonu - nie można edytować, usunąć ani przesunąć"
                                    >
                                        <svg
                                            class="w-3 h-3"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                            />
                                        </svg>
                                        <span class="hidden sm:inline"
                                            >Szablon</span
                                        >
                                    </span>

                                    <!-- Locked Block Badge -->
                                    <span
                                        v-else-if="
                                            isBlockLocked &&
                                            isBlockLocked(index)
                                        "
                                        class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-xs font-medium"
                                        style="
                                            background-color: rgba(
                                                234,
                                                179,
                                                8,
                                                0.1
                                            );
                                            color: #eab308;
                                            border: 1px solid
                                                rgba(234, 179, 8, 0.3);
                                        "
                                        title="Sekcja zablokowana szablonem - nie można usunąć ani przesunąć"
                                    >
                                        <svg
                                            class="w-3 h-3"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                                            />
                                        </svg>
                                        <span class="hidden sm:inline"
                                            >Szablon</span
                                        >
                                    </span>

                                    <!-- PageContent Badge -->
                                    <span
                                        v-if="
                                            block?.data?.component_name ===
                                            'PageContent'
                                        "
                                        class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-xs font-medium"
                                        style="
                                            background-color: rgba(
                                                59,
                                                130,
                                                246,
                                                0.1
                                            );
                                            color: #3b82f6;
                                            border: 1px solid
                                                rgba(59, 130, 246, 0.3);
                                        "
                                        title="Obszar treści - dodawaj komponenty tutaj"
                                    >
                                        <svg
                                            class="w-3 h-3"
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
                                        <span class="hidden sm:inline"
                                            >Wstaw tutaj</span
                                        >
                                    </span>
                                </div>
                                <p
                                    class="text-xs mt-0.5"
                                    :style="{ color: colors.textMuted }"
                                >
                                    Blok {{ index + 1 }}
                                    <span
                                        v-if="
                                            isBlockLocked &&
                                            isBlockLocked(index)
                                        "
                                        class="ml-1"
                                        style="color: #eab308"
                                        >• Zablokowany</span
                                    >
                                    <span
                                        v-else-if="
                                            block?.data?.component_name ===
                                            'PageContent'
                                        "
                                        class="ml-1"
                                        style="color: #3b82f6"
                                        >• Obszar wstawiania</span
                                    >
                                </p>
                            </div>

                            <div class="flex items-center gap-1 ml-2">
                                <button
                                    @click="handleMoveUp(index, $event)"
                                    :disabled="
                                        index === 0 ||
                                        isTemplateBlock(block) ||
                                        (isBlockLocked && isBlockLocked(index))
                                    "
                                    class="p-1 disabled:opacity-30 disabled:cursor-not-allowed"
                                    :style="{ color: colors.textMuted }"
                                    :title="
                                        isTemplateBlock(block)
                                            ? 'Blok z szablonu'
                                            : isBlockLocked && isBlockLocked(index)
                                              ? 'Sekcja zablokowana'
                                              : 'Przenieś w górę'
                                    "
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

                                <button
                                    @click="handleMoveDown(index, $event)"
                                    :disabled="
                                        index === pageContent.length - 1 ||
                                        isTemplateBlock(block) ||
                                        (isBlockLocked && isBlockLocked(index))
                                    "
                                    class="p-1 disabled:opacity-30 disabled:cursor-not-allowed"
                                    :style="{ color: colors.textMuted }"
                                    :title="
                                        isTemplateBlock(block)
                                            ? 'Blok z szablonu'
                                            : isBlockLocked && isBlockLocked(index)
                                              ? 'Sekcja zablokowana'
                                              : 'Przenieś w dół'
                                    "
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

                                <button
                                    @click="handleDeleteBlock(index, $event)"
                                    :disabled="
                                        isTemplateBlock(block) ||
                                        (isBlockLocked && isBlockLocked(index))
                                    "
                                    class="p-1 disabled:opacity-30 disabled:cursor-not-allowed"
                                    :style="{ color: colors.textMuted }"
                                    :title="
                                        isTemplateBlock(block)
                                            ? 'Blok z szablonu'
                                            : isBlockLocked && isBlockLocked(index)
                                              ? 'Sekcja zablokowana'
                                              : 'Usuń'
                                    "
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
                    v-for="(components, category) in groupedComponents"
                    :key="category"
                    class="mb-6 last:mb-0"
                >
                    <h4
                        class="text-xs font-semibold uppercase tracking-wider mb-2"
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
                                        backgroundColor: colors.primaryBg,
                                    }"
                                >
                                    <svg
                                        class="w-6 h-6"
                                        :style="{ color: colors.primary }"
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
                                        class="text-sm font-medium"
                                        :style="{ color: colors.text }"
                                    >
                                        {{ component.name }}
                                    </p>
                                    <p
                                        class="text-xs truncate"
                                        :style="{ color: colors.textMuted }"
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
</template>
