<script setup>
import { Head } from "@inertiajs/vue3";
import MainLayout from "@/Layouts/MainLayout.vue";

const props = defineProps({
    page: Object,
});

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
console.log(props.page.content);
defineOptions({ layout: MainLayout });
</script>

<template>
    <Head>
        <title>{{ page.seo_title || page.title }}</title>
    </Head>

    <div class="flux-cms-page">
        <template v-for="(block, index) in page.content" :key="index">
            <div
                v-if="block.type === 'custom_code'"
                v-html="block.data.code"
            ></div>

            <component
                v-else-if="block.type === 'component'"
                :is="blockComponents[block.data.component_name]"
                v-bind="block.data.fields_data"
                :component-id="block.data.component_id"
            />

            <div v-else class="p-4 bg-zinc-100 text-zinc-500 text-sm italic">
                Brak komponentu dla typu:
                {{ block.data.component_name || block.type }}
            </div>
        </template>
    </div>
</template>
