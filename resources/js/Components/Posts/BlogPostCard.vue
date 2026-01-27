<script setup>
import { Link } from "@inertiajs/vue3";

defineProps({
    post: Object,
});

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString("pl-PL", {
        year: "numeric",
        month: "long",
        day: "numeric",
    });
};
</script>

<template>
    <div
        class="group flex flex-col h-full bg-white rounded-2xl border border-zinc-200 overflow-hidden hover:shadow-md transition-shadow duration-300"
    >
        <Link
            :href="'/blog/' + post.slug"
            class="block aspect-video overflow-hidden bg-zinc-100"
        >
            <img
                v-if="post.thumbnail"
                :src="'/storage/' + post.thumbnail"
                :alt="post.title"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
            />
            <div
                v-else
                class="w-full h-full flex items-center justify-center text-zinc-400"
            >
                <i class="heroicon-o-photo w-12 h-12"></i>
            </div>
        </Link>

        <div class="p-5 flex flex-col flex-grow">
            <div class="text-xs text-zinc-500 mb-2">
                {{ formatDate(post.published_at) }}
            </div>

            <h3
                class="text-lg font-bold text-zinc-900 mb-3 group-hover:text-indigo-600 transition-colors"
            >
                <Link :href="'/blog/' + post.slug">{{ post.title }}</Link>
            </h3>

            <p
                v-if="post.content_data?.lead"
                class="text-zinc-600 text-sm line-clamp-2 mb-4"
            >
                {{ post.content_data.lead }}
            </p>

            <div class="mt-auto">
                <Link
                    :href="'/blog/' + post.slug"
                    class="text-sm font-semibold text-indigo-600 flex items-center gap-1 hover:gap-2 transition-all"
                >
                    Czytaj więcej <span>→</span>
                </Link>
            </div>
        </div>
    </div>
</template>
