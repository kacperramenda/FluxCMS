<script setup>
import AppPostsGrid from "@/Components/Posts/AppPostsGrid.vue";
import { computed } from "vue";

const props = defineProps({
    // PageTemplate robi v-bind="block.data.fields_data",
    // więc te pola wpadają tutaj bezpośrednio:
    title: String,
    limit: [String, Number],
    columns: [String, Number],
    show_date: [Boolean, String, Number],

    // Dodatkowo PageTemplate przesyła to:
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
