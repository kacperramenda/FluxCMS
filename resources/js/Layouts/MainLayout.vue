<script setup>
import { Link, usePage } from "@inertiajs/vue3";
import { computed } from "vue";

const page = usePage();
</script>

<template>
    <div class="min-h-screen flex flex-col">
        <main class="flex-grow">
            <slot />
        </main>

        <footer
            class="bg-zinc-50 py-10 border-t border-zinc-200 mt-20 text-center text-zinc-400 text-sm"
        >
            &copy; 2026 fluxCMS. Built with Filament & Inertia.
        </footer>
    </div>
</template>
