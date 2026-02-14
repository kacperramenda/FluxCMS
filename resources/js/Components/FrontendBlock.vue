<script setup>
import { computed } from "vue";
import BlockWrapper from "./BlockWrapper.vue";

const props = defineProps({
    block: Object,
    blockComponents: Object,
});

const resolveComponent = (block) => {
    const name = block?.data?.component_name || block?.type;
    if (!name) return null;
    return (
        props.blockComponents[name] ||
        props.blockComponents[name?.toLowerCase()]
    );
};

const resolveWrapperData = (block) => {
    const name = block?.data?.component_name || block?.type;
    return {
        ...block?.data,
        component_name: name,
    };
};

const resolveComponentProps = (block) => {
    const fieldsData = block?.data?.fields_data;
    if (
        fieldsData &&
        typeof fieldsData === "object" &&
        !Array.isArray(fieldsData) &&
        Object.keys(fieldsData).length > 0
    ) {
        return fieldsData;
    }
    const {
        uuid,
        component_id,
        display_name,
        component_name,
        fields_data: _fd,
        children: _ch,
        ...componentProps
    } = block?.data || {};
    return componentProps;
};

const children = computed(() => {
    return props.block?.data?.children || [];
});

const isLayout = computed(() => {
    return (
        children.value.length > 0 || props.block?.data?.children !== undefined
    );
});

const component = computed(() => resolveComponent(props.block));
</script>

<template>
    <div v-if="block?.type === 'custom_code'" v-html="block.data.code"></div>

    <!-- Layout component with children -->
    <BlockWrapper
        v-else-if="component && isLayout"
        :block-data="resolveWrapperData(block)"
    >
        <component :is="component" v-bind="resolveComponentProps(block)">
            <FrontendBlock
                v-for="(child, childIndex) in children"
                :key="child.data?.uuid || childIndex"
                :block="child"
                :block-components="blockComponents"
            />
        </component>
    </BlockWrapper>

    <!-- Regular component -->
    <BlockWrapper v-else-if="component" :block-data="resolveWrapperData(block)">
        <component :is="component" v-bind="resolveComponentProps(block)" />
    </BlockWrapper>

    <div v-else class="p-4 bg-zinc-100 text-zinc-500 text-sm italic">
        Brak komponentu dla typu:
        {{ block?.data?.component_name || block?.type || "unknown" }}
    </div>
</template>
