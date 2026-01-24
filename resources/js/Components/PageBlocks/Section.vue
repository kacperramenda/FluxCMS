<script setup>
const props = defineProps({
    title: String,
    subtitle: String,
    content: String,
});
console.log(props);
</script>

<template>
    <section class="container mx-auto py-16 flex flex-col gap-6">
        <div class="flex flex-col gap-2">
            <h2 class="text-4xl font-bold">{{ title }}</h2>
            <p class="text-xl">{{ subtitle }}</p>
        </div>
        <div v-html="content"></div>
    </section>
</template>
