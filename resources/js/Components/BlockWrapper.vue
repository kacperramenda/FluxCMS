<script setup>
import { computed } from "vue";

const props = defineProps({
    blockData: Object,
});

const wrapperStyle = computed(() => {
    const data = props.blockData?.fields_data || {};
    const style = {};

    // Text color
    if (data.text_color) {
        style.color = data.text_color;
    }

    // Background color
    if (data.background_color) {
        style.backgroundColor = data.background_color;
    }

    // Background image
    if (data.background_image) {
        const bgImage = data.background_image.startsWith("http")
            ? data.background_image
            : `/storage/${data.background_image}`;
        style.backgroundImage = `url('${bgImage}')`;
        style.backgroundSize = "cover";
        style.backgroundPosition = "center";
    }

    // Padding
    if (data.paddingTop) style.paddingTop = data.paddingTop;
    if (data.paddingRight) style.paddingRight = data.paddingRight;
    if (data.paddingBottom) style.paddingBottom = data.paddingBottom;
    if (data.paddingLeft) style.paddingLeft = data.paddingLeft;

    // Margin
    if (data.marginTop) style.marginTop = data.marginTop;
    if (data.marginRight) style.marginRight = data.marginRight;
    if (data.marginBottom) style.marginBottom = data.marginBottom;
    if (data.marginLeft) style.marginLeft = data.marginLeft;

    return style;
});

const wrapperClass = computed(() => {
    const data = props.blockData?.fields_data || {};
    return data.is_container ? "container mx-auto" : "";
});
</script>

<template>
    <div :style="wrapperStyle" :class="wrapperClass">
        <slot />
    </div>
</template>
