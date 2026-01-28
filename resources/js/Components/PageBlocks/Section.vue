<script setup>
const props = defineProps({
    title: String,
    subtitle: String,
    content: String,
});
</script>

<template>
    <section class="container mx-auto md:my-32 my-16 flex flex-col gap-6">
        <div class="flex flex-col">
            <p class="text-sm font-light text-neutral-600">{{ subtitle }}</p>
            <h2 class="text-4xl font-bold">{{ title }}</h2>
        </div>
        <div v-html="content" class="flex flex-col gap-4"></div>
    </section>
</template>
