<!--
component_name: "Kontakt"
category: "Treść"
-->
<script setup>
import { computed } from "vue";
import { useTheme } from "@/composables/useTheme";

const props = defineProps({
    tytul: String, // name: Tytuł
    opis: String, // type: textarea | name: Opis
    adres: String, // type: textarea | name: Adres
    telefon: String, // name: Telefon
    email: String, // name: Email
    godzinyOtwarcia: String, // type: textarea | name: Godziny otwarcia
    mapUrl: String, // name: Link do mapy Google
    pokazIkony: Boolean, // name: Pokaż ikony
});

const { headingClasses, bodyClasses, buttonClasses, getColor, getSpacing, getBorderRadius } = useTheme();

const sectionStyle = computed(() => ({
    paddingTop: getSpacing("section"),
    paddingBottom: getSpacing("section"),
}));

const contactItems = computed(() => {
    const items = [];
    if (props.adres) {
        items.push({
            icon: "M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z",
            label: "Adres",
            value: props.adres,
            href: props.mapUrl || null,
        });
    }
    if (props.telefon) {
        items.push({
            icon: "M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z",
            label: "Telefon",
            value: props.telefon,
            href: `tel:${props.telefon.replace(/\s/g, "")}`,
        });
    }
    if (props.email) {
        items.push({
            icon: "M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z",
            label: "Email",
            value: props.email,
            href: `mailto:${props.email}`,
        });
    }
    if (props.godzinyOtwarcia) {
        items.push({
            icon: "M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z",
            label: "Godziny otwarcia",
            value: props.godzinyOtwarcia,
            href: null,
        });
    }
    return items;
});
</script>

<template>
    <div :style="sectionStyle">
        <div class="text-center mb-10" v-if="tytul || opis">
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
            <p
                v-if="opis"
                class="mt-4 max-w-2xl mx-auto"
                :style="{
                    fontFamily: bodyClasses.fontFamily,
                    fontSize: 'var(--font-size-body)',
                    color: getColor('text-secondary'),
                }"
            >
                {{ opis }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-3xl mx-auto">
            <div
                v-for="(item, index) in contactItems"
                :key="index"
                class="flex gap-4 p-6 transition-shadow duration-300 hover:shadow-md"
                :style="{
                    backgroundColor: getColor('background-secondary') || '#f9fafb',
                    borderRadius: getBorderRadius('lg'),
                }"
            >
                <div
                    v-if="pokazIkony !== false"
                    class="flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-full"
                    :style="{ backgroundColor: getColor('primary') + '15' }"
                >
                    <svg
                        class="w-6 h-6"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        :style="{ color: getColor('primary') }"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                            :d="item.icon"
                        />
                    </svg>
                </div>
                <div>
                    <p
                        class="font-medium mb-1"
                        :style="{
                            fontSize: 'var(--font-size-small)',
                            color: getColor('text-secondary'),
                        }"
                    >
                        {{ item.label }}
                    </p>
                    <component
                        :is="item.href ? 'a' : 'span'"
                        :href="item.href"
                        :target="item.href?.startsWith('http') ? '_blank' : undefined"
                        class="whitespace-pre-line"
                        :class="item.href ? 'hover:underline' : ''"
                        :style="{
                            fontFamily: bodyClasses.fontFamily,
                            fontSize: 'var(--font-size-body)',
                            color: item.href ? getColor('primary') : getColor('text'),
                        }"
                    >
                        {{ item.value }}
                    </component>
                </div>
            </div>
        </div>
    </div>
</template>
