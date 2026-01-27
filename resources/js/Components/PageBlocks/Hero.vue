<script setup>
defineProps({
    title: String,
    subtitle: String,
});
</script>

<template>
    <section
        class="relative h-[80vh] flex items-center justify-center bg-green-700 text-white"
    >
        <div class="relative z-10 text-center max-w-4xl px-4">
            <h1 class="text-6xl font-bold tracking-tight mb-4">
                {{ title }}
            </h1>
            <p class="text-xl text-zinc-300">
                {{ subtitle }}
            </p>
        </div>
    </section>
</template>
