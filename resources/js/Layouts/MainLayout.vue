<script setup>
import { Link, usePage } from "@inertiajs/vue3";
import { computed } from "vue";
import { useTheme } from "@/composables/useTheme";

const page = usePage();
const { cssVariables } = useTheme();
</script>

<template>
    <div class="theme-enabled min-h-screen flex flex-col" :style="cssVariables">
        <main class="grow">
            <slot />
        </main>
    </div>
</template>
