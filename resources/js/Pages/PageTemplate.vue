<script setup>
import { Head } from "@inertiajs/vue3";
import MainLayout from "@/Layouts/MainLayout.vue";
import BlockWrapper from "../Components/BlockWrapper.vue";
import { computed } from "vue";

const props = defineProps({
    page: Object,
    content: {
        type: Array,
        default: null,
    },
});

// Use content prop if provided, otherwise fall back to page.content
const pageContent = computed(() => props.content || props.page?.content || []);

const pageBlockModules = import.meta.glob(
    ["../Components/PageBlocks/*.vue", "../Components/PageBlocks2/*.vue"],
    { eager: true },
);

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

// --- Helpery do normalizacji danych bloków ---

// 1. Rozwiąż nazwę i znajdź komponent (obsługuje zarówno type jak i component_name)
const resolveComponent = (block) => {
    const name = block.data?.component_name || block.type;
    if (!name) return null;
    return blockComponents[name] || blockComponents[name.toLowerCase()];
};

// 2. Przygotuj dane dla wrappera (kontener, tło, paddingi)
// Scalamy block.data, ale upewniamy się, że component_name jest ustawiony
const resolveWrapperData = (block) => {
    const name = block.data?.component_name || block.type;
    return {
        ...block.data,
        component_name: name, // Zapewnia, że wrapper wie co renderuje (np. dla klas CSS)
    };
};

// 3. Przygotuj propsy dla samego komponentu
// Priorytet ma fields_data (struktura buildera), fallback do całego data (struktura prosta/sklepowa)
const resolveComponentProps = (block) => {
    const fieldsData = block.data?.fields_data;

    // Jeśli fields_data jest obiektem z polami, użyj go
    if (
        fieldsData &&
        typeof fieldsData === "object" &&
        !Array.isArray(fieldsData) &&
        Object.keys(fieldsData).length > 0
    ) {
        console.log("PageTemplate: Using fields_data");
        return fieldsData;
    }

    // W przeciwnym razie użyj całego block.data (pomijając metadane)
    console.log("PageTemplate: Using block.data directly");
    const {
        uuid,
        component_id,
        display_name,
        component_name,
        fields_data: _fd,
        ...componentProps
    } = block.data || {};
    return componentProps;
};

defineOptions({ layout: MainLayout });
</script>

<template>
    <Head>
        <title>{{ page.seo_title || page.title || page.name }}</title>
        <meta
            v-if="page.seo_description"
            name="description"
            :content="page.seo_description"
        />
        <meta
            v-if="page.og_image"
            property="og:image"
            :content="`${$page.props.appUrl}/storage/${page.og_image}`"
        />
        <meta
            property="og:title"
            :content="page.seo_title || page.title || page.name"
        />
        <meta
            v-if="page.seo_description"
            property="og:description"
            :content="page.seo_description"
        />
    </Head>

    <div
        class="flux-cms-page max-w-screen overflow-x-hidden flex-1 flex flex-col"
    >
        <template v-for="(block, index) in pageContent" :key="index">
            <div
                v-if="block.type === 'custom_code'"
                v-html="block.data.code"
            ></div>

            <BlockWrapper
                v-else-if="resolveComponent(block)"
                :block-data="resolveWrapperData(block)"
            >
                <component
                    :is="resolveComponent(block)"
                    v-bind="resolveComponentProps(block)"
                />
            </BlockWrapper>

            <div v-else class="p-4 bg-zinc-100 text-zinc-500 text-sm italic">
                Brak komponentu dla typu:
                {{ block.data?.component_name || block.type || "unknown" }}
            </div>
        </template>
    </div>
</template>
