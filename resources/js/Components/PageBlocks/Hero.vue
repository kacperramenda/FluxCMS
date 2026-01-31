<!--
component_name: "Hero"
category: "Sekcje powitalne"
-->
<script setup>
import { Link } from "@inertiajs/vue3";
import { computed } from "vue";

const props = defineProps({
    label: String,
    title: String,
    subtitle: String,
    ctaText: String,
    ctaLink: String,
    ctaSecondaryText: String,
    ctaSecondaryLink: String,
    backgroundImage: String,
    overlayOpacity: { type: String, default: "0.5" },
    alignment: { type: String, default: "left" },
});

const alignmentClass = computed(
    () =>
        ({
            left: "text-left items-start",
            center: "text-center items-center mx-auto",
            right: "text-right items-end ml-auto",
        })[props.alignment] || "text-left items-start",
);
</script>

<template>
    <section class="relative min-h-[70vh] flex items-center overflow-hidden">
        <div v-if="backgroundImage" class="absolute inset-0 z-0">
            <img
                :src="'/storage/' + backgroundImage"
                class="w-full h-full object-cover"
                alt=""
            />
            <div
                class="absolute inset-0 bg-black"
                :style="{ opacity: overlayOpacity }"
            ></div>
        </div>

        <div class="container mx-auto relative z-10 px-6">
            <div :class="['flex flex-col max-w-3xl w-full', alignmentClass]">
                <span
                    v-if="label"
                    class="uppercase tracking-widest text-sm font-bold mb-4 opacity-80"
                >
                    {{ label }}
                </span>
                <h1
                    v-if="title"
                    class="text-4xl md:text-6xl font-black tracking-tighter mb-6 leading-tight"
                >
                    {{ title }}
                </h1>
                <p
                    v-if="subtitle"
                    class="text-lg md:text-xl mb-10 opacity-90 leading-relaxed"
                >
                    {{ subtitle }}
                </p>

                <div
                    v-if="ctaText || ctaSecondaryText"
                    class="flex flex-wrap gap-4"
                >
                    <Link
                        v-if="ctaText"
                        :href="ctaLink || '#'"
                        class="px-8 py-4 bg-white text-zinc-900 font-bold rounded-lg hover:bg-zinc-100 transition-colors shadow-lg"
                    >
                        {{ ctaText }}
                    </Link>
                    <Link
                        v-if="ctaSecondaryText"
                        :href="ctaSecondaryLink || '#'"
                        class="px-8 py-4 border-2 border-white text-white font-bold rounded-lg hover:bg-white hover:text-zinc-900 transition-colors"
                    >
                        {{ ctaSecondaryText }}
                    </Link>
                </div>
            </div>
        </div>
    </section>
</template>
