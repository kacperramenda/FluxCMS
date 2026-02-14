<!--
component_name: "Rząd"
category: "Layout"
is_layout: true
-->
<script setup>
import { computed } from "vue";

const props = defineProps({
    kierunek: String, // name: Kierunek | type: select | options: row:Poziomo,column:Pionowo,row-reverse:Poziomo odwrócony,column-reverse:Pionowo odwrócony
    wyrownanie: String, // name: Wyrównanie poziome | type: select | options: start:Od lewej,center:Wyśrodkuj,end:Od prawej,between:Rozłóż równo,around:Rozłóż z odstępem,evenly:Rozłóż równomiernie
    wyrownaniePionowe: String, // name: Wyrównanie pionowe | type: select | options: start:Góra,center:Środek,end:Dół,stretch:Rozciągnij,baseline:Linia bazowa
    odstep: String, // name: Odstęp między elementami | placeholder: np. 1rem, 16px
    zawijanie: Boolean, // name: Zawijanie elementów
    minWysokosc: String, // name: Minimalna wysokość | placeholder: np. 200px, 50vh
});

const style = computed(() => {
    const s = {
        display: "flex",
        flexDirection: props.kierunek || "row",
        gap: props.odstep || "1rem",
    };

    // Justify content
    const justifyMap = {
        start: "flex-start",
        center: "center",
        end: "flex-end",
        between: "space-between",
        around: "space-around",
        evenly: "space-evenly",
    };
    if (props.wyrownanie)
        s.justifyContent = justifyMap[props.wyrownanie] || props.wyrownanie;

    // Align items
    const alignMap = {
        start: "flex-start",
        center: "center",
        end: "flex-end",
        stretch: "stretch",
        baseline: "baseline",
    };
    if (props.wyrownaniePionowe)
        s.alignItems =
            alignMap[props.wyrownaniePionowe] || props.wyrownaniePionowe;

    if (props.zawijanie) s.flexWrap = "wrap";
    if (props.minWysokosc) s.minHeight = props.minWysokosc;

    return s;
});
</script>

<template>
    <div :style="style">
        <slot>
            <div
                class="w-full py-8 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center text-gray-400 text-sm"
            >
                Przeciągnij elementy tutaj
            </div>
        </slot>
    </div>
</template>
