<!--
component_name: "Cennik"
category: "Treść"
-->
<script setup>
import { computed } from "vue";
import { Link } from "@inertiajs/vue3";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    tytul: String, // name: Tytuł
    podtytul: String, // name: Podtytuł
    plan1Nazwa: String, // name: Plan 1 - Nazwa
    plan1Cena: String, // name: Plan 1 - Cena
    plan1Okres: String, // name: Plan 1 - Okres (np. /mies.)
    plan1Cechy: String, // type: textarea | name: Plan 1 - Cechy (każda w nowej linii)
    plan1Link: String, // name: Plan 1 - Link przycisku
    plan2Nazwa: String, // name: Plan 2 - Nazwa
    plan2Cena: String, // name: Plan 2 - Cena
    plan2Okres: String, // name: Plan 2 - Okres (np. /mies.)
    plan2Cechy: String, // type: textarea | name: Plan 2 - Cechy (każda w nowej linii)
    plan2Link: String, // name: Plan 2 - Link przycisku
    plan2Wyroznienie: Boolean, // name: Plan 2 - Wyróżniony
    plan3Nazwa: String, // name: Plan 3 - Nazwa
    plan3Cena: String, // name: Plan 3 - Cena
    plan3Okres: String, // name: Plan 3 - Okres (np. /mies.)
    plan3Cechy: String, // type: textarea | name: Plan 3 - Cechy (każda w nowej linii)
    plan3Link: String, // name: Plan 3 - Link przycisku
});

const { headingClasses, buttonClasses, getColor, getSpacing } = useTheme();

const plans = computed(() => {
    const items = [];
    for (let i = 1; i <= 3; i++) {
        const name = props[`plan${i}Nazwa`];
        if (!name) continue;
        items.push({
            name,
            price: props[`plan${i}Cena`] || "0",
            period: props[`plan${i}Okres`] || "",
            features: (props[`plan${i}Cechy`] || "").split("\n").filter(Boolean),
            link: props[`plan${i}Link`] || "#",
            highlighted: i === 2 && props.plan2Wyroznienie,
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

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch max-w-5xl mx-auto">
            <div
                v-for="(plan, index) in plans"
                :key="index"
                class="flex flex-col p-8 border transition-shadow hover:shadow-lg"
                :style="{
                    borderRadius: 'var(--border-radius-lg)',
                    borderColor: plan.highlighted ? getColor('primary') : getColor('text-secondary') + '33',
                    borderWidth: plan.highlighted ? '2px' : '1px',
                }"
            >
                <div
                    v-if="plan.highlighted"
                    class="text-xs uppercase tracking-wide font-bold mb-4 px-3 py-1 rounded-full w-fit"
                    :style="{
                        backgroundColor: getColor('primary'),
                        color: '#ffffff',
                    }"
                >
                    Popularny
                </div>
                <h3
                    class="mb-2"
                    :style="{
                        fontSize: 'var(--font-size-h4)',
                        fontWeight: headingClasses.fontWeight,
                        color: getColor('text'),
                    }"
                >
                    {{ plan.name }}
                </h3>
                <div class="mb-6 flex items-baseline gap-1">
                    <span
                        :style="{
                            fontSize: 'var(--font-size-h2)',
                            fontWeight: headingClasses.fontWeight,
                            color: getColor('text'),
                        }"
                    >
                        {{ plan.price }} zł
                    </span>
                    <span
                        v-if="plan.period"
                        :style="{
                            fontSize: 'var(--font-size-small)',
                            color: getColor('text-secondary'),
                        }"
                    >
                        {{ plan.period }}
                    </span>
                </div>
                <ul class="flex-1 flex flex-col gap-3 mb-8">
                    <li
                        v-for="(feature, fi) in plan.features"
                        :key="fi"
                        class="flex items-center gap-2"
                        :style="{
                            fontSize: 'var(--font-size-base)',
                            color: getColor('text-secondary'),
                        }"
                    >
                        <svg class="w-5 h-5 flex-shrink-0" :style="{ color: getColor('primary') }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        {{ feature }}
                    </li>
                </ul>
                <Link
                    :href="plan.link"
                    :class="buttonClasses"
                    class="text-center hover:opacity-90 transition-opacity"
                    :style="{
                        backgroundColor: plan.highlighted ? getColor('primary') : 'transparent',
                        color: plan.highlighted ? '#ffffff' : getColor('primary'),
                        border: plan.highlighted ? 'none' : `2px solid ${getColor('primary')}`,
                    }"
                >
                    Wybierz plan
                </Link>
            </div>
        </div>
    </div>
</template>
