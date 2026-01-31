<!-- 
component_name: "Sekcja"
category: "content"
-->
<script setup>
const props = defineProps({
    title: String,
    subtitle: String,
    content: String,
});
</script>

<template>
    <section class="py-16 md:py-24">
        <div class="flex flex-col gap-6">
            <div v-if="title || subtitle" class="flex flex-col gap-2">
                <p
                    v-if="subtitle"
                    class="text-sm font-medium text-zinc-500 uppercase tracking-wide"
                >
                    {{ subtitle }}
                </p>
                <h2
                    v-if="title"
                    class="text-3xl md:text-4xl font-bold text-zinc-900"
                >
                    {{ title }}
                </h2>
            </div>
            <div
                v-if="content"
                v-html="content"
                class="prose prose-lg max-w-none text-zinc-700"
            ></div>
        </div>
    </section>
</template>
