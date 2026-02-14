<script setup>
import { ref, computed } from "vue";
import BlockWrapper from "../BlockWrapper.vue";

const props = defineProps({
    page: Object,
    content: Array,
    selectedIndex: Number,
    isDarkMode: Boolean,
    themeStyles: Object,
});

const emit = defineEmits(["select-block"]);

const scale = ref(100);
const viewMode = ref("desktop"); // desktop, tablet, mobile

const colors = computed(() => ({
    bg: props.isDarkMode ? "#0a0a0a" : "#f9fafb",
    bgPanel: props.isDarkMode ? "#09090b" : "#ffffff",
    border: props.isDarkMode ? "#27272a" : "#e5e7eb",
    text: props.isDarkMode ? "#fafafa" : "#111827",
    textMuted: props.isDarkMode ? "#71717a" : "#6b7280",
    primary: props.isDarkMode ? "#3fb950" : "#16a34a",
    hoverBg: props.isDarkMode ? "#18181b" : "#f3f4f6",
}));

const pageBlockModules = import.meta.glob(["../PageBlocks/**/*.vue"], {
    eager: true,
});

const blockComponents = Object.entries(pageBlockModules).reduce(
    (acc, [path, module]) => {
        const componentName = path.split("/").pop().replace(".vue", "");
        // Store with both original casing and lowercase for case-insensitive lookup
        acc[componentName] = module.default;
        acc[componentName.toLowerCase()] = module.default;
        return acc;
    },
    {},
);

const viewportWidths = {
    desktop: "100%",
    tablet: "768px",
    mobile: "375px",
};

const handleBlockClick = (index) => {
    emit("select-block", index);
};

const zoomIn = () => {
    if (scale.value < 200) {
        scale.value += 10;
    }
};

const zoomOut = () => {
    if (scale.value > 50) {
        scale.value -= 10;
    }
};

const resetZoom = () => {
    scale.value = 100;
};
</script>

<template>
    <div
        class="flex-1 flex flex-col overflow-hidden"
        :style="{ backgroundColor: colors.bg }"
    >
        <!-- Toolbar -->
        <div
            class="border-b px-4 py-2 flex items-center justify-between"
            :style="{
                backgroundColor: colors.bgPanel,
                borderColor: colors.border,
            }"
        >
            <div class="flex items-center gap-2">
                <!-- View Mode Selector -->
                <div
                    class="flex rounded-lg p-1"
                    :style="{ backgroundColor: colors.hoverBg }"
                >
                    <button
                        @click="viewMode = 'desktop'"
                        class="px-3 py-1.5 text-sm rounded transition-colors"
                        :style="{
                            backgroundColor:
                                viewMode === 'desktop'
                                    ? colors.bgPanel
                                    : 'transparent',
                            color:
                                viewMode === 'desktop'
                                    ? colors.text
                                    : colors.textMuted,
                        }"
                        title="Widok desktopowy"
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
                                d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                            />
                        </svg>
                    </button>
                    <button
                        @click="viewMode = 'tablet'"
                        class="px-3 py-1.5 text-sm rounded transition-colors"
                        :style="{
                            backgroundColor:
                                viewMode === 'tablet'
                                    ? colors.bgPanel
                                    : 'transparent',
                            color:
                                viewMode === 'tablet'
                                    ? colors.text
                                    : colors.textMuted,
                        }"
                        title="Widok tabletowy"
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
                                d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"
                            />
                        </svg>
                    </button>
                    <button
                        @click="viewMode = 'mobile'"
                        class="px-3 py-1.5 text-sm rounded transition-colors"
                        :style="{
                            backgroundColor:
                                viewMode === 'mobile'
                                    ? colors.bgPanel
                                    : 'transparent',
                            color:
                                viewMode === 'mobile'
                                    ? colors.text
                                    : colors.textMuted,
                        }"
                        title="Widok mobilny"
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
                                d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"
                            />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Zoom Controls -->
            <div class="flex items-center gap-2">
                <button
                    @click="zoomOut"
                    class="p-1.5 rounded"
                    :style="{ color: colors.textMuted }"
                    @mouseenter="
                        (e) =>
                            (e.currentTarget.style.backgroundColor =
                                colors.hoverBg)
                    "
                    @mouseleave="
                        (e) =>
                            (e.currentTarget.style.backgroundColor =
                                'transparent')
                    "
                    title="Pomniejsz"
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
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM13 10H7"
                        />
                    </svg>
                </button>

                <button
                    @click="resetZoom"
                    class="px-2 py-1 text-xs font-medium rounded min-w-[3rem]"
                    :style="{ color: colors.text }"
                    @mouseenter="
                        (e) =>
                            (e.currentTarget.style.backgroundColor =
                                colors.hoverBg)
                    "
                    @mouseleave="
                        (e) =>
                            (e.currentTarget.style.backgroundColor =
                                'transparent')
                    "
                >
                    {{ scale }}%
                </button>

                <button
                    @click="zoomIn"
                    class="p-1.5 rounded"
                    :style="{ color: colors.textMuted }"
                    @mouseenter="
                        (e) =>
                            (e.currentTarget.style.backgroundColor =
                                colors.hoverBg)
                    "
                    @mouseleave="
                        (e) =>
                            (e.currentTarget.style.backgroundColor =
                                'transparent')
                    "
                    title="Powiększ"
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
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"
                        />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Preview Area -->
        <div class="flex-1 overflow-auto p-8">
            <div class="mx-auto" :style="{ width: viewportWidths[viewMode] }">
                <div
                    class="theme-enabled shadow-lg mx-auto origin-top transition-all duration-200"
                    :style="{
                        transform: `scale(${scale / 100})`,
                        backgroundColor: '#ffffff',
                        ...themeStyles,
                    }"
                >
                    <div class="flux-cms-page">
                        <template
                            v-for="(block, index) in content"
                            :key="block.data?.uuid || index"
                        >
                            <div
                                @click="handleBlockClick(index)"
                                class="relative cursor-pointer transition-all"
                                :style="{
                                    boxShadow:
                                        selectedIndex === index
                                            ? `inset 0 0 0 2px ${colors.primary}`
                                            : 'none',
                                }"
                                @mouseenter="
                                    (e) => {
                                        if (selectedIndex !== index)
                                            e.currentTarget.style.boxShadow = `inset 0 0 0 2px ${colors.textMuted}`;
                                    }
                                "
                                @mouseleave="
                                    (e) => {
                                        if (selectedIndex !== index)
                                            e.currentTarget.style.boxShadow =
                                                'none';
                                    }
                                "
                            >
                                <!-- Block Label -->
                                <div
                                    v-if="selectedIndex === index"
                                    class="absolute top-0 left-0 text-white text-xs px-2 py-1 rounded-br z-10"
                                    :style="{ backgroundColor: colors.primary }"
                                >
                                    {{
                                        block.data?.component_name || block.type
                                    }}
                                </div>

                                <!-- Custom Code Block -->
                                <div
                                    v-if="block.type === 'custom_code'"
                                    v-html="block.data.code"
                                ></div>

                                <!-- Component Block -->
                                <BlockWrapper
                                    v-else-if="
                                        blockComponents[
                                            block.data?.component_name
                                        ] ||
                                        blockComponents[
                                            block.data?.component_name?.toLowerCase()
                                        ]
                                    "
                                    :block-data="block.data"
                                >
                                    <component
                                        :is="
                                            blockComponents[
                                                block.data.component_name
                                            ] ||
                                            blockComponents[
                                                block.data.component_name?.toLowerCase()
                                            ]
                                        "
                                        v-bind="block.data.fields_data || {}"
                                    />
                                </BlockWrapper>

                                <!-- Unknown Block -->
                                <div
                                    v-else
                                    class="p-8 bg-gray-50 text-gray-500 text-center"
                                >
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
                                        {{
                                            block.data?.component_name ||
                                            block.type
                                        }}
                                    </p>
                                </div>
                            </div>
                        </template>

                        <!-- Empty State -->
                        <div
                            v-if="content.length === 0"
                            class="p-16 text-center text-gray-400"
                        >
                            <svg
                                class="mx-auto h-16 w-16 mb-4"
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
                            <p class="text-lg font-medium mb-1">
                                Strona jest pusta
                            </p>
                            <p class="text-sm">
                                Dodaj bloku w panelu edycji, aby zacząć budować
                                swoją stronę.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
