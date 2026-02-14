<script setup>
import { ref, onMounted } from "vue";
import { useForm } from "@inertiajs/vue3";
import { useTheme } from "@/composables/useTheme";
import axios from "axios";

const props = defineProps({
    handle: {
        type: String,
        required: true,
    },
});

const {
    headingClasses,
    bodyClasses,
    buttonClasses,
    getColor,
    getBorderRadius,
    getSpacing,
} = useTheme();

const formData = ref(null);
const loading = ref(true);
const form = ref(null);

onMounted(async () => {
    try {
        const response = await axios.get(`/api/forms/${props.handle}`);
        formData.value = response.data;

        // Inicjalizujemy useForm dynamicznie po pobraniu schematu
        const fields = {};
        formData.value.schema.forEach((field) => {
            fields[field.name] = field.type === "checkbox" ? false : "";
        });

        form.value = useForm(fields);
    } catch (error) {
        console.error("Błąd ładowania formularza:", error);
    } finally {
        loading.value = false;
    }
});

const submit = () => {
    form.value.post(route("forms.submit", props.handle), {
        preserveScroll: true,
        onSuccess: () => form.value.reset(),
    });
};
</script>

<template>
    <div
        v-if="loading"
        class="animate-pulse p-8 text-center"
        :style="{
            backgroundColor: getColor('background-secondary') || '#f9fafb',
            borderRadius: getBorderRadius('lg'),
            color: getColor('text-secondary'),
            fontFamily: bodyClasses.fontFamily,
        }"
    >
        Ładowanie formularza...
    </div>

    <div v-else-if="formData">
        <h3
            v-if="formData.name"
            class="mb-6"
            :style="{
                fontFamily: headingClasses.fontFamily,
                fontWeight: headingClasses.fontWeight,
                fontSize: 'var(--font-size-h3)',
                color: getColor('text'),
            }"
        >
            {{ formData.name }}
        </h3>

        <div
            v-if="form.recentlySuccessful"
            class="mb-6 p-4 flex items-center gap-3"
            :style="{
                backgroundColor: (getColor('success') || '#22c55e') + '10',
                color: getColor('success') || '#22c55e',
                borderRadius: getBorderRadius('md'),
                border:
                    '1px solid ' + (getColor('success') || '#22c55e') + '30',
            }"
        >
            <svg
                class="w-5 h-5 flex-shrink-0"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M5 13l4 4L19 7"
                />
            </svg>
            <span
                class="text-sm"
                :style="{ fontFamily: bodyClasses.fontFamily }"
            >
                {{ formData.success_message }}
            </span>
        </div>

        <form @submit.prevent="submit" class="space-y-5">
            <div v-for="field in formData.schema" :key="field.name">
                <label
                    v-if="field.type !== 'checkbox'"
                    :for="field.name"
                    class="block text-sm font-medium mb-1.5"
                    :style="{
                        color: getColor('text'),
                        fontFamily: bodyClasses.fontFamily,
                    }"
                >
                    {{ field.label }}
                    <span
                        v-if="field.required"
                        :style="{ color: getColor('error') || '#ef4444' }"
                        >*</span
                    >
                </label>

                <input
                    v-if="['text', 'email'].includes(field.type)"
                    :type="field.type"
                    v-model="form[field.name]"
                    :id="field.name"
                    class="w-full px-4 py-3 outline-none transition-all duration-200"
                    :style="{
                        borderRadius: getBorderRadius('md'),
                        border:
                            '1px solid ' +
                            (form.errors[field.name]
                                ? getColor('error') || '#ef4444'
                                : (getColor('text-secondary') || '#d1d5db') +
                                  '40'),
                        fontFamily: bodyClasses.fontFamily,
                        fontSize: 'var(--font-size-base)',
                        color: getColor('text'),
                        backgroundColor: getColor('background') || '#ffffff',
                    }"
                    @focus="
                        $event.target.style.borderColor = getColor('primary');
                        $event.target.style.boxShadow =
                            '0 0 0 3px ' +
                            (getColor('primary') || '#6366f1') +
                            '20';
                    "
                    @blur="
                        $event.target.style.borderColor = form.errors[
                            field.name
                        ]
                            ? getColor('error') || '#ef4444'
                            : (getColor('text-secondary') || '#d1d5db') + '40';
                        $event.target.style.boxShadow = 'none';
                    "
                />

                <textarea
                    v-else-if="field.type === 'textarea'"
                    v-model="form[field.name]"
                    :id="field.name"
                    rows="4"
                    class="w-full px-4 py-3 outline-none transition-all duration-200 resize-y"
                    :style="{
                        borderRadius: getBorderRadius('md'),
                        border:
                            '1px solid ' +
                            (form.errors[field.name]
                                ? getColor('error') || '#ef4444'
                                : (getColor('text-secondary') || '#d1d5db') +
                                  '40'),
                        fontFamily: bodyClasses.fontFamily,
                        fontSize: 'var(--font-size-base)',
                        color: getColor('text'),
                        backgroundColor: getColor('background') || '#ffffff',
                    }"
                    @focus="
                        $event.target.style.borderColor = getColor('primary');
                        $event.target.style.boxShadow =
                            '0 0 0 3px ' +
                            (getColor('primary') || '#6366f1') +
                            '20';
                    "
                    @blur="
                        $event.target.style.borderColor = form.errors[
                            field.name
                        ]
                            ? getColor('error') || '#ef4444'
                            : (getColor('text-secondary') || '#d1d5db') + '40';
                        $event.target.style.boxShadow = 'none';
                    "
                ></textarea>

                <label
                    v-else-if="field.type === 'checkbox'"
                    :for="field.name"
                    class="flex items-center gap-3 cursor-pointer select-none py-1"
                >
                    <div class="relative flex-shrink-0">
                        <input
                            type="checkbox"
                            v-model="form[field.name]"
                            :id="field.name"
                            class="sr-only peer"
                        />
                        <div
                            class="w-5 h-5 border-2 transition-all duration-200 flex items-center justify-center peer-checked:border-transparent"
                            :style="{
                                borderRadius:
                                    getBorderRadius('sm') || '0.25rem',
                                borderColor:
                                    (getColor('text-secondary') || '#d1d5db') +
                                    '60',
                                backgroundColor: form[field.name]
                                    ? getColor('primary')
                                    : 'transparent',
                            }"
                        >
                            <svg
                                v-if="form[field.name]"
                                class="w-3.5 h-3.5 text-white"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="3"
                                    d="M5 13l4 4L19 7"
                                />
                            </svg>
                        </div>
                    </div>
                    <span
                        class="text-sm"
                        :style="{
                            color: getColor('text-secondary'),
                            fontFamily: bodyClasses.fontFamily,
                        }"
                    >
                        {{ field.label }}
                    </span>
                </label>

                <p
                    v-if="form.errors[field.name]"
                    class="text-xs mt-1.5 flex items-center gap-1"
                    :style="{ color: getColor('error') || '#ef4444' }"
                >
                    <svg
                        class="w-3.5 h-3.5 flex-shrink-0"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                        />
                    </svg>
                    {{ form.errors[field.name] }}
                </p>
            </div>

            <button
                type="submit"
                :disabled="form.processing"
                :class="buttonClasses"
                class="mt-2 disabled:opacity-50 disabled:cursor-not-allowed"
                :style="{
                    backgroundColor: getColor('primary'),
                    color: '#ffffff',
                }"
            >
                <span v-if="form.processing" class="flex items-center gap-2">
                    <svg
                        class="animate-spin w-4 h-4"
                        fill="none"
                        viewBox="0 0 24 24"
                    >
                        <circle
                            class="opacity-25"
                            cx="12"
                            cy="12"
                            r="10"
                            stroke="currentColor"
                            stroke-width="4"
                        ></circle>
                        <path
                            class="opacity-75"
                            fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
                        ></path>
                    </svg>
                    Wysyłanie...
                </span>
                <span v-else>{{ formData.submit_label }}</span>
            </button>
        </form>
    </div>
</template>
