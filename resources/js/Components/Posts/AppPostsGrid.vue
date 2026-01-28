<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";
import BlogPostCard from "./BlogPostCard.vue";
import { Link } from "@inertiajs/vue3";

const props = defineProps({
    limit: { type: Number, default: 3 },
    title: { type: String, default: "Blog" },
    columns: { type: Number, default: 3 },
    showDate: { type: Boolean, default: true },
});

const posts = ref([]);
const loading = ref(true);

onMounted(async () => {
    try {
        const response = await axios.get("/api/posts", {
            params: { limit: props.limit },
        });
        posts.value = response.data;
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <div class="container mx-auto">
        <div class="flex justify-between items-end mb-10">
            <h2 class="text-3xl font-bold text-zinc-900 tracking-tight">
                {{ title }}
            </h2>
            <Link
                href="/blog"
                class="text-indigo-600 hover:text-indigo-500 font-medium"
            >
                Wszystkie wpisy &rarr;
            </Link>
        </div>

        <div
            v-if="loading"
            class="grid gap-8"
            :style="`grid-template-columns: repeat(${columns}, minmax(0, 1fr))`"
        >
            <div
                v-for="n in limit"
                :key="n"
                class="h-64 bg-zinc-100 animate-pulse rounded-2xl"
            ></div>
        </div>

        <div
            v-else
            class="grid gap-8"
            :class="[
                columns === 1 ? 'grid-cols-1' : '',
                columns === 2 ? 'grid-cols-1 md:grid-cols-2' : '',
                columns === 3 ? 'grid-cols-1 md:grid-cols-3' : '',
                columns === 4
                    ? 'grid-cols-1 md:grid-cols-2 lg:grid-cols-4'
                    : '',
            ]"
        >
            <BlogPostCard
                v-for="post in posts"
                :key="post.id"
                :post="post"
                :show-date="showDate"
            />
        </div>
    </div>
</template>
