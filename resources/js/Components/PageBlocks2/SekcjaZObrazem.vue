<!--
component_name: "Sekcja z obrazem"
category: "Treść"
-->
<script setup>
import { computed } from "vue";
import { Link } from "@inertiajs/vue3";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    tytul: String, // name: Tytuł
    podtytul: String, // name: Podtytuł
    tresc: String, // type: rich_text | name: Treść
    obraz: String, // type: image | name: Obraz
    odwrocKolejnosc: Boolean, // name: Obraz po lewej
    przyciskTekst: String, // name: Tekst przycisku
    przyciskLink: String, // name: Link przycisku
});

const { headingClasses, buttonClasses, getColor, getSpacing } = useTheme();

const sectionStyle = computed(() => ({
    paddingTop: getSpacing("section"),
    paddingBottom: getSpacing("section"),
}));

const btnStyle = computed(() => ({
    backgroundColor: getColor("primary"),
    color: "#ffffff",
}));
</script>

<template>
    <div
        :style="sectionStyle"
        class="flex gap-16 max-md:flex-col items-center"
        :class="{ 'flex-row-reverse': !odwrocKolejnosc }"
    >
        <!-- Text -->
        <div class="flex-1 flex flex-col gap-6">
            <div>
                <p
                    v-if="podtytul"
                    class="uppercase tracking-wide mb-2"
                    :style="{
                        fontSize: 'var(--font-size-small)',
                        fontWeight: 500,
                        color: getColor('text-secondary'),
                    }"
                >
                    {{ podtytul }}
                </p>
                <h2
                    v-if="tytul"
                    :style="{
                        fontFamily: headingClasses.fontFamily,
                        fontWeight: headingClasses.fontWeight,
                        fontSize: 'var(--font-size-h2)',
                        color: getColor('text'),
                    }"
                >
                    {{ tytul }}
                </h2>
            </div>
            <div
                v-if="tresc"
                v-html="tresc"
                class="prose prose-lg max-w-none"
                :style="{
                    fontSize: 'var(--font-size-base)',
                    color: getColor('text'),
                }"
            ></div>
            <Link
                v-if="przyciskTekst"
                :href="przyciskLink || '#'"
                :class="buttonClasses"
                :style="btnStyle"
                class="w-fit hover:opacity-90 transition-opacity"
            >
                {{ przyciskTekst }}
            </Link>
        </div>

        <!-- Image -->
        <div class="flex-1">
            <img
                v-if="obraz"
                :src="obraz"
                alt=""
                class="w-full rounded-tr-2xl rounded-bl-2xl shadow-lg object-cover"
            />
            <div
                v-else
                class="w-full aspect-video rounded-tr-2xl rounded-bl-2xl bg-zinc-100 flex items-center justify-center"
            >
                <svg class="w-16 h-16 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z" />
                </svg>
            </div>
        </div>
    </div>
</template>
