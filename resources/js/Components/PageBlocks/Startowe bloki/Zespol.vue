<!--
component_name: "Zespół"
category: "Treść"
-->
<script setup>
import { computed } from "vue";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    tytul: String, // name: Tytuł
    podtytul: String, // name: Podtytuł
    osoba1Imie: String, // name: Osoba 1 - Imię i nazwisko
    osoba1Stanowisko: String, // name: Osoba 1 - Stanowisko
    osoba1Zdjecie: String, // type: image | name: Osoba 1 - Zdjęcie
    osoba2Imie: String, // name: Osoba 2 - Imię i nazwisko
    osoba2Stanowisko: String, // name: Osoba 2 - Stanowisko
    osoba2Zdjecie: String, // type: image | name: Osoba 2 - Zdjęcie
    osoba3Imie: String, // name: Osoba 3 - Imię i nazwisko
    osoba3Stanowisko: String, // name: Osoba 3 - Stanowisko
    osoba3Zdjecie: String, // type: image | name: Osoba 3 - Zdjęcie
    osoba4Imie: String, // name: Osoba 4 - Imię i nazwisko
    osoba4Stanowisko: String, // name: Osoba 4 - Stanowisko
    osoba4Zdjecie: String, // type: image | name: Osoba 4 - Zdjęcie
});

const { headingClasses, getColor, getSpacing } = useTheme();

const members = computed(() => {
    const items = [];
    for (let i = 1; i <= 4; i++) {
        const name = props[`osoba${i}Imie`];
        if (!name) continue;
        items.push({
            name,
            role: props[`osoba${i}Stanowisko`] || "",
            photo: props[`osoba${i}Zdjecie`] || null,
        });
    }
    return items;
});

const sectionStyle = computed(() => ({
    paddingTop: getSpacing("section"),
    paddingBottom: getSpacing("section"),
}));
</script>

<template>
    <div :style="sectionStyle">
        <div class="text-center mb-12" v-if="tytul || podtytul">
            <p
                v-if="podtytul"
                class="uppercase tracking-wide mb-3"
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

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <div
                v-for="(member, index) in members"
                :key="index"
                class="flex flex-col items-center text-center"
            >
                <img
                    v-if="member.photo"
                    :src="member.photo"
                    :alt="member.name"
                    class="w-40 h-40 rounded-full object-cover mb-4 shadow-md"
                />
                <div
                    v-else
                    class="w-40 h-40 rounded-full flex items-center justify-center mb-4 text-white text-4xl font-bold shadow-md"
                    :style="{ backgroundColor: getColor('primary') }"
                >
                    {{ member.name?.charAt(0)?.toUpperCase() || '?' }}
                </div>
                <h3
                    :style="{
                        fontSize: 'var(--font-size-h5)',
                        fontWeight: headingClasses.fontWeight,
                        color: getColor('text'),
                    }"
                >
                    {{ member.name }}
                </h3>
                <p
                    v-if="member.role"
                    class="mt-1"
                    :style="{
                        fontSize: 'var(--font-size-small)',
                        color: getColor('text-secondary'),
                    }"
                >
                    {{ member.role }}
                </p>
            </div>
        </div>
    </div>
</template>
