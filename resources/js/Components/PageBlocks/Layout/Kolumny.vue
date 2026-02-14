<!--
component_name: "Kolumny"
display_name: "Kolumny"
category: "Layout"
is_layout: true
-->
<script setup>
import { computed } from "vue";

const props = defineProps({
    iloscKolumn: String, // name: Ilość kolumn | type: select | options: 2:2 kolumny,3:3 kolumny,4:4 kolumny,5:5 kolumn,6:6 kolumn
    odstep: String, // name: Odstęp między kolumnami | placeholder: np. 1rem, 16px
    minSzerokoscKolumny: String, // name: Minimalna szerokość kolumny | placeholder: np. 200px, 15rem
    pionowoNaMobile: Boolean, // name: Ułóż w pionie na urządzeniach mobilnych
    wyrownanie: String, // name: Wyrównanie pionowe | type: select | options: start:Góra,center:Środek,end:Dół,stretch:Rozciągnij
    tlo: String, // type: color | name: Kolor tła
    padding: String, // name: Wewnętrzny odstęp | placeholder: np. 1rem, 16px
    zaokraglenie: String, // name: Zaokrąglenie rogów | placeholder: np. 8px, 1rem
});

const style = computed(() => {
    const cols = parseInt(props.iloscKolumn) || 3;
    const minW = props.minSzerokoscKolumny || "0px";
    const gap = props.odstep || "1rem";

    const s = {
        display: "grid",
        gridTemplateColumns: `repeat(auto-fit, minmax(min(100%, max(${minW}, (100% - (${cols} - 1) * ${gap}) / ${cols})), 1fr))`,
        gap: gap,
        width: "100%",
    };

    const alignMap = {
        start: "start",
        center: "center",
        end: "end",
        stretch: "stretch",
    };

    if (props.wyrownanie)
        s.alignItems = alignMap[props.wyrownanie] || "stretch";
    if (props.tlo) s.backgroundColor = props.tlo;
    if (props.padding) s.padding = props.padding;
    if (props.zaokraglenie) s.borderRadius = props.zaokraglenie;

    return s;
});
</script>

<template>
    <div :style="style" :class="{ 'kolumny-mobile-stack': pionowoNaMobile }">
        <slot>
            <div
                v-for="n in parseInt(iloscKolumn) || 3"
                :key="n"
                class="py-6 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center text-gray-400 text-sm"
            >
                Kolumna {{ n }}
            </div>
        </slot>
    </div>
</template>

<style scoped>
@media (max-width: 768px) {
    .kolumny-mobile-stack {
        grid-template-columns: 1fr !important;
    }
}
</style>
