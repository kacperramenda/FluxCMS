<script setup>
defineProps({ data: Object });
</script>

<template>
    <section class="container mx-auto py-32">
        <p>{{ data.text }}</p>
    </section>
</template>
