<!-- 
component_name: "Formularz kontaktowy"
category: "Formularze"
-->
<script setup>
import AppForm from "@/Components/Forms/AppForm.vue";

const props = defineProps({
    handle: String, // name: Uchwyt formularza
});
</script>

<template>
    <AppForm :handle="handle" />
</template>
