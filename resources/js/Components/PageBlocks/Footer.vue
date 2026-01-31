<!--
component_name: "Footer"
category: "content"
-->
<script setup>
import { Link } from "@inertiajs/vue3";

const props = defineProps({
    companyName: String,
    description: String,
    copyright: String,
    links: { type: Array, default: () => [] },
});
</script>

<template>
    <footer class="py-16 bg-zinc-900 text-white">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
            <div class="md:col-span-2">
                <h3 class="text-2xl font-bold mb-4">
                    {{ companyName || "FluxCMS" }}
                </h3>
                <p class="text-zinc-400 leading-relaxed">{{ description }}</p>
            </div>

            <div>
                <h4 class="text-sm font-bold uppercase tracking-wide mb-4">
                    Nawigacja
                </h4>
                <ul class="space-y-2">
                    <li v-for="(link, index) in links" :key="index">
                        <Link
                            :href="link.url"
                            class="text-zinc-400 hover:text-white transition-colors"
                        >
                            {{ link.label }}
                        </Link>
                    </li>
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-bold uppercase tracking-wide mb-4">
                    Kontakt
                </h4>
                <ul class="space-y-2 text-zinc-400">
                    <li>kontakt@example.com</li>
                    <li>+48 123 456 789</li>
                </ul>
            </div>
        </div>

        <div class="pt-8 border-t border-zinc-800 text-center text-zinc-500">
            <p>
                {{
                    copyright ||
                    `© ${new Date().getFullYear()} ${companyName || "FluxCMS"}. Wszelkie prawa zastrzeżone.`
                }}
            </p>
        </div>
    </footer>
</template>
