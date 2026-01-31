<!-- 
component_name: "Siatka postów"
category: "content"
-->
<script setup>
import AppPostsGrid from "@/Components/Posts/AppPostsGrid.vue";
import { computed } from "vue";

const props = defineProps({
    title: String, // name: Tytuł sekcji
    limit: [String, Number], // name: Limit postów | type: number
    columns: [String, Number], // name: Liczba kolumn | type: number
    show_date: [Boolean, String, Number], // name: Pokaż datę | type: toggle
    componentId: [String, Number],
});

// Parsowanie z fallbackami, bo dane z bazy często przychodzą jako String
const gridLimit = computed(() => parseInt(props.limit) || 3);
const gridTitle = computed(() => props.title || "Najnowsze wpisy");
const gridColumns = computed(() => parseInt(props.columns) || 3);
const showDate = computed(() => {
    if (typeof props.show_date === "boolean") return props.show_date;
    return props.show_date === "1" || props.show_date === 1;
});
</script>

<template>
    <div class="py-16">
        <AppPostsGrid
            :limit="gridLimit"
            :title="gridTitle"
            :columns="gridColumns"
            :show-date="showDate"
        />
    </div>
</template>
