<script setup>
import { Head } from "@inertiajs/vue3";
import MainLayout from "@/Layouts/MainLayout.vue";
import BlockWrapper from "@/Components/BlockWrapper.vue";

const props = defineProps({
    post: Object,
});

// Automatyczne mapowanie Twoich komponentów (tak jak w PageTemplate)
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

defineOptions({ layout: MainLayout });

const formatDate = (date) => {
    return new Date(date).toLocaleDateString("pl-PL", {
        year: "numeric",
        month: "long",
        day: "numeric",
    });
};
</script>

<template>
    <Head>
        <title>{{ post.seo_title || post.title }}</title>
        <meta name="description" :content="post.seo_description" />
    </Head>
    <div class="flex-1 flex flex-col">
        <template v-for="(block, index) in post.content" :key="index">
            <div
                v-if="block.type === 'custom_code'"
                v-html="block.data.code"
                class="max-w-4xl mx-auto px-6"
            ></div>

            <BlockWrapper
                v-else-if="
                    block.type === 'component' &&
                    (blockComponents[block.data.component_name] ||
                        blockComponents[
                            block.data.component_name?.toLowerCase()
                        ])
                "
                :block-data="block.data"
            >
                <component
                    :is="
                        blockComponents[block.data.component_name] ||
                        blockComponents[
                            block.data.component_name?.toLowerCase()
                        ]
                    "
                    v-bind="block.data.fields_data"
                    :component-id="block.data.component_id"
                />
            </BlockWrapper>
        </template>
    </div>
</template>
