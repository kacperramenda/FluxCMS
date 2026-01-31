<!--
component_name: "Testimonials"
category: "content"
-->
<script setup>
import { computed } from "vue";

const props = defineProps({
    title: String,
    subtitle: String,
    testimonials: { type: Array, default: () => [] },
});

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
</script>

<template>
    <section class="py-16 md:py-24">
        <div class="text-center mb-12">
            <p
                v-if="subtitle"
                class="text-sm font-medium text-zinc-500 uppercase tracking-wide mb-3"
            >
                {{ subtitle }}
            </p>
            <h2
                v-if="title"
                class="text-3xl md:text-4xl font-bold text-zinc-900"
            >
                {{ title }}
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div
                v-for="(testimonial, index) in parsedTestimonials"
                :key="index"
                class="flex flex-col p-8 bg-white rounded-xl border border-zinc-200 shadow-sm hover:shadow-md transition-shadow"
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
                <p class="text-zinc-700 mb-6 leading-relaxed italic">
                    "{{ testimonial.quote }}"
                </p>
                <div class="mt-auto">
                    <p class="font-bold text-zinc-900">
                        {{ testimonial.author }}
                    </p>
                    <p class="text-sm text-zinc-500">{{ testimonial.role }}</p>
                </div>
            </div>
        </div>
    </section>
</template>
