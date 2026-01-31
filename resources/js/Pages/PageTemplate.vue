<script setup>
import { Head } from "@inertiajs/vue3";
import MainLayout from "@/Layouts/MainLayout.vue";
import SectionWrapper from "../Components/SectionWrapper.vue";
import BlockWrapper from "../Components/BlockWrapper.vue";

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
defineOptions({ layout: MainLayout });
</script>

<template>
    <Head>
        <title>{{ page.seo_title || page.title }}</title>
    </Head>

    <div class="flux-cms-page max-w-screen overflow-x-hidden">
        <template v-for="(block, index) in page.content" :key="index">
            <div
                v-if="block.type === 'custom_code'"
                v-html="block.data.code"
            ></div>

            <BlockWrapper
                v-else-if="blockComponents[block.data.component_name]"
                :block-data="block"
            >
                <SectionWrapper>
                    <component
                        :is="blockComponents[block.data.component_name]"
                        v-bind="block.data.fields_data"
                        :component-id="block.data.component_id"
                    />
                </SectionWrapper>
            </BlockWrapper>

            <div v-else class="p-4 bg-zinc-100 text-zinc-500 text-sm italic">
                Brak komponentu dla typu:
                {{ block.data.component_name || block.type }}
            </div>
        </template>
    </div>
</template>
