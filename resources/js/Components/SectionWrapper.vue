<script setup>
import { computed } from "vue";

const props = defineProps({
    is_container: { type: Boolean, default: true },
    text_color: String,
    background_color: String,
    background_image: String,

    marginTop: String,
    marginBottom: String,
    marginLeft: String,
    marginRight: String,
    paddingTop: String,
    paddingBottom: String,
    paddingLeft: String,
    paddingRight: String,

    id: String,
});

const sectionStyle = computed(() => {
    const styles = {
        marginTop: props.marginTop,
        marginBottom: props.marginBottom,
        marginLeft: props.marginLeft,
        marginRight: props.marginRight,
        paddingTop: props.paddingTop,
        paddingBottom: props.paddingBottom,
        paddingLeft: props.paddingLeft,
        paddingRight: props.paddingRight,
        color: props.text_color,
        backgroundColor: props.background_color,
    };

    if (props.background_image) {
        styles.backgroundImage = `url('/storage/${props.background_image}')`;
        styles.backgroundSize = "cover";
        styles.backgroundPosition = "center";
    }

    console.log(props.is_container);

    return styles;
});
</script>

<template>
    <section :id="id" :style="sectionStyle" class="relative w-full">
        <div
            :class="{
                'container mx-auto px-4': is_container,
                'w-full': !is_container,
            }"
        >
            <slot />
        </div>
    </section>
</template>
