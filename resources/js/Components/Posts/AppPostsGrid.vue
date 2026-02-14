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

    // For visual builder, show placeholder posts
    const isVisualBuilder = window.location.pathname.includes(
        "/admin/visual-builder",
    );
    if (isVisualBuilder) {
        posts.value = [
            {
                id: 1,
                title: "Przykładowy wpis 1",
                slug: "przykladowy-wpis-1",
                excerpt:
                    "To jest przykładowy wpis na blogu. Zobacz, jak będzie wyglądać siatka postów.",
                published_at: "2024-01-01",
            },
            {
                id: 2,
                title: "Przykładowy wpis 2",
                slug: "przykladowy-wpis-2",
                excerpt:
                    "To jest drugi przykładowy wpis na blogu. Idealny do testowania układu.",
                published_at: "2024-02-01",
            },
            {
                id: 3,
                title: "Przykładowy wpis 3",
                slug: "przykladowy-wpis-3",
                excerpt:
                    "Trzeci przykładowy wpis, który pomoże Ci zobaczyć, jak będzie wyglądać siatka postów z różnymi danymi.",
                published_at: "2024-03-01",
            },
        ];
    }
});
</script>

<template>
    <div class="container mx-auto">
        <div class="flex justify-between items-end mb-10">
            <h2 class="text-3xl font-bold text-zinc-900 tracking-tight">
                {{ title }}
            </h2>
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
            class="grid gap-6"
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
