<!-- 
component_name: "Sekcja"
category: "Treść"
-->
<script setup>
import { computed } from "vue";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    title: String,
    subtitle: String,
    content: String,
});

const { headingClasses, getColor, getSpacing } = useTheme();

const sectionStyle = computed(() => ({
    paddingTop: getSpacing("section"),
    paddingBottom: getSpacing("section"),
}));
</script>

<template>
    <section :style="sectionStyle">
        <div class="flex flex-col gap-6">
            <div v-if="title || subtitle" class="flex flex-col gap-2">
                <p
                    v-if="subtitle"
                    class="text-sm uppercase tracking-wide"
                    :style="{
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
                        lineHeight: headingClasses.lineHeight,
                        fontSize: 'var(--font-size-h2)',
                        color: getColor('text'),
                    }"
                >
                    {{ title }}
                </h2>
            </div>
            <div
                v-if="content"
                v-html="content"
                class="prose prose-lg max-w-none"
                :style="{
                    fontSize: 'var(--font-size-large)',
                    color: getColor('text'),
                }"
            ></div>
        </div>
    </section>
</template>
