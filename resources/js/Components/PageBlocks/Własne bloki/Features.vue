<!--
component_name: "Features"
category: "Treść"
-->
<script setup>
import { computed } from "vue";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    title: String,
    subtitle: String,
    features: { type: Array, default: () => [] },
});

const { headingClasses, getColor, getSpacing } = useTheme();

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

const sectionStyle = computed(() => ({
    paddingTop: getSpacing("section"),
    paddingBottom: getSpacing("section"),
}));
</script>

<template>
    <section :style="sectionStyle">
        <div class="text-center mb-12">
            <p
                v-if="subtitle"
                class="uppercase tracking-wide mb-3"
                :style="{
                    fontSize: 'var(--font-size-small)',
                    fontWeight: 500,
                    color: getColor('text-secondary'),
                }"
            >
                {{ subtitle }}
            </p>
            <h2
                v-if="title"
                :style="{
                    fontFamily: headingClasses.fontFamily,
                    fontWeight: headingClasses.fontWeight,
                    fontSize: 'var(--font-size-h2)',
                    color: getColor('text'),
                }"
            >
                {{ title }}
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div
                v-for="(feature, index) in parsedFeatures"
                :key="index"
                class="flex flex-col items-start p-6 border hover:shadow-lg transition-all duration-300"
                :style="{
                    borderRadius: 'var(--border-radius-lg)',
                    borderColor: getColor('text-secondary'),
                }"
            >
                <div
                    class="w-12 h-12 flex items-center justify-center mb-4"
                    :style="{
                        borderRadius: 'var(--border-radius-md)',
                        backgroundColor: getColor('primary'),
                        color: '#ffffff',
                        fontSize: 'var(--font-size-large)',
                        fontWeight: headingClasses.fontWeight,
                    }"
                >
                    {{ index + 1 }}
                </div>
                <h3
                    class="mb-2"
                    :style="{
                        fontSize: 'var(--font-size-h5)',
                        fontWeight: headingClasses.fontWeight,
                        color: getColor('text'),
                    }"
                >
                    {{ feature.title }}
                </h3>
                <p
                    class="leading-relaxed"
                    :style="{
                        fontSize: 'var(--font-size-base)',
                        color: getColor('text-secondary'),
                    }"
                >
                    {{ feature.description }}
                </p>
            </div>
        </div>
    </section>
</template>
