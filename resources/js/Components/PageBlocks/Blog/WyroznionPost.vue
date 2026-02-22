<!--
component_name: "Wyróżniony post"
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
    pokazDate: Boolean, // name: Pokaż datę
    pokazWprowadzenie: Boolean, // name: Pokaż wprowadzenie
    przyciskTekst: String, // name: Tekst przycisku
    odwrocKolejnosc: Boolean, // name: Obraz po lewej
});

const { headingClasses, getColor, getSpacing, getBorderRadius } = useTheme();

const post = ref(null);
const loading = ref(true);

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
        post.value = {
            id: 1,
            title: "Wyróżniony wpis na blogu",
            slug: "wyrozniony-wpis",
            content_data: {
                lead: "To jest wprowadzenie do wyróżnionego artykułu na blogu. Zaprezentuj najważniejszy wpis w szczególny sposób.",
            },
            thumbnail: null,
            published_at: new Date().toISOString(),
        };
        loading.value = false;
        return;
    }

    try {
        const res = await axios.get("/api/posts", { params: { limit: 1 } });
        post.value = res.data?.[0] || null;
    } catch (err) {
        console.error("WyroznionPost:", err);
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
        <div
            v-if="loading"
            class="animate-pulse flex flex-col md:flex-row gap-10"
        >
            <div
                class="w-full md:w-1/2 aspect-video bg-gray-200"
                :style="{ borderRadius: getBorderRadius('lg') }"
            ></div>
            <div class="w-full md:w-1/2 space-y-4">
                <div class="h-4 bg-gray-200 rounded w-1/4"></div>
                <div class="h-8 bg-gray-200 rounded w-3/4"></div>
                <div class="h-4 bg-gray-200 rounded w-full"></div>
                <div class="h-4 bg-gray-200 rounded w-5/6"></div>
            </div>
        </div>

        <!-- Featured Post -->
        <Link
            v-else-if="post"
            :href="'/blog/' + post.slug"
            class="group flex flex-col md:flex-row items-center gap-10 lg:gap-16"
            :class="{ 'md:flex-row-reverse': !odwrocKolejnosc }"
        >
            <div class="w-full md:w-1/2">
                <div
                    class="aspect-video overflow-hidden shadow-lg transition-shadow group-hover:shadow-xl"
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
                            class="w-16 h-16"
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
            </div>

            <div class="w-full md:w-1/2 flex flex-col gap-4">
                <p
                    v-if="pokazDate !== false && post.published_at"
                    class="text-sm"
                    :style="{ color: getColor('text-secondary') }"
                >
                    {{ formatDate(post.published_at) }}
                </p>

                <h3
                    :style="{
                        fontFamily: headingClasses.fontFamily,
                        fontWeight: headingClasses.fontWeight,
                        fontSize: 'var(--font-size-h3)',
                        color: getColor('text'),
                    }"
                >
                    {{ post.title }}
                </h3>

                <p
                    v-if="
                        pokazWprowadzenie !== false && post.content_data?.lead
                    "
                    class="line-clamp-3"
                    :style="{
                        color: getColor('text-secondary'),
                        fontSize: 'var(--font-size-base)',
                    }"
                >
                    {{ post.content_data.lead }}
                </p>

                <p
                    class="font-semibold mt-2"
                    :style="{
                        color: getColor('primary'),
                        fontSize: 'var(--font-size-base)',
                    }"
                >
                    {{ przyciskTekst || "Czytaj więcej" }} →
                </p>
            </div>
        </Link>

        <!-- Empty -->
        <div v-else class="text-center py-12">
            <p :style="{ color: getColor('text-secondary') }">
                Brak wpisów do wyświetlenia.
            </p>
        </div>
    </div>
</template>
