<!--
component_name: "FAQ"
category: "Treść"
-->
<script setup>
import { ref, computed } from "vue";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    tytul: String, // name: Tytuł
    podtytul: String, // name: Podtytuł
    pytanie1: String, // name: Pytanie 1
    odpowiedz1: String, // type: textarea | name: Odpowiedź 1
    pytanie2: String, // name: Pytanie 2
    odpowiedz2: String, // type: textarea | name: Odpowiedź 2
    pytanie3: String, // name: Pytanie 3
    odpowiedz3: String, // type: textarea | name: Odpowiedź 3
    pytanie4: String, // name: Pytanie 4
    odpowiedz4: String, // type: textarea | name: Odpowiedź 4
    pytanie5: String, // name: Pytanie 5
    odpowiedz5: String, // type: textarea | name: Odpowiedź 5
    pytanie6: String, // name: Pytanie 6
    odpowiedz6: String, // type: textarea | name: Odpowiedź 6
});

const { headingClasses, getColor, getSpacing } = useTheme();

const items = computed(() => {
    const result = [];
    for (let i = 1; i <= 6; i++) {
        const q = props[`pytanie${i}`];
        const a = props[`odpowiedz${i}`];
        if (q) result.push({ question: q, answer: a || "" });
    }
    return result;
});

const openIndex = ref(null);

const toggle = (index) => {
    openIndex.value = openIndex.value === index ? null : index;
};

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

        <div class="max-w-3xl mx-auto flex flex-col gap-3">
            <div
                v-for="(item, index) in items"
                :key="index"
                class="border overflow-hidden transition-all"
                :style="{
                    borderRadius: 'var(--border-radius-md)',
                    borderColor: getColor('text-secondary') + '33',
                }"
            >
                <button
                    @click="toggle(index)"
                    class="w-full flex items-center justify-between p-5 text-left cursor-pointer hover:bg-black/5 transition-colors"
                >
                    <span
                        :style="{
                            fontWeight: headingClasses.fontWeight,
                            fontSize: 'var(--font-size-base)',
                            color: getColor('text'),
                        }"
                    >
                        {{ item.question }}
                    </span>
                    <svg
                        class="w-5 h-5 flex-shrink-0 transition-transform duration-300"
                        :class="{ 'rotate-180': openIndex === index }"
                        :style="{ color: getColor('text-secondary') }"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div
                    class="overflow-hidden transition-all duration-300"
                    :style="{ maxHeight: openIndex === index ? '500px' : '0px' }"
                >
                    <p
                        class="px-5 pb-5 leading-relaxed"
                        :style="{
                            fontSize: 'var(--font-size-base)',
                            color: getColor('text-secondary'),
                        }"
                    >
                        {{ item.answer }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>
