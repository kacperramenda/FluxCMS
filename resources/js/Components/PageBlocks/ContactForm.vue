<script setup>
import AppForm from "@/Components/Forms/AppForm.vue";

const props = defineProps({
    handle: String,
});
</script>

<template>
    <AppForm :handle="handle" />
</template>
