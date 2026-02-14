<!--
component_name: "Siatka postów"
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
    limitPostow: String, // name: Ilość postów
    kolumny: String, // name: Liczba kolumn (2, 3, 4)
    pokazDate: Boolean, // name: Pokaż datę
    pokazWprowadzenie: Boolean, // name: Pokaż wprowadzenie
    pokazPrzyciskCzytajWiecej: Boolean, // name: Pokaż „Czytaj więcej"
});

const { headingClasses, getColor, getSpacing, getBorderRadius } = useTheme();

const posts = ref([]);
const loading = ref(true);

const limit = computed(() => {
    const n = parseInt(props.limitPostow);
    return isNaN(n) || n <= 0 ? 6 : n;
});

const cols = computed(() => {
    const n = parseInt(props.kolumny);
    return isNaN(n) || n < 1 ? 3 : Math.min(4, n);
});

const gridClass = computed(() => {
    const map = {
        1: "grid-cols-1",
        2: "grid-cols-1 md:grid-cols-2",
        3: "grid-cols-1 md:grid-cols-2 lg:grid-cols-3",
        4: "grid-cols-1 md:grid-cols-2 lg:grid-cols-4",
    };
    return map[cols.value] || map[3];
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
        posts.value = Array.from({ length: 6 }, (_, i) => ({
            id: i + 1,
            title: `Przykładowy wpis na blogu ${i + 1}`,
            slug: `przykladowy-wpis-${i + 1}`,
            content_data: {
                lead: "To jest krótkie wprowadzenie do artykułu, które zachęci czytelnika do przeczytania całości.",
            },
            thumbnail: null,
            published_at: new Date(Date.now() - i * 86400000 * 3).toISOString(),
        }));
        loading.value = false;
        return;
    }

    try {
        const res = await axios.get("/api/posts", {
            params: { limit: limit.value },
        });
        posts.value = res.data;
    } catch (err) {
        console.error("SiatkaPostow:", err);
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <div :style="sectionStyle">
        <!-- Header -->
        <div class="text-center mb-10" v-if="tytul || podtytul">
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

        <!-- Loading -->
        <div v-if="loading" :class="['grid gap-8', gridClass]">
            <div v-for="n in limit" :key="n" class="animate-pulse">
                <div
                    class="aspect-video bg-gray-200 mb-4"
                    :style="{ borderRadius: getBorderRadius('lg') }"
                ></div>
                <div class="h-3 bg-gray-200 rounded w-1/4 mb-3"></div>
                <div class="h-5 bg-gray-200 rounded w-3/4 mb-2"></div>
                <div class="h-4 bg-gray-200 rounded w-full"></div>
            </div>
        </div>

        <!-- Posts Grid -->
        <div v-else-if="posts.length > 0" :class="['grid gap-8', gridClass]">
            <Link
                v-for="post in posts.slice(0, limit)"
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

                <div class="py-2 flex-1 flex flex-col">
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
                        v-if="
                            pokazWprowadzenie !== false &&
                            post.content_data?.lead
                        "
                        class="text-sm line-clamp-2 mb-3"
                        :style="{ color: getColor('text-secondary') }"
                    >
                        {{ post.content_data.lead }}
                    </p>

                    <p
                        v-if="pokazPrzyciskCzytajWiecej !== false"
                        class="mt-auto font-semibold text-sm pt-2"
                        :style="{ color: getColor('primary') }"
                    >
                        Czytaj więcej →
                    </p>
                </div>
            </Link>
        </div>

        <!-- Empty -->
        <div v-else class="text-center py-16">
            <svg
                class="w-16 h-16 mx-auto mb-4"
                :style="{ color: getColor('text-secondary') + '44' }"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="1.5"
                    d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"
                />
            </svg>
            <p :style="{ color: getColor('text-secondary') }">
                Brak wpisów do wyświetlenia.
            </p>
        </div>
    </div>
</template>
