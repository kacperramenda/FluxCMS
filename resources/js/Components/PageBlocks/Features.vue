<!--
component_name: "Features"
category: "content"
-->
<script setup>
import { computed } from "vue";

const props = defineProps({
    title: String,
    subtitle: String,
    features: { type: Array, default: () => [] },
});

// Parse features if it's a string (from rich_text field)
const parsedFeatures = computed(() => {
    if (typeof props.features === "string") {
        try {
            return JSON.parse(props.features);
        } catch {
            return [];
        }
    }
    return props.features || [];
});
</script>

<template>
    <section class="py-16 md:py-24">
        <div class="text-center mb-12">
            <p
                v-if="subtitle"
                class="text-sm font-medium text-zinc-500 uppercase tracking-wide mb-3"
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

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div
                v-for="(feature, index) in parsedFeatures"
                :key="index"
                class="flex flex-col items-start p-6 rounded-xl border border-zinc-200 hover:border-zinc-300 hover:shadow-lg transition-all duration-300"
            >
                <div
                    class="w-12 h-12 rounded-lg bg-zinc-900 text-white flex items-center justify-center mb-4 text-xl font-bold"
                >
                    {{ index + 1 }}
                </div>
                <h3 class="text-xl font-bold text-zinc-900 mb-2">
                    {{ feature.title }}
                </h3>
                <p class="text-zinc-600 leading-relaxed">
                    {{ feature.description }}
                </p>
            </div>
        </div>
    </section>
</template>
