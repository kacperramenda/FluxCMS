<!--
component_name: "Lista postów"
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
    pokazDate: Boolean, // name: Pokaż datę
    pokazWprowadzenie: Boolean, // name: Pokaż wprowadzenie
    pokazMiniaturke: Boolean, // name: Pokaż miniaturkę
});

const { headingClasses, getColor, getSpacing, getBorderRadius } = useTheme();

const posts = ref([]);
const loading = ref(true);

const limit = computed(() => {
    const n = parseInt(props.limitPostow);
    return isNaN(n) || n <= 0 ? 5 : n;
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
        posts.value = Array.from({ length: 5 }, (_, i) => ({
            id: i + 1,
            title: `Przykładowy artykuł ${i + 1}`,
            slug: `przykladowy-artykul-${i + 1}`,
            content_data: { lead: "Krótki opis artykułu, który zachęci czytelnika do przeczytania pełnej treści." },
            thumbnail: null,
            published_at: new Date(Date.now() - i * 86400000 * 5).toISOString(),
        }));
        loading.value = false;
        return;
    }

    try {
        const res = await axios.get("/api/posts", { params: { limit: limit.value } });
        posts.value = res.data;
    } catch (err) {
        console.error("ListaPostow:", err);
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
                :style="{ fontSize: 'var(--font-size-small)', fontWeight: 500, color: getColor('text-secondary') }"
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
        <div v-if="loading" class="space-y-6 max-w-3xl mx-auto">
            <div v-for="n in 3" :key="n" class="animate-pulse flex gap-6">
                <div class="w-32 h-24 bg-gray-200 rounded flex-shrink-0"></div>
                <div class="flex-1 space-y-3">
                    <div class="h-3 bg-gray-200 rounded w-1/4"></div>
                    <div class="h-5 bg-gray-200 rounded w-3/4"></div>
                    <div class="h-4 bg-gray-200 rounded w-full"></div>
                </div>
            </div>
        </div>

        <!-- Posts List -->
        <div v-else-if="posts.length > 0" class="max-w-3xl mx-auto divide-y" :style="{ borderColor: getColor('text-secondary') + '22' }">
            <Link
                v-for="post in posts.slice(0, limit)"
                :key="post.id"
                :href="'/blog/' + post.slug"
                class="group flex flex-col sm:flex-row gap-5 py-6 first:pt-0 last:pb-0"
            >
                <div
                    v-if="pokazMiniaturke !== false"
                    class="w-full sm:w-40 h-28 flex-shrink-0 overflow-hidden"
                    :style="{ borderRadius: getBorderRadius('md'), backgroundColor: getColor('background-secondary') || '#f3f4f6' }"
                >
                    <img
                        v-if="post.thumbnail"
                        :src="'/storage/' + post.thumbnail"
                        :alt="post.title"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div v-else class="w-full h-full flex items-center justify-center" :style="{ color: getColor('text-secondary') + '33' }">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z" />
                        </svg>
                    </div>
                </div>
                <div class="flex-1 flex flex-col justify-center">
                    <p
                        v-if="pokazDate !== false && post.published_at"
                        class="text-xs mb-1"
                        :style="{ color: getColor('text-secondary') }"
                    >
                        {{ formatDate(post.published_at) }}
                    </p>
                    <h3
                        class="text-lg font-semibold mb-1 group-hover:opacity-80 transition-opacity"
                        :style="{ color: getColor('text') }"
                    >
                        {{ post.title }}
                    </h3>
                    <p
                        v-if="pokazWprowadzenie !== false && post.content_data?.lead"
                        class="text-sm line-clamp-2"
                        :style="{ color: getColor('text-secondary') }"
                    >
                        {{ post.content_data.lead }}
                    </p>
                </div>
                <div class="flex items-center flex-shrink-0">
                    <span class="text-sm font-medium" :style="{ color: getColor('primary') }">→</span>
                </div>
            </Link>
        </div>

        <!-- Empty -->
        <div v-else class="text-center py-12">
            <p :style="{ color: getColor('text-secondary') }">Brak wpisów do wyświetlenia.</p>
        </div>
    </div>
</template>
