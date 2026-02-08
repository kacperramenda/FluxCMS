<!--
component_name: "CTA"
category: "Wezwanie do działania"
-->
<script setup>
import { Link } from "@inertiajs/vue3";
import { computed } from "vue";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    title: String,
    description: String,
    buttonText: String,
    buttonLink: String,
    buttonSecondaryText: String,
    buttonSecondaryLink: String,
});

const { buttonClasses, headingClasses, getColor } = useTheme();

const primaryButtonStyle = computed(() => ({
    backgroundColor: getColor("primary"),
    color: "#ffffff",
}));

const sectionStyle = computed(() => ({
    paddingTop: "var(--spacing-section)",
    paddingBottom: "var(--spacing-section)",
}));
</script>

<template>
    <section :style="sectionStyle">
        <div class="text-center max-w-3xl mx-auto px-6">
            <h2
                v-if="title"
                class="mb-6"
                :style="{
                    fontFamily: headingClasses.fontFamily,
                    fontWeight: headingClasses.fontWeight,
                    lineHeight: headingClasses.lineHeight,
                    fontSize: 'var(--font-size-h2)',
                }"
            >
                {{ title }}
            </h2>
            <p
                v-if="description"
                class="mb-8 leading-relaxed"
                :style="{ fontSize: 'var(--font-size-large)' }"
            >
                {{ description }}
            </p>

            <div class="flex flex-wrap gap-4 justify-center">
                <Link
                    v-if="buttonText"
                    :href="buttonLink || '#'"
                    :class="buttonClasses"
                    :style="primaryButtonStyle"
                    class="hover:opacity-90 transition-opacity"
                >
                    {{ buttonText }}
                </Link>
                <Link
                    v-if="buttonSecondaryText"
                    :href="buttonSecondaryLink || '#'"
                    :class="buttonClasses"
                    class="border-2 bg-transparent hover:opacity-75 transition-opacity"
                    :style="{
                        borderColor: getColor('primary'),
                        color: getColor('text'),
                    }"
                >
                    {{ buttonSecondaryText }}
                </Link>
            </div>
        </div>
    </section>
</template>
