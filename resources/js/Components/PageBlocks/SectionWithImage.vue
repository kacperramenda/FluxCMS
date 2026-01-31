<!-- 
component_name: "Sekcja ze zdjęciem"
category: "content"
-->
<script setup>
import { computed } from "vue";
import { Link } from "@inertiajs/vue3";

const props = defineProps({
    title: String, // name: Tytuł
    subtitle: String, // name: Podtytuł
    content: String, // type: rich_text | name: Treść
    img: String, // type: image | name: Zdjęcie
    ctaLink: String, // name: Link przycisku
    ctaText: String, // name: Tekst przycisku
});

const imageUrl = computed(() => {
    if (!props.img) return "";

    if (props.img.startsWith("https")) return props.img;
    return `/storage/${props.img}`;
});
</script>

<template>
    <section
        class="container mx-auto my-16 md:my-32 flex gap-16 max-md:flex-col"
    >
        <div class="flex flex-col gap-8 w-1/2">
            <div class="flex flex-col">
                <p class="text-sm font-light text-neutral-600">
                    {{ subtitle }}
                </p>
                <h2 class="text-4xl font-bold">{{ title }}</h2>
            </div>
            <div v-html="content"></div>
            <Link
                v-if="ctaText && ctaLink"
                :href="ctaLink"
                class="w-fit inline-block mt-4 px-6 py-3 bg-neutral-600 text-white font-semibold rounded"
            >
                {{ ctaText }}
            </Link>
        </div>

        <div class="w-1/2">
            <img :src="imageUrl" alt="" class="w-full h-auto" />
        </div>
    </section>
</template>
