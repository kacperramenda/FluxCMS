<!--
component_name: "Galeria"
category: "Media"
-->
<script setup>
import { ref, computed } from "vue";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    tytul: String, // name: Tytuł
    opis: String, // type: textarea | name: Opis
    zdjecie1: String, // type: image | name: Zdjęcie 1
    zdjecie2: String, // type: image | name: Zdjęcie 2
    zdjecie3: String, // type: image | name: Zdjęcie 3
    zdjecie4: String, // type: image | name: Zdjęcie 4
    zdjecie5: String, // type: image | name: Zdjęcie 5
    zdjecie6: String, // type: image | name: Zdjęcie 6
    kolumny: String, // name: Liczba kolumn (2, 3 lub 4)
    zaokraglenie: Boolean, // name: Zaokrąglone rogi
});

const { headingClasses, bodyClasses, getColor, getSpacing, getBorderRadius } = useTheme();

const images = computed(() => {
    const items = [];
    for (let i = 1; i <= 6; i++) {
        const src = props[`zdjecie${i}`];
        if (src) items.push(src);
    }
    return items;
});

const gridCols = computed(() => {
    const cols = parseInt(props.kolumny) || 3;
    return {
        2: "grid-cols-1 sm:grid-cols-2",
        3: "grid-cols-1 sm:grid-cols-2 lg:grid-cols-3",
        4: "grid-cols-2 sm:grid-cols-3 lg:grid-cols-4",
    }[cols] || "grid-cols-1 sm:grid-cols-2 lg:grid-cols-3";
});

const sectionStyle = computed(() => ({
    paddingTop: getSpacing("section"),
    paddingBottom: getSpacing("section"),
}));

const lightbox = ref(null);

function openLightbox(index) {
    lightbox.value = index;
}

function closeLightbox() {
    lightbox.value = null;
}

function nextImage() {
    if (lightbox.value < images.value.length - 1) lightbox.value++;
}

function prevImage() {
    if (lightbox.value > 0) lightbox.value--;
}
</script>

<template>
    <div :style="sectionStyle">
        <div class="text-center mb-10" v-if="tytul || opis">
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
            <p
                v-if="opis"
                class="mt-3 max-w-2xl mx-auto"
                :style="{
                    fontFamily: bodyClasses.fontFamily,
                    fontSize: 'var(--font-size-body)',
                    color: getColor('text-secondary'),
                }"
            >
                {{ opis }}
            </p>
        </div>

        <div :class="['grid gap-4', gridCols]">
            <div
                v-for="(img, index) in images"
                :key="index"
                class="overflow-hidden cursor-pointer group"
                :style="{
                    borderRadius: zaokraglenie !== false ? getBorderRadius('lg') : '0',
                }"
                @click="openLightbox(index)"
            >
                <img
                    :src="img"
                    :alt="`Zdjęcie ${index + 1}`"
                    class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-105"
                />
            </div>
        </div>

        <!-- Lightbox -->
        <Teleport to="body">
            <Transition name="fade">
                <div
                    v-if="lightbox !== null"
                    class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm"
                    @click.self="closeLightbox"
                >
                    <button
                        class="absolute top-4 right-4 text-white text-3xl leading-none hover:opacity-70 transition-opacity"
                        @click="closeLightbox"
                    >
                        &times;
                    </button>

                    <button
                        v-if="lightbox > 0"
                        class="absolute left-4 text-white text-4xl hover:opacity-70 transition-opacity"
                        @click="prevImage"
                    >
                        &#8249;
                    </button>

                    <img
                        :src="images[lightbox]"
                        :alt="`Zdjęcie ${lightbox + 1}`"
                        class="max-w-[90vw] max-h-[85vh] object-contain rounded-lg shadow-2xl"
                    />

                    <button
                        v-if="lightbox < images.length - 1"
                        class="absolute right-4 text-white text-4xl hover:opacity-70 transition-opacity"
                        @click="nextImage"
                    >
                        &#8250;
                    </button>
                </div>
            </Transition>
        </Teleport>
    </div>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>
