<script setup>
import { computed } from "vue";

const props = defineProps({
    blockData: {
        type: Object,
        default: () => ({}),
    },
});

// Helper function to get fields data (handles both old and new format)
const getFieldsData = (data) => {
    // Check if fields_data exists AND is not empty (object or array with items)
    const hasFieldsData =
        data.fields_data &&
        typeof data.fields_data === "object" &&
        (Array.isArray(data.fields_data)
            ? data.fields_data.length > 0
            : Object.keys(data.fields_data).length > 0);

    return hasFieldsData ? data.fields_data : data;
};

const sectionStyle = computed(() => {
    const data = props.blockData || {};
    const fieldsData = getFieldsData(data);
    const style = {};

    // Margins
    if (fieldsData.marginTop) style.marginTop = fieldsData.marginTop;
    if (fieldsData.marginBottom) style.marginBottom = fieldsData.marginBottom;
    if (fieldsData.marginLeft) style.marginLeft = fieldsData.marginLeft;
    if (fieldsData.marginRight) style.marginRight = fieldsData.marginRight;

    // Padding
    if (fieldsData.paddingTop) style.paddingTop = fieldsData.paddingTop;
    if (fieldsData.paddingBottom)
        style.paddingBottom = fieldsData.paddingBottom;
    if (fieldsData.paddingLeft) style.paddingLeft = fieldsData.paddingLeft;
    if (fieldsData.paddingRight) style.paddingRight = fieldsData.paddingRight;

    // Max width
    if (fieldsData.maxWidth) style.maxWidth = fieldsData.maxWidth;

    // Border radius
    if (fieldsData.borderRadius) style.borderRadius = fieldsData.borderRadius;

    // Colors
    if (fieldsData.text_color) style.color = fieldsData.text_color;
    if (fieldsData.background_color)
        style.backgroundColor = fieldsData.background_color;

    // Background image
    if (fieldsData.background_image) {
        style.backgroundImage = `url('${fieldsData.background_image}')`;
        style.backgroundSize = "cover";
        style.backgroundPosition = "center";
        style.backgroundRepeat = "no-repeat";
    }

    return style;
});

const containerClass = computed(() => {
    const data = props.blockData || {};
    const fieldsData = getFieldsData(data);
    const isContainer =
        fieldsData.is_container === true ||
        fieldsData.is_container === "true" ||
        fieldsData.is_container === 1;

    return isContainer ? "container mx-auto px-4 sm:px-6 lg:px-8" : "w-full";
});

const sectionClass = computed(() => {
    const data = props.blockData || {};
    const fieldsData = getFieldsData(data);
    const classes = ["relative"];

    if (fieldsData.shadow) {
        classes.push(fieldsData.shadow);
    }

    // Check if this is a Footer component and add mt-auto to push it to bottom
    const componentName = data.component_name || "";
    if (componentName.toLowerCase() === "footer") {
        classes.push("mt-auto");
    }

    return classes.join(" ");
});
</script>

<template>
    <section :style="sectionStyle" :class="sectionClass">
        <div :class="containerClass">
            <slot />
        </div>
    </section>
</template>
