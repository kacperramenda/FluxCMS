<!--
component_name: "Hero Nowy"
category: "Hero"
-->
<script setup>
import { Link } from "@inertiajs/vue3";
import { computed } from "vue";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    title: String,
    subtitle: String,
    ctaText: String,
    ctaLink: String,
    ctaSecondaryText: String,
    ctaSecondaryLink: String,
    imageBig: String,
    imageSmall: String,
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
    backgroundColor: getColor("secondary"),
    color: "#ffffff",
}));
</script>

<template>
    <section class="relative min-h-screen flex items-center max-md:my-12">
        <div class="flex gap-10 max-lg:flex-col">
            <div
                class="flex flex-col gap-10 w-1/2 max-lg:w-full justify-center"
            >
                <h1
                    v-if="title"
                    class="tracking-loose"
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
                    :style="{
                        fontSize: 'var(--font-size-large)',
                        color: getColor('text-secondary'),
                    }"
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
                        class="hover:opacity-90 transition-opacity"
                    >
                        {{ ctaSecondaryText }}
                    </Link>
                </div>
            </div>
            <div class="relative w-1/2 max-lg:w-full h-full">
                <img
                    v-if="imageBig"
                    :src="imageBig"
                    alt=""
                    class="w-full h-full object-cover min-h-[70vh] rounded-bl-[20px] rounded-tr-[20px]"
                />
                <img
                    v-if="imageSmall"
                    :src="imageSmall"
                    alt=""
                    class="max-w-2/3 max-h-[40vh] object-cover h-auto aspect-2/3 absolute left-0 bottom-0 rounded-tr-[20px] rounded-bl-[20px] border-t-20 border-r-20 border-white"
                />
            </div>
        </div>
    </section>
</template>
