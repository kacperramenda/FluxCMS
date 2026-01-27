<script setup>
import { ref, onMounted } from "vue";
import { useForm } from "@inertiajs/vue3";
import axios from "axios";

const props = defineProps({
    handle: {
        type: String,
        required: true,
    },
});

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
        class="animate-pulse p-6 bg-zinc-100 rounded-xl text-center"
    >
        Ładowanie formularza...
    </div>

    <div
        v-else-if="formData"
        class="container mx-auto bg-white p-6 rounded-2xl border border-zinc-200 shadow-sm"
    >
        <h3 class="text-xl font-bold mb-4">{{ formData.name }}</h3>

        <div
            v-if="form.recentlySuccessful"
            class="mb-4 p-3 bg-green-50 text-green-700 rounded-lg border border-green-200"
        >
            {{ formData.success_message }}
        </div>

        <form @submit.prevent="submit" class="space-y-4">
            <div v-for="field in formData.schema" :key="field.name">
                <label
                    :for="field.name"
                    class="block text-sm font-medium text-zinc-700 mb-1"
                >
                    {{ field.label }}
                    <span v-if="field.required" class="text-red-500">*</span>
                </label>

                <input
                    v-if="['text', 'email'].includes(field.type)"
                    :type="field.type"
                    v-model="form[field.name]"
                    :id="field.name"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none transition"
                    :class="{ 'border-red-500': form.errors[field.name] }"
                />

                <textarea
                    v-else-if="field.type === 'textarea'"
                    v-model="form[field.name]"
                    :id="field.name"
                    rows="3"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none transition"
                    :class="{ 'border-red-500': form.errors[field.name] }"
                ></textarea>

                <div
                    v-else-if="field.type === 'checkbox'"
                    class="flex items-center gap-2"
                >
                    <input
                        type="checkbox"
                        v-model="form[field.name]"
                        :id="field.name"
                        class="w-4 h-4 rounded text-indigo-600"
                    />
                    <label :for="field.name" class="text-sm text-zinc-600">{{
                        field.label
                    }}</label>
                </div>

                <span
                    v-if="form.errors[field.name]"
                    class="text-red-500 text-xs mt-1"
                >
                    {{ form.errors[field.name] }}
                </span>
            </div>

            <button
                type="submit"
                :disabled="form.processing"
                class="w-full bg-zinc-900 text-white py-3 rounded-xl font-bold hover:bg-zinc-800 transition disabled:opacity-50"
            >
                {{ form.processing ? "Wysyłanie..." : formData.submit_label }}
            </button>
        </form>
    </div>
</template>
