<script setup>
import { Link } from "@inertiajs/vue3";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    post: Object,
    showDate: { type: Boolean, default: true },
});

const { getColor } = useTheme();

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString("pl-PL", {
        year: "numeric",
        month: "long",
        day: "numeric",
    });
};
</script>

<template>
    <Link :href="'/blog/' + post.slug" class="group flex flex-col gap-4">
        <div
            class="aspect-video overflow-hidden rounded-tr-2xl rounded-bl-2xl shadow-md transition-shadow group-hover:shadow-lg bg-zinc-100"
        >
            <img
                v-if="post.thumbnail"
                :src="'/storage/' + post.thumbnail"
                :alt="post.title"
                class="w-full h-full object-cover"
            />
            <div
                v-else
                class="w-full h-full flex items-center justify-center text-zinc-300"
            >
                <svg
                    class="w-12 h-12"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.5"
                        d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z"
                    />
                </svg>
            </div>
        </div>

        <div class="py-2 flex-1 flex flex-col">
            <p
                v-if="showDate && post.published_at"
                class="text-xs text-zinc-500 mb-1"
            >
                {{ formatDate(post.published_at) }}
            </p>

            <h3 class="text-lg! font-semibold mb-2">
                {{ post.title }}
            </h3>

            <p
                v-if="post.content_data?.lead"
                class="text-zinc-500 text-sm line-clamp-2"
            >
                {{ post.content_data.lead }}
            </p>

            <p
                class="mt-auto font-semibold text-sm pt-3"
                :style="{ color: getColor('primary') }"
            >
                Czytaj więcej →
            </p>
        </div>
    </Link>
</template>
