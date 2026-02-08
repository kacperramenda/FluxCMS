<!--
component_name: "Testimonials"
category: "Treść"
-->
<script setup>
import { computed } from "vue";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    title: String,
    subtitle: String,
    testimonials: { type: Array, default: () => [] },
});

const { headingClasses, getColor, getSpacing } = useTheme();

const parsedTestimonials = computed(() => {
    if (typeof props.testimonials === "string") {
        try {
            return JSON.parse(props.testimonials);
        } catch {
            return [];
        }
    }
    return props.testimonials || [];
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

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div
                v-for="(testimonial, index) in parsedTestimonials"
                :key="index"
                class="flex flex-col p-8 border shadow-sm hover:shadow-md transition-shadow"
                :style="{
                    backgroundColor: getColor('background'),
                    borderRadius: 'var(--border-radius-lg)',
                    borderColor: getColor('text-secondary'),
                }"
            >
                <div class="flex items-center mb-4">
                    <div class="flex text-yellow-400">
                        <svg
                            v-for="i in 5"
                            :key="i"
                            class="w-5 h-5"
                            fill="currentColor"
                            viewBox="0 0 20 20"
                        >
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                            />
                        </svg>
                    </div>
                </div>
                <p
                    class="mb-6 leading-relaxed italic"
                    :style="{
                        fontSize: 'var(--font-size-base)',
                        color: getColor('text'),
                    }"
                >
                    "{{ testimonial.quote }}"
                </p>
                <div class="mt-auto">
                    <p
                        :style="{
                            fontWeight: headingClasses.fontWeight,
                            color: getColor('text'),
                        }"
                    >
                        {{ testimonial.author }}
                    </p>
                    <p
                        :style="{
                            fontSize: 'var(--font-size-small)',
                            color: getColor('text-secondary'),
                        }"
                    >
                        {{ testimonial.role }}
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>
