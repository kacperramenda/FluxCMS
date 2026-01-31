<script setup>
import { ref, watch, computed } from "vue";
import RichTextEditor from "./RichTextEditor.vue";

const props = defineProps({
    selectedBlock: Object,
    availableComponents: Array,
});

const emit = defineEmits(["update"]);

const formData = ref({});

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
            alert("Error uploading file. Please try again.");
        });
};
</script>

<template>
    <div class="w-80 bg-white border-l border-gray-200 flex flex-col">
        <div
            v-if="!selectedBlock"
            class="flex-1 flex items-center justify-center p-8 text-center"
        >
            <div class="text-gray-400">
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
                <p class="text-sm font-medium">No block selected</p>
                <p class="text-xs mt-1">
                    Select a block to edit its properties
                </p>
            </div>
        </div>

        <div v-else class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <div class="px-4 py-3 border-b border-gray-200">
                <h3 class="text-sm font-semibold text-gray-900">
                    {{ selectedBlock.data?.component_name || "Edit Block" }}
                </h3>
                <p class="text-xs text-gray-500 mt-1">
                    Configure block settings
                </p>
            </div>

            <!-- Form Fields -->
            <div class="flex-1 overflow-y-auto p-4">
                <div
                    v-if="!componentSchema || !componentSchema.length"
                    class="text-center py-8 text-gray-400"
                >
                    <p class="text-sm">No editable fields</p>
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
                            class="pt-4 pb-2 border-t border-gray-200 mt-2"
                        >
                            <h4
                                class="text-xs font-semibold text-gray-500 uppercase tracking-wider"
                            >
                                {{ field.label }}
                            </h4>
                        </div>

                        <template v-else>
                            <label
                                class="block text-sm font-medium text-gray-700 mb-1"
                            >
                                {{ field.label }}
                                <span v-if="field.required" class="text-red-500"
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
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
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
                                    class="h-10 w-16 border border-gray-300 rounded cursor-pointer"
                                />
                                <input
                                    v-model="formData[field.name]"
                                    type="text"
                                    :placeholder="
                                        field.placeholder || '#000000'
                                    "
                                    @input="handleUpdate"
                                    class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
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
                                        class="w-full h-32 object-cover rounded-lg border border-gray-300"
                                    />
                                    <button
                                        @click="
                                            formData[field.name] = '';
                                            handleUpdate();
                                        "
                                        class="absolute top-2 right-2 bg-red-500 text-white p-1 rounded opacity-0 group-hover:opacity-100 transition-opacity"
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
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                                />
                            </div>

                            <!-- Textarea -->
                            <textarea
                                v-else-if="getFieldType(field) === 'textarea'"
                                v-model="formData[field.name]"
                                :placeholder="field.placeholder"
                                @input="handleUpdate"
                                rows="4"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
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
                                    class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                                />
                                <span class="ml-2 text-sm text-gray-600">
                                    {{ field.helperText || "Enable" }}
                                </span>
                            </label>

                            <!-- Select -->
                            <select
                                v-else-if="getFieldType(field) === 'select'"
                                v-model="formData[field.name]"
                                @change="handleUpdate"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                            >
                                <option value="">Select an option</option>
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
                                class="text-xs text-gray-500 mt-1"
                            >
                                {{ field.helperText }}
                            </p>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="px-4 py-3 border-t border-gray-200 bg-gray-50">
                <div
                    class="flex items-center justify-between text-xs text-gray-500"
                >
                    <span>Changes auto-save</span>
                    <button
                        @click="formData = {}"
                        class="text-blue-600 hover:text-blue-700 font-medium"
                    >
                        Reset
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
