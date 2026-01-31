<!--
component_name: "CTA"
category: "Wezwanie do działania"
-->
<script setup>
import { Link } from "@inertiajs/vue3";

const props = defineProps({
    title: String,
    description: String,
    buttonText: String,
    buttonLink: String,
    buttonSecondaryText: String,
    buttonSecondaryLink: String,
});
</script>

<template>
    <section class="py-16 md:py-24 bg-zinc-900 text-white rounded-2xl">
        <div class="text-center max-w-3xl mx-auto px-6">
            <h2 v-if="title" class="text-3xl md:text-5xl font-bold mb-6">
                {{ title }}
            </h2>
            <p
                v-if="description"
                class="text-lg md:text-xl text-zinc-300 mb-8 leading-relaxed"
            >
                {{ description }}
            </p>

            <div class="flex flex-wrap gap-4 justify-center">
                <Link
                    v-if="buttonText"
                    :href="buttonLink || '#'"
                    class="px-8 py-4 bg-white text-zinc-900 font-bold rounded-lg hover:bg-zinc-100 transition-colors shadow-lg"
                >
                    {{ buttonText }}
                </Link>
                <Link
                    v-if="buttonSecondaryText"
                    :href="buttonSecondaryLink || '#'"
                    class="px-8 py-4 border-2 border-white text-white font-bold rounded-lg hover:bg-white hover:text-zinc-900 transition-colors"
                >
                    {{ buttonSecondaryText }}
                </Link>
            </div>
        </div>
    </section>
</template>
