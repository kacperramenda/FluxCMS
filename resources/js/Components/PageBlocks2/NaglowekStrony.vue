<!--
component_name: "Nagłówek strony"
category: "Sekcje powitalne"
-->
<script setup>
import { computed } from "vue";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    tytul: String, // name: Tytuł
    podtytul: String, // name: Podtytuł
    wyrownanie: String, // name: Wyrównanie (left/center/right)
});

const { headingClasses, getColor, getSpacing } = useTheme();

const alignmentClass = computed(() => {
    const map = {
        left: "text-left",
        center: "text-center",
        right: "text-right",
    };
    return map[props.wyrownanie] || map.center;
});

const sectionStyle = computed(() => ({
    paddingTop: getSpacing("section"),
    paddingBottom: getSpacing("section"),
}));
</script>

<template>
    <div :style="sectionStyle" :class="alignmentClass">
        <div class="max-w-3xl" :class="{ 'mx-auto': props.wyrownanie !== 'left' && props.wyrownanie !== 'right', 'ml-auto': props.wyrownanie === 'right' }">
            <h1
                v-if="tytul"
                :style="{
                    fontFamily: headingClasses.fontFamily,
                    fontWeight: headingClasses.fontWeight,
                    lineHeight: headingClasses.lineHeight,
                    fontSize: 'var(--font-size-h1)',
                    color: getColor('text'),
                }"
            >
                {{ tytul }}
            </h1>
            <p
                v-if="podtytul"
                class="mt-4"
                :style="{
                    fontSize: 'var(--font-size-large)',
                    color: getColor('text-secondary'),
                }"
            >
                {{ podtytul }}
            </p>
        </div>
    </div>
</template>
