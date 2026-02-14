<!--
component_name: "Opinie klientów"
category: "Treść"
-->
<script setup>
import { computed } from "vue";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    tytul: String, // name: Tytuł
    podtytul: String, // name: Podtytuł
    opinia1Tresc: String, // type: textarea | name: Opinia 1 - Treść
    opinia1Autor: String, // name: Opinia 1 - Autor
    opinia1Stanowisko: String, // name: Opinia 1 - Stanowisko
    opinia1Zdjecie: String, // type: image | name: Opinia 1 - Zdjęcie
    opinia2Tresc: String, // type: textarea | name: Opinia 2 - Treść
    opinia2Autor: String, // name: Opinia 2 - Autor
    opinia2Stanowisko: String, // name: Opinia 2 - Stanowisko
    opinia2Zdjecie: String, // type: image | name: Opinia 2 - Zdjęcie
    opinia3Tresc: String, // type: textarea | name: Opinia 3 - Treść
    opinia3Autor: String, // name: Opinia 3 - Autor
    opinia3Stanowisko: String, // name: Opinia 3 - Stanowisko
    opinia3Zdjecie: String, // type: image | name: Opinia 3 - Zdjęcie
});

const { headingClasses, getColor, getSpacing } = useTheme();

const testimonials = computed(() => {
    const items = [];
    for (let i = 1; i <= 3; i++) {
        const content = props[`opinia${i}Tresc`];
        if (!content) continue;
        items.push({
            content,
            author: props[`opinia${i}Autor`] || "",
            role: props[`opinia${i}Stanowisko`] || "",
            photo: props[`opinia${i}Zdjecie`] || null,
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

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div
                v-for="(t, index) in testimonials"
                :key="index"
                class="flex flex-col p-8 border shadow-sm hover:shadow-md transition-shadow"
                :style="{
                    borderRadius: 'var(--border-radius-lg)',
                    borderColor: getColor('text-secondary') + '33',
                }"
            >
                <div class="flex text-yellow-400 mb-4">
                    <svg v-for="i in 5" :key="i" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                </div>
                <p
                    class="mb-6 leading-relaxed italic flex-1"
                    :style="{
                        fontSize: 'var(--font-size-base)',
                        color: getColor('text'),
                    }"
                >
                    "{{ t.content }}"
                </p>
                <div class="flex items-center gap-3 mt-auto">
                    <img
                        v-if="t.photo"
                        :src="t.photo"
                        :alt="t.author"
                        class="w-10 h-10 rounded-full object-cover"
                    />
                    <div
                        v-else
                        class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold text-sm"
                        :style="{ backgroundColor: getColor('primary') }"
                    >
                        {{ t.author?.charAt(0)?.toUpperCase() || '?' }}
                    </div>
                    <div>
                        <p
                            :style="{
                                fontWeight: headingClasses.fontWeight,
                                color: getColor('text'),
                                fontSize: 'var(--font-size-base)',
                            }"
                        >
                            {{ t.author }}
                        </p>
                        <p
                            v-if="t.role"
                            :style="{
                                color: getColor('text-secondary'),
                                fontSize: 'var(--font-size-small)',
                            }"
                        >
                            {{ t.role }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
