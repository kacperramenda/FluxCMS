<!--
component_name: "Hero Prosty"
category: "Sekcje powitalne"
-->
<script setup>
import { Link } from "@inertiajs/vue3";
import { computed } from "vue";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    title: String, // name: "Tytuł H1",
    subtitle: String, // name: "Podtytuł"
    ctaText: String, // name: "Tekst przycisku"
    ctaLink: String, // name: "Link przycisku"
});

const { buttonClasses, headingClasses, getColor } = useTheme();

const textColorStyle = computed(() => {
    if (props.text_color) {
        return { color: props.text_color };
    }
    return {};
});

const secondaryButtonStyle = computed(() => ({
    background: getColor("secondary"),
    color: "#ffffff",
}));
</script>

<template>
    <section class="relative min-h-fit flex items-center overflow-hidden py-16">
        <div class="container mx-auto relative z-10 px-4">
            <div class="flex flex-col max-w-3xl w-full">
                <h1
                    v-if="title"
                    class="mb-6 tracking-tighter text-white!"
                    :style="{
                        ...textColorStyle,
                        fontFamily: headingClasses.fontFamily,
                        fontWeight: headingClasses.fontWeight,
                        lineHeight: headingClasses.lineHeight,
                        fontSize: 'var(--font-size-h1)',
                    }"
                >
                    {{ title }}
                </h1>
                <p
                    v-if="subtitle"
                    class="mb-10 opacity-90"
                    :style="{
                        ...textColorStyle,
                        fontSize: 'var(--font-size-large)',
                    }"
                >
                    {{ subtitle }}
                </p>

                <div v-if="ctaText" class="flex flex-wrap gap-4">
                    <Link
                        v-if="ctaText"
                        :href="ctaLink || '#'"
                        :class="buttonClasses"
                        :style="secondaryButtonStyle"
                        class="hover:opacity-75 transition-opacity"
                    >
                        {{ ctaText }}
                    </Link>
                </div>
            </div>
        </div>
    </section>
</template>
