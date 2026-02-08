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

const pageBlockModules = import.meta.glob("../Components/PageBlocks/*.vue", {
    eager: true,
});

const blockComponents = Object.entries(pageBlockModules).reduce(
    (acc, [path, module]) => {
        const componentName = path.split("/").pop().replace(".vue", "");
        acc[componentName] = module.default;
        return acc;
    },
    {},
);

// Debug: log available components and page content
console.log("Available blockComponents:", Object.keys(blockComponents));
console.log(
    "Page content blocks:",
    pageContent.value.map((b) => ({
        type: b.type,
        hasComponent: !!blockComponents[b.type],
    })),
);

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
            <!-- Handle shop page blocks (direct component format) -->
            <BlockWrapper
                v-if="
                    block.type &&
                    (blockComponents[block.type] ||
                        blockComponents[block.type?.toLowerCase()])
                "
                :block-data="{ ...block.data, component_name: block.type }"
            >
                <component
                    :is="
                        blockComponents[block.type] ||
                        blockComponents[block.type?.toLowerCase()]
                    "
                    v-bind="block.data || {}"
                />
            </BlockWrapper>

            <!-- Handle custom code blocks -->
            <div
                v-else-if="block.type === 'custom_code'"
                v-html="block.data.code"
            ></div>

            <!-- Handle regular page blocks -->
            <BlockWrapper
                v-else-if="
                    block.data &&
                    block.data.component_name &&
                    blockComponents[block.data.component_name]
                "
                :block-data="block.data"
            >
                <component
                    :is="blockComponents[block.data.component_name]"
                    v-bind="block.data.fields_data || {}"
                />
            </BlockWrapper>

            <div v-else class="p-4 bg-zinc-100 text-zinc-500 text-sm italic">
                Brak komponentu dla typu:
                {{ block.data?.component_name || block.type || "unknown" }}
            </div>
        </template>
    </div>
</template>
