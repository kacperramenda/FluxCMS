<script setup>
import { Link, usePage } from "@inertiajs/vue3";
import { computed } from "vue";

const page = usePage();
</script>

<template>
    <div class="min-h-screen flex flex-col">
        <main class="grow">
            <slot />
        </main>
    </div>
</template>
