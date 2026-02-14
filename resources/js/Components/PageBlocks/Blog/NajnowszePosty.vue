<!--
component_name: "Najnowsze posty"
category: "Blog"
-->
<script setup>
import { ref, computed, onMounted } from "vue";
import axios from "axios";
import { Link } from "@inertiajs/vue3";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    tytul: String, // name: Tytuł sekcji
    podtytul: String, // name: Podtytuł
    iloscPostow: String, // name: Liczba postów (domyślnie 3)
    pokazDate: Boolean, // name: Pokaż datę
    przyciskTekst: String, // name: Tekst przycisku „zobacz wszystkie"
    przyciskLink: String, // name: Link przycisku
});

const { headingClasses, getColor, getSpacing, getBorderRadius } = useTheme();

const posts = ref([]);
const loading = ref(true);

const count = computed(() => {
    const n = parseInt(props.iloscPostow);
    return isNaN(n) || n <= 0 ? 3 : n;
});

const sectionStyle = computed(() => ({
    paddingTop: getSpacing("section"),
    paddingBottom: getSpacing("section"),
}));

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString("pl-PL", {
        year: "numeric",
        month: "long",
        day: "numeric",
    });
};

onMounted(async () => {
    const isVB = window.location.pathname.includes("/admin/visual-builder");
    if (isVB) {
        posts.value = Array.from({ length: 3 }, (_, i) => ({
            id: i + 1,
            title: `Najnowszy wpis ${i + 1}`,
            slug: `najnowszy-wpis-${i + 1}`,
            content_data: {
                lead: "Krótkie wprowadzenie do artykułu zachęcające do dalszego czytania.",
            },
            thumbnail: null,
            published_at: new Date(Date.now() - i * 86400000 * 2).toISOString(),
        }));
        loading.value = false;
        return;
    }

    try {
        const res = await axios.get("/api/posts", {
            params: { limit: count.value },
        });
        posts.value = res.data;
    } catch (err) {
        console.error("NajnowszePosty:", err);
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <div :style="sectionStyle">
        <!-- Header -->
        <div
            class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4 mb-10"
        >
            <div>
                <p
                    v-if="podtytul"
                    class="uppercase tracking-wide mb-3"
                    :style="{
                        fontSize: 'var(--font-size-small)',
                        fontWeight: 500,
                        color: getColor('text-secondary'),
                    }"
                >
                    {{ podtytul }}
                </p>
                <h2
                    v-if="tytul"
                    :style="{
                        fontFamily: headingClasses.fontFamily,
                        fontWeight: headingClasses.fontWeight,
                        fontSize: 'var(--font-size-h2)',
                        color: getColor('text'),
                    }"
                >
                    {{ tytul }}
                </h2>
            </div>
            <Link
                v-if="przyciskTekst"
                :href="przyciskLink || '/blog'"
                class="font-medium hover:opacity-80 transition-opacity flex-shrink-0"
                :style="{ color: getColor('primary') }"
            >
                {{ przyciskTekst }} →
            </Link>
        </div>

        <!-- Loading -->
        <div v-if="loading" class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div v-for="n in count" :key="n" class="animate-pulse">
                <div
                    class="aspect-video bg-gray-200 mb-4"
                    :style="{ borderRadius: getBorderRadius('lg') }"
                ></div>
                <div class="h-3 bg-gray-200 rounded w-1/4 mb-3"></div>
                <div class="h-5 bg-gray-200 rounded w-3/4"></div>
            </div>
        </div>

        <!-- Posts -->
        <div
            v-else-if="posts.length > 0"
            class="grid grid-cols-1 md:grid-cols-3 gap-8"
        >
            <Link
                v-for="post in posts.slice(0, count)"
                :key="post.id"
                :href="'/blog/' + post.slug"
                class="group flex flex-col gap-4"
            >
                <div
                    class="aspect-video overflow-hidden shadow-md transition-shadow group-hover:shadow-lg"
                    :style="{
                        borderRadius: getBorderRadius('lg'),
                        backgroundColor:
                            getColor('background-secondary') || '#f3f4f6',
                    }"
                >
                    <img
                        v-if="post.thumbnail"
                        :src="'/storage/' + post.thumbnail"
                        :alt="post.title"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div
                        v-else
                        class="w-full h-full flex items-center justify-center"
                        :style="{ color: getColor('text-secondary') + '44' }"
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
                <div class="flex-1 flex flex-col">
                    <p
                        v-if="pokazDate !== false && post.published_at"
                        class="text-xs mb-1"
                        :style="{ color: getColor('text-secondary') }"
                    >
                        {{ formatDate(post.published_at) }}
                    </p>
                    <h3
                        class="text-lg! font-semibold mb-2"
                        :style="{ color: getColor('text') }"
                    >
                        {{ post.title }}
                    </h3>
                    <p
                        v-if="post.content_data?.lead"
                        class="text-sm line-clamp-2"
                        :style="{ color: getColor('text-secondary') }"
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
        </div>

        <!-- Empty -->
        <div v-else class="text-center py-12">
            <p :style="{ color: getColor('text-secondary') }">
                Brak wpisów do wyświetlenia.
            </p>
        </div>
    </div>
</template>
