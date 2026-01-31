<script setup>
import { ref, watch, computed } from "vue";
import RichTextEditor from "./RichTextEditor.vue";

const props = defineProps({
    selectedBlock: Object,
    availableComponents: Array,
    isDarkMode: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(["update"]);

const formData = ref({});

// Dark mode colors
const colors = computed(() => ({
    bg: props.isDarkMode ? "#09090b" : "#ffffff",
    border: props.isDarkMode ? "#27272a" : "#e5e7eb",
    text: props.isDarkMode ? "#fafafa" : "#111827",
    textMuted: props.isDarkMode ? "#71717a" : "#6b7280",
    primary: props.isDarkMode ? "#3fb950" : "#16a34a",
    bgAlt: props.isDarkMode ? "#18181b" : "#f9fafb",
}));

// Watch for selected block changes
watch(
    () => props.selectedBlock,
    (newBlock) => {
        if (newBlock) {
            formData.value = { ...(newBlock.data?.fields_data || {}) };
        } else {
            formData.value = {};
        }
    },
    { immediate: true, deep: true },
);

const componentSchema = computed(() => {
    if (!props.selectedBlock || !props.availableComponents) {
        return null;
    }

    const component = props.availableComponents.find(
        (c) => c.id === props.selectedBlock.data?.component_id,
    );

    return component?.schema || null;
});

const componentName = computed(() => {
    if (!props.selectedBlock || !props.availableComponents) {
        return "Edytuj blok";
    }

    const component = props.availableComponents.find(
        (c) => c.id === props.selectedBlock.data?.component_id,
    );

    return (
        component?.name ||
        props.selectedBlock.data?.component_name ||
        "Edytuj blok"
    );
});

const handleUpdate = () => {
    emit("update", { ...formData.value });
};

const getFieldType = (field) => {
    // Map Filament field types to HTML input types
    const typeMap = {
        text: "text",
        textarea: "textarea",
        number: "number",
        email: "email",
        url: "url",
        date: "date",
        checkbox: "checkbox",
        toggle: "checkbox",
        select: "select",
        radio: "radio",
        color: "color",
        colorPicker: "color",
        image: "image",
        fileUpload: "image",
        rich_text: "richtext",
        richEditor: "richtext",
        markdown: "textarea",
        divider: "divider",
    };

    return typeMap[field.type] || "text";
};

const handleFileUpload = (event, fieldName) => {
    const file = event.target.files[0];
    if (!file) return;

    // Create FormData for file upload
    const uploadData = new FormData();
    uploadData.append("file", file);
    uploadData.append("directory", "page-content");

    // Get CSRF token
    const token = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute("content");

    // Upload file
    fetch("/api/upload-file", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": token,
            "X-Requested-With": "XMLHttpRequest",
        },
        body: uploadData,
    })
        .then((response) => response.json())
        .then((data) => {
            if (data.path) {
                formData.value[fieldName] = data.path;
                handleUpdate();
            }
        })
        .catch((error) => {
            console.error("Error uploading file:", error);
            alert("Błąd przesyłania pliku. Spróbuj ponownie.");
        });
};
</script>

<template>
    <div
        class="w-80 flex flex-col"
        :style="{
            backgroundColor: colors.bg,
            borderLeft: `1px solid ${colors.border}`,
        }"
    >
        <div
            v-if="!selectedBlock"
            class="flex-1 flex items-center justify-center p-8 text-center"
        >
            <div :style="{ color: colors.textMuted }">
                <svg
                    class="mx-auto h-12 w-12 mb-3"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                    />
                </svg>
                <p class="text-sm font-medium">Nie wybrano bloku</p>
                <p class="text-xs mt-1">
                    Wybierz blok aby edytować jego właściwości
                </p>
            </div>
        </div>

        <div v-else class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <div
                class="px-4 py-3"
                :style="{
                    borderBottom: `1px solid ${colors.border}`,
                }"
            >
                <h3
                    class="text-sm font-semibold"
                    :style="{ color: colors.text }"
                >
                    {{ componentName }}
                </h3>
                <p class="text-xs mt-1" :style="{ color: colors.textMuted }">
                    Konfiguruj ustawienia bloku
                </p>
            </div>

            <!-- Form Fields -->
            <div class="flex-1 overflow-y-auto p-4">
                <div
                    v-if="!componentSchema || !componentSchema.length"
                    class="text-center py-8"
                    :style="{ color: colors.textMuted }"
                >
                    <p class="text-sm">Brak pól do edycji</p>
                </div>

                <div v-else class="space-y-4">
                    <div
                        v-for="field in componentSchema"
                        :key="field.name || field.label"
                        class="form-group"
                    >
                        <!-- Divider -->
                        <div
                            v-if="getFieldType(field) === 'divider'"
                            class="pt-4 pb-2 mt-2"
                            :style="{
                                borderTop: `1px solid ${colors.border}`,
                            }"
                        >
                            <h4
                                class="text-xs font-semibold uppercase tracking-wider"
                                :style="{ color: colors.textMuted }"
                            >
                                {{ field.label }}
                            </h4>
                        </div>

                        <template v-else>
                            <label
                                class="block text-sm font-medium mb-1"
                                :style="{ color: colors.text }"
                            >
                                {{ field.label }}
                                <span
                                    v-if="field.required"
                                    style="color: #ef4444"
                                    >*</span
                                >
                            </label>

                            <!-- Text Input (excluding color) -->
                            <input
                                v-if="
                                    [
                                        'text',
                                        'email',
                                        'url',
                                        'number',
                                        'date',
                                    ].includes(getFieldType(field))
                                "
                                v-model="formData[field.name]"
                                :type="getFieldType(field)"
                                :placeholder="field.placeholder"
                                @input="handleUpdate"
                                class="w-full px-3 py-2 rounded-lg text-sm focus:outline-none focus:ring-2"
                                :style="{
                                    backgroundColor: colors.bg,
                                    border: `1px solid ${colors.border}`,
                                    color: colors.text,
                                    '--focus-ring-color': colors.primary,
                                }"
                                style="
                                    transition: all 0.2s;
                                    &:focus {
                                        box-shadow: 0 0 0 2px
                                            var(--focus-ring-color);
                                    }
                                "
                            />

                            <!-- Color Picker -->
                            <div
                                v-else-if="getFieldType(field) === 'color'"
                                class="flex gap-2"
                            >
                                <input
                                    v-model="formData[field.name]"
                                    type="color"
                                    @input="handleUpdate"
                                    class="h-10 w-16 rounded cursor-pointer"
                                    :style="{
                                        border: `1px solid ${colors.border}`,
                                    }"
                                />
                                <input
                                    v-model="formData[field.name]"
                                    type="text"
                                    :placeholder="
                                        field.placeholder || '#000000'
                                    "
                                    @input="handleUpdate"
                                    class="flex-1 px-3 py-2 rounded-lg text-sm focus:outline-none focus:ring-2"
                                    :style="{
                                        backgroundColor: colors.bg,
                                        border: `1px solid ${colors.border}`,
                                        color: colors.text,
                                    }"
                                />
                            </div>

                            <!-- Image Upload -->
                            <div
                                v-else-if="getFieldType(field) === 'image'"
                                class="space-y-2"
                            >
                                <div
                                    v-if="formData[field.name]"
                                    class="relative group"
                                >
                                    <img
                                        :src="
                                            formData[field.name].startsWith(
                                                'http',
                                            )
                                                ? formData[field.name]
                                                : `/storage/${formData[field.name]}`
                                        "
                                        class="w-full h-32 object-cover rounded-lg"
                                        :style="{
                                            border: `1px solid ${colors.border}`,
                                        }"
                                    />
                                    <button
                                        @click="
                                            formData[field.name] = '';
                                            handleUpdate();
                                        "
                                        class="absolute top-2 right-2 text-white p-1 rounded opacity-0 group-hover:opacity-100 transition-opacity"
                                        style="background-color: #ef4444"
                                        type="button"
                                    >
                                        <svg
                                            class="w-4 h-4"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12"
                                            />
                                        </svg>
                                    </button>
                                </div>
                                <input
                                    type="file"
                                    accept="image/*"
                                    @change="
                                        handleFileUpload($event, field.name)
                                    "
                                    class="w-full px-3 py-2 rounded-lg text-sm file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold"
                                    :style="{
                                        border: `1px solid ${colors.border}`,
                                        color: colors.text,
                                        backgroundColor: colors.bg,
                                    }"
                                    style="
                                        &::file-selector-button {
                                            background-color: rgba(
                                                22,
                                                163,
                                                74,
                                                0.1
                                            );
                                            color: #16a34a;
                                        }
                                        &::file-selector-button:hover {
                                            background-color: rgba(
                                                22,
                                                163,
                                                74,
                                                0.2
                                            );
                                        }
                                    "
                                />
                            </div>

                            <!-- Textarea -->
                            <textarea
                                v-else-if="getFieldType(field) === 'textarea'"
                                v-model="formData[field.name]"
                                :placeholder="field.placeholder"
                                @input="handleUpdate"
                                rows="4"
                                class="w-full px-3 py-2 rounded-lg text-sm focus:outline-none focus:ring-2"
                                :style="{
                                    backgroundColor: colors.bg,
                                    border: `1px solid ${colors.border}`,
                                    color: colors.text,
                                }"
                            />

                            <!-- Checkbox/Toggle -->
                            <label
                                v-else-if="getFieldType(field) === 'checkbox'"
                                class="flex items-center cursor-pointer"
                            >
                                <input
                                    v-model="formData[field.name]"
                                    type="checkbox"
                                    @change="handleUpdate"
                                    class="w-4 h-4 rounded"
                                    :style="{
                                        accentColor: colors.primary,
                                        border: `1px solid ${colors.border}`,
                                    }"
                                />
                                <span
                                    class="ml-2 text-sm"
                                    :style="{ color: colors.text }"
                                >
                                    {{ field.helperText || "Włącz" }}
                                </span>
                            </label>

                            <!-- Select -->
                            <select
                                v-else-if="getFieldType(field) === 'select'"
                                v-model="formData[field.name]"
                                @change="handleUpdate"
                                class="w-full px-3 py-2 rounded-lg text-sm focus:outline-none focus:ring-2"
                                :style="{
                                    backgroundColor: colors.bg,
                                    border: `1px solid ${colors.border}`,
                                    color: colors.text,
                                }"
                            >
                                <option value="">Wybierz opcję</option>
                                <option
                                    v-for="option in field.options"
                                    :key="option.value"
                                    :value="option.value"
                                >
                                    {{ option.label }}
                                </option>
                            </select>

                            <!-- Rich Text / Markdown -->
                            <RichTextEditor
                                v-else-if="getFieldType(field) === 'richtext'"
                                v-model="formData[field.name]"
                                :placeholder="field.placeholder"
                                @update:modelValue="handleUpdate"
                            />

                            <!-- Helper Text -->
                            <p
                                v-if="
                                    field.helperText &&
                                    getFieldType(field) !== 'checkbox'
                                "
                                class="text-xs mt-1"
                                :style="{ color: colors.textMuted }"
                            >
                                {{ field.helperText }}
                            </p>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div
                class="px-4 py-3"
                :style="{
                    borderTop: `1px solid ${colors.border}`,
                    backgroundColor: colors.bgAlt,
                }"
            >
                <div class="flex items-center justify-between text-xs">
                    <span :style="{ color: colors.textMuted }"
                        >Zmiany zapisują się automatycznie</span
                    >
                    <button
                        @click="formData = {}"
                        class="font-medium"
                        :style="{ color: colors.primary }"
                    >
                        Resetuj
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
