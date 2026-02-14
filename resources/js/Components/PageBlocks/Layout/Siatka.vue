<!--
component_name: "Siatka"
category: "Layout"
is_layout: true
-->
<script setup>
import { computed } from "vue";

const props = defineProps({
    kolumny: String, // name: Liczba kolumn | placeholder: 1-6
    kolumnyTablet: String, // name: Kolumny na tablecie | placeholder: np. 2
    kolumnyMobile: String, // name: Kolumny na mobile | placeholder: np. 1
    odstep: String, // name: Odstęp między elementami | placeholder: np. 1.5rem, 24px
    wyrownanie: String, // name: Wyrównanie elementów | type: select | options: start:Góra,center:Środek,end:Dół,stretch:Rozciągnij
    minWysokoscElementu: String, // name: Min. wysokość elementu
});

const gridCols = computed(() => {
    const cols = parseInt(props.kolumny) || 3;
    return `repeat(${cols}, minmax(0, 1fr))`;
});

const style = computed(() => {
    const s = {
        display: "grid",
        gridTemplateColumns: gridCols.value,
        gap: props.odstep || "1.5rem",
    };

    const alignMap = {
        start: "start",
        center: "center",
        end: "end",
        stretch: "stretch",
    };
    if (props.wyrownanie)
        s.alignItems = alignMap[props.wyrownanie] || "stretch";
    if (props.minWysokoscElementu)
        s.gridAutoRows = `minmax(${props.minWysokoscElementu}, auto)`;

    return s;
});

// Responsive classes based on column counts
const responsiveClass = computed(() => {
    const classes = [];
    const mobile = parseInt(props.kolumnyMobile) || 1;
    const tablet = parseInt(props.kolumnyTablet) || 2;

    // We use CSS classes for responsive since inline styles can't do media queries
    classes.push(`grid-cols-${mobile}`);
    classes.push(`md:grid-cols-${tablet}`);

    return classes.join(" ");
});
</script>

<template>
    <div :style="style" :class="responsiveClass">
        <slot>
            <div
                class="py-6 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center text-gray-400 text-sm"
            >
                Komórka 1
            </div>
            <div
                class="py-6 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center text-gray-400 text-sm"
            >
                Komórka 2
            </div>
            <div
                class="py-6 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center text-gray-400 text-sm"
            >
                Komórka 3
            </div>
        </slot>
    </div>
</template>
