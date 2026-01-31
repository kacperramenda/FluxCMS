<!--
component_name: "Stats"
category: "content"
-->
<script setup>
import { computed } from "vue";

const props = defineProps({
    title: String,
    stats: { type: Array, default: () => [] },
});

const parsedStats = computed(() => {
    if (typeof props.stats === "string") {
        try {
            return JSON.parse(props.stats);
        } catch {
            return [];
        }
    }
    return props.stats || [];
});
</script>

<template>
    <section class="py-16 md:py-24 bg-zinc-50">
        <h2
            v-if="title"
            class="text-3xl md:text-4xl font-bold text-zinc-900 text-center mb-12"
        >
            {{ title }}
        </h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div
                v-for="(stat, index) in parsedStats"
                :key="index"
                class="text-center"
            >
                <div class="text-4xl md:text-5xl font-black text-zinc-900 mb-2">
                    {{ stat.value }}
                </div>
                <div class="text-sm md:text-base text-zinc-600 font-medium">
                    {{ stat.label }}
                </div>
            </div>
        </div>
    </section>
</template>
