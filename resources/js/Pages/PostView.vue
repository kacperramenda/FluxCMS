<script setup>
import { Head } from "@inertiajs/vue3";
import MainLayout from "@/Layouts/MainLayout.vue";
import BlockWrapper from "@/Components/BlockWrapper.vue";
import FrontendBlock from "@/Components/FrontendBlock.vue";

const props = defineProps({
    post: Object,
});

// Automatyczne mapowanie Twoich komponentów (tak jak w PageTemplate)
const pageBlockModules = import.meta.glob(
    ["../Components/PageBlocks/**/*.vue"],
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
            <FrontendBlock :block="block" :block-components="blockComponents" />
        </template>
    </div>
</template>
