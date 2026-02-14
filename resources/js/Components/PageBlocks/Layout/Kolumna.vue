<!--
component_name: "Kolumna"
display_name: "Kolumna"
category: "Layout"
is_layout: true
-->
<script setup>
import { computed } from "vue";

const props = defineProps({
    wyrownanie: String, // name: Wyrównanie treści | type: select | options: start:Góra,center:Środek,end:Dół,stretch:Rozciągnij
    tlo: String, // type: color | name: Kolor tła
    padding: String, // name: Wewnętrzny odstęp | placeholder: np. 1rem, 16px
    zaokraglenie: String, // name: Zaokrąglenie rogów | placeholder: np. 8px, 1rem
});

const style = computed(() => {
    const s = {
        display: "flex",
        flexDirection: "column",
        gap: "0.75rem",
        minHeight: "40px",
        flex: "1 1 0%",
        minWidth: 0,
    };

    const alignMap = {
        start: "flex-start",
        center: "center",
        end: "flex-end",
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
    <div :style="style">
        <slot>
            <div
                class="w-full py-4 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center text-gray-400 text-sm"
            >
                Dodaj elementy
            </div>
        </slot>
    </div>
</template>
