<script setup>
defineProps({
    title: String,
    subtitle: String,
    ctaLink: String,
    ctaText: String,
});
</script>

<template>
    <section
        class="relative h-[80vh] flex items-center justify-center bg-neutral-500 text-white"
    >
        <div class="container mx-auto">
            <div class="flex flex-col gap-2 mb-16 max-w-7/12">
                <h1 class="text-6xl font-bold tracking-tight mb-4">
                    {{ title }}
                </h1>
                <p class="text-xl text-zinc-300">
                    {{ subtitle }}
                </p>
            </div>
            <Link
                v-if="ctaText"
                :href="ctaLink"
                class="inline-block mt-4 px-6 py-3 bg-white text-neutral-800 font-semibold rounded"
            >
                {{ ctaText }}
            </Link>
        </div>
    </section>
</template>
