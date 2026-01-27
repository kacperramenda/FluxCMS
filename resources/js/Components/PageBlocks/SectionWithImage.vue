<script setup>
import { computed } from "vue";

const props = defineProps({
    title: String,
    subtitle: String,
    content: String,
    img: String,
});

const imageUrl = computed(() => {
    if (!props.img) return "";

    if (props.img.startsWith("https")) return props.img;
    return `/storage/${props.img}`;
});
</script>

<template>
    <section class="container mx-auto py-16 flex gap-16">
        <div class="flex flex-col gap-8 w-1/2">
            <div class="flex flex-col gap-2">
                <h2 class="text-4xl font-bold">{{ title }}</h2>
                <p class="text-xl">{{ subtitle }}</p>
            </div>
            <div v-html="content"></div>
        </div>

        <div class="w-1/2">
            <img :src="imageUrl" alt="" class="w-full h-auto shadow-lg" />
        </div>
    </section>
</template>
