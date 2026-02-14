<!--
component_name: "Hero"
category: "Sekcje powitalne"
-->
<script setup>
import { Link } from "@inertiajs/vue3";
import { computed } from "vue";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    label: String,
    title: String,
    subtitle: String,
    ctaText: String,
    ctaLink: String,
    ctaSecondaryText: String,
    ctaSecondaryLink: String,
    backgroundImage: String,
    overlayOpacity: {
        type: Number,
        default: 0.5,
    },
    alignment: {
        type: String,
        default: "left",
    },
});

const { buttonClasses, headingClasses, getColor } = useTheme();

const alignmentClass = computed(
    () =>
        ({
            left: "text-left items-start",
            center: "text-center items-center mx-auto",
            right: "text-right items-end ml-auto",
        })[props.alignment] || "text-left items-start",
);

const primaryButtonStyle = computed(() => ({
    backgroundColor: getColor("primary"),
    color: "#ffffff",
}));

const secondaryButtonStyle = computed(() => ({
    borderColor: getColor("primary"),
    color: getColor("primary"),
}));
</script>

<template>
    <section class="relative min-h-[70vh] flex items-center overflow-hidden">
        <div v-if="backgroundImage" class="absolute inset-0 z-0">
            <img
                :src="backgroundImage"
                class="w-full h-full object-cover"
                alt=""
            />
            <div
                class="absolute inset-0 bg-black"
                :style="{ opacity: overlayOpacity }"
            ></div>
        </div>

        <div class="container mx-auto relative z-10 px-4">
            <div :class="['flex flex-col max-w-3xl w-full', alignmentClass]">
                <span
                    v-if="label"
                    class="uppercase tracking-widest text-sm mb-4 opacity-80"
                    :style="{ fontWeight: headingClasses.fontWeight }"
                >
                    {{ label }}
                </span>
                <h1
                    v-if="title"
                    class="mb-6 tracking-tighter"
                    :style="{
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
                    :style="{ fontSize: 'var(--font-size-large)' }"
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
                        :class="buttonClasses"
                        :style="primaryButtonStyle"
                        class="hover:opacity-90 transition-opacity"
                    >
                        {{ ctaText }}
                    </Link>
                    <Link
                        v-if="ctaSecondaryText"
                        :href="ctaSecondaryLink || '#'"
                        :class="buttonClasses"
                        :style="secondaryButtonStyle"
                        class="border-2 bg-transparent hover:opacity-75 transition-opacity"
                    >
                        {{ ctaSecondaryText }}
                    </Link>
                </div>
            </div>
        </div>
    </section>
</template>
