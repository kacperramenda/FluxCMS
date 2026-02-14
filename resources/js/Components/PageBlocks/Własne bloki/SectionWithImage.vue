<!-- 
component_name: "Sekcja ze zdjęciem"
category: "Treść"
-->
<script setup>
import { computed } from "vue";
import { Link } from "@inertiajs/vue3";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    title: String, // name: Tytuł
    subtitle: String, // name: Podtytuł
    content: String, // type: rich_text | name: Treść
    img: String, // type: image | name: Zdjęcie
    ctaLink: String, // name: Link przycisku
    ctaText: String, // name: Tekst przycisku
});

const { buttonClasses, headingClasses, getColor, getSpacing } = useTheme();

const imageUrl = computed(() => {
    if (!props.img) return "";
    // Backend should always provide full URLs
    return props.img;
});

const sectionStyle = computed(() => ({
    paddingTop: getSpacing("section"),
    paddingBottom: getSpacing("section"),
}));

const primaryButtonStyle = computed(() => ({
    backgroundColor: getColor("primary"),
    color: "#ffffff",
}));
</script>

<template>
    <section
        class="container mx-auto flex gap-16 max-md:flex-col px-6"
        :style="sectionStyle"
    >
        <div class="flex flex-col gap-8 md:w-1/2">
            <div class="flex flex-col">
                <p
                    :style="{
                        fontSize: 'var(--font-size-small)',
                        fontWeight: 300,
                        color: getColor('text-secondary'),
                    }"
                >
                    {{ subtitle }}
                </p>
                <h2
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
            <div
                v-html="content"
                :style="{
                    fontSize: 'var(--font-size-base)',
                    color: getColor('text'),
                }"
            ></div>
            <Link
                v-if="ctaText"
                :href="ctaLink || '#'"
                :class="buttonClasses"
                :style="primaryButtonStyle"
                class="w-fit inline-block mt-4 shadow-2xl hover:opacity-90 transition-opacity"
            >
                {{ ctaText }}
            </Link>
        </div>

        <div class="md:w-1/2">
            <img
                :src="imageUrl"
                alt=""
                class="w-full h-auto md:max-w-[400px] ml-auto"
            />
        </div>
    </section>
</template>
