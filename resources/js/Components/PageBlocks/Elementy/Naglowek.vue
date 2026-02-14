<!--
component_name: "Nagłówek"
category: "Elementy"
-->
<script setup>
import { computed } from "vue";

const props = defineProps({
    tekst: String, // name: Tekst nagłówka | placeholder: Wpisz nagłówek
    poziom: String, // name: Poziom nagłówka | type: select | options: 1:H1,2:H2,3:H3,4:H4,5:H5,6:H6
    wyrownanie: String, // name: Wyrównanie | type: select | options: left:Do lewej,center:Wyśrodkuj,right:Do prawej
    rozmiar: String, // name: Rozmiar czcionki | placeholder: np. 2rem, 36px
    kolor: String, // type: color | name: Kolor tekstu
    gruboscCzcionki: String, // name: Grubość czcionki | type: select | options: thin:Cienki,light:Lekki,normal:Normalny,medium:Średni,semibold:Półgruby,bold:Gruby,extrabold:Bardzo gruby,black:Czarny
    dekoracja: String, // name: Dekoracja | type: select | options: none:Brak,underline:Podkreślenie,line-below:Linia pod tekstem
});

const tag = computed(() => {
    const level = parseInt(props.poziom);
    if (level >= 1 && level <= 6) return `h${level}`;
    return "h2";
});

const defaultSizes = {
    h1: "2.5rem",
    h2: "2rem",
    h3: "1.75rem",
    h4: "1.5rem",
    h5: "1.25rem",
    h6: "1.125rem",
};

const style = computed(() => {
    const s = {
        fontWeight: "700",
        lineHeight: "1.2",
        margin: "0",
    };

    if (props.wyrownanie) s.textAlign = props.wyrownanie;
    s.fontSize = props.rozmiar || defaultSizes[tag.value] || "2rem";
    if (props.kolor) s.color = props.kolor;

    const weightMap = {
        thin: "100",
        light: "300",
        normal: "400",
        medium: "500",
        semibold: "600",
        bold: "700",
        extrabold: "800",
        black: "900",
    };
    if (props.gruboscCzcionki)
        s.fontWeight =
            weightMap[props.gruboscCzcionki] || props.gruboscCzcionki;

    if (props.dekoracja === "underline") {
        s.textDecoration = "underline";
        s.textUnderlineOffset = "0.25em";
    }

    return s;
});
</script>

<template>
    <component :is="tag" :style="style">
        {{ tekst || "Nagłówek" }}
        <div
            v-if="dekoracja === 'line-below'"
            style="
                width: 60px;
                height: 3px;
                background-color: currentColor;
                margin-top: 0.75rem;
                opacity: 0.6;
                border-radius: 2px;
            "
        ></div>
    </component>
</template>
