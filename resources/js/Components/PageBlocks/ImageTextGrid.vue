<!--
component_name: "ImageTextGrid"
category: "content"
-->
<script setup>
const props = defineProps({
    title: String,
    subtitle: String,
    content: String,
    image: String,
    imagePosition: { type: String, default: "right" }, // 'left' or 'right'
});
</script>

<template>
    <section class="py-16 md:py-24">
        <div
            class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center"
            :class="{ 'md:flex-row-reverse': imagePosition === 'left' }"
        >
            <div :class="{ 'md:order-2': imagePosition === 'left' }">
                <img
                    v-if="image"
                    :src="'/storage/' + image"
                    alt=""
                    class="w-full rounded-2xl shadow-lg object-cover aspect-[4/3]"
                />
            </div>

            <div :class="{ 'md:order-1': imagePosition === 'left' }">
                <p
                    v-if="subtitle"
                    class="text-sm font-medium text-zinc-500 uppercase tracking-wide mb-3"
                >
                    {{ subtitle }}
                </p>
                <h2
                    v-if="title"
                    class="text-3xl md:text-4xl font-bold text-zinc-900 mb-6"
                >
                    {{ title }}
                </h2>
                <div
                    v-if="content"
                    v-html="content"
                    class="prose prose-lg max-w-none text-zinc-700"
                ></div>
            </div>
        </div>
    </section>
</template>
