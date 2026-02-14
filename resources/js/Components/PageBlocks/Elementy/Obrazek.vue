<!--
component_name: "Obrazek"
category: "Elementy"
-->
<script setup>
import { computed } from "vue";

const props = defineProps({
    src: String, // type: image | name: Obrazek
    alt: String, // name: Tekst alternatywny | placeholder: Opis obrazka
    szerokosc: String, // name: Szerokość | placeholder: np. 100%, 300px
    wysokosc: String, // name: Wysokość | placeholder: np. auto, 400px
    dopasowanie: String, // name: Dopasowanie obrazka | type: select | options: cover:Wypełnij,contain:Dopasuj,fill:Rozciągnij,none:Bez dopasowania,scale-down:Zmniejsz
    zaokraglenie: String, // name: Zaokrąglenie rogów | placeholder: np. 8px, 1rem
    cien: Boolean, // name: Dodaj cień
    link: String, // name: Link (URL) | placeholder: https://example.com
    podpis: String, // name: Podpis pod obrazkiem | placeholder: Wpisz podpis
});

const style = computed(() => {
    const s = {};
    if (props.szerokosc) s.width = props.szerokosc;
    if (props.wysokosc) s.height = props.wysokosc;
    if (props.zaokraglenie) s.borderRadius = props.zaokraglenie;
    return s;
});

const imgStyle = computed(() => {
    const s = {
        width: "100%",
        height: props.wysokosc || "auto",
        display: "block",
    };

    const fitMap = {
        cover: "cover",
        contain: "contain",
        fill: "fill",
        none: "none",
        "scale-down": "scale-down",
    };
    s.objectFit = fitMap[props.dopasowanie] || "cover";

    if (props.zaokraglenie) s.borderRadius = props.zaokraglenie;

    return s;
});
</script>

<template>
    <figure :style="style" :class="{ 'shadow-lg': cien }">
        <component
            :is="link ? 'a' : 'div'"
            :href="link || undefined"
            :target="link ? '_blank' : undefined"
        >
            <img v-if="src" :src="src" :alt="alt || ''" :style="imgStyle" />
            <div
                v-else
                class="w-full bg-gray-100 flex items-center justify-center text-gray-400"
                :style="{
                    height: wysokosc || '200px',
                    borderRadius: zaokraglenie || '0',
                }"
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
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                    />
                </svg>
            </div>
        </component>
        <figcaption
            v-if="podpis"
            class="text-sm text-gray-500 mt-2 text-center"
        >
            {{ podpis }}
        </figcaption>
    </figure>
</template>
