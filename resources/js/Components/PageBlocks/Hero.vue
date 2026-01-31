<script setup>
import { Link } from "@inertiajs/vue3";
import { computed } from "vue";

const props = defineProps({
    label: String, // name: Etykieta
    title: String, // name: Tytuł
    subtitle: String, // name: Podtytuł | type: textarea
    ctaText: String, // name: Tekst przycisku
    ctaLink: String, // name: Link przycisku
    ctaSecondaryText: String, // name: Tekst drugiego przycisku
    ctaSecondaryLink: String, // name: Link drugiego przycisku
    textColor: { type: String, default: "#ffffff" }, // type: color | name: Kolor tekstu
    backgroundImage: String, // type: image | name: Zdjęcie tła
    overlayOpacity: { type: String, default: "0.5" }, // name: Przezroczystość nakładki
    alignment: { type: String, default: "left" }, // name: Wyrównanie
});

const sectionStyle = computed(() => ({
    color: props.textColor,
    // Paddingi
    paddingTop: props.paddingTop || "5rem",
    paddingBottom: props.paddingBottom || "5rem",
    paddingLeft: props.paddingLeft || "0",
    paddingRight: props.paddingRight || "0",
    // Marginesy
    marginTop: props.marginTop || "0",
    marginBottom: props.marginBottom || "0",
    marginLeft: props.marginLeft || "0",
    marginRight: props.marginRight || "0",
}));

const alignmentClass = computed(
    () =>
        ({
            left: "text-left items-start",
            center: "text-center items-center mx-auto",
            right: "text-right items-end ml-auto",
        })[props.alignment] || "text-left items-start",
);
</script>

<template>
    <section
        class="relative min-h-[70vh] flex items-center overflow-hidden"
        :style="sectionStyle"
    >
        <div v-if="backgroundImage" class="absolute inset-0 z-0">
            <img
                :src="'/storage/' + backgroundImage"
                class="w-full h-full object-cover"
                alt=""
            />
            <div
                class="absolute inset-0 bg-black"
                :style="{ opacity: overlayOpacity }"
            ></div>
        </div>

        <div class="container mx-auto relative z-10 px-6">
            <div :class="['flex flex-col max-w-3xl w-full', alignmentClass]">
                <span
                    v-if="label"
                    class="uppercase tracking-widest text-sm font-bold mb-4 opacity-80"
                >
                    {{ label }}
                </span>
                <h1
                    v-if="title"
                    class="text-4xl md:text-6xl font-black tracking-tighter mb-6 leading-tight"
                >
                    {{ title }}
                </h1>
                <p
                    v-if="subtitle"
                    class="text-lg md:text-xl mb-10 opacity-90 leading-relaxed"
                >
                    {{ subtitle }}
                </p>

                <div
                    v-if="ctaText || ctaSecondaryText"
                    class="flex flex-wrap gap-4"
                >
                    <Link
                        v-if="ctaText"
                        :href="ctaLink || '#'"
                        class="px-8 py-4 bg-white text-zinc-900 font-bold rounded-lg hover:bg-zinc-200 transition shadow-lg"
                    >
                        {{ ctaText }}
                    </Link>
                    <Link
                        v-if="ctaSecondaryText"
                        :href="ctaSecondaryLink || '#'"
                        class="px-8 py-4 border-2 font-bold rounded-lg transition"
                        :style="{ borderColor: textColor, color: textColor }"
                    >
                        {{ ctaSecondaryText }}
                    </Link>
                </div>
            </div>
        </div>
    </section>
</template>
