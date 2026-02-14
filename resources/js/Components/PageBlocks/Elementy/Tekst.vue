<!--
component_name: "Tekst"
category: "Elementy"
-->
<script setup>
import { computed } from "vue";

const props = defineProps({
    tresc: String, // type: rich_text | name: Treść
    wyrownanie: String, // name: Wyrównanie tekstu | type: select | options: left:Do lewej,center:Wyśrodkuj,right:Do prawej,justify:Wyjustuj
    rozmiar: String, // name: Rozmiar czcionki | placeholder: np. 16px, 1.125rem
    kolor: String, // type: color | name: Kolor tekstu
    wysokoscLinii: String, // name: Wysokość linii | placeholder: np. 1.5, 2
    gruboscCzcionki: String, // name: Grubość czcionki | type: select | options: thin:Cienki,light:Lekki,normal:Normalny,medium:Średni,semibold:Półgruby,bold:Gruby,extrabold:Bardzo gruby
    maxSzerokosc: String, // name: Maksymalna szerokość | placeholder: np. 600px, 80%
});

const style = computed(() => {
    const s = {};
    if (props.wyrownanie) s.textAlign = props.wyrownanie;
    if (props.rozmiar) s.fontSize = props.rozmiar;
    if (props.kolor) s.color = props.kolor;
    if (props.wysokoscLinii) s.lineHeight = props.wysokoscLinii;
    if (props.maxSzerokosc) s.maxWidth = props.maxSzerokosc;

    const weightMap = {
        thin: "100",
        light: "300",
        normal: "400",
        medium: "500",
        semibold: "600",
        bold: "700",
        extrabold: "800",
    };
    if (props.gruboscCzcionki)
        s.fontWeight =
            weightMap[props.gruboscCzcionki] || props.gruboscCzcionki;

    return s;
});
</script>

<template>
    <div :style="style">
        <div v-if="tresc" v-html="tresc" class="prose max-w-none"></div>
        <p v-else class="text-gray-400 italic">Wpisz tekst...</p>
    </div>
</template>
