<script setup>
import { ref, watch, computed } from 'vue';

const props = defineProps({
    selectedBlock: Object,
    availableComponents: Array,
});

const emit = defineEmits(['update']);

const formData = ref({});

// Watch for selected block changes
watch(() => props.selectedBlock, (newBlock) => {
    if (newBlock) {
        formData.value = { ...(newBlock.data?.fields_data || {}) };
    } else {
        formData.value = {};
    }
}, { immediate: true, deep: true });

const componentSchema = computed(() => {
    if (!props.selectedBlock || !props.availableComponents) {
        return null;
    }
    
    const component = props.availableComponents.find(
        c => c.id === props.selectedBlock.data?.component_id
    );
    
    return component?.schema || null;
});

const handleUpdate = () => {
    emit('update', formData.value);
};

const getFieldType = (field) => {
    // Map Filament field types to HTML input types
    const typeMap = {
        'text': 'text',
        'textarea': 'textarea',
        'number': 'number',
        'email': 'email',
        'url': 'url',
        'date': 'date',
        'checkbox': 'checkbox',
        'toggle': 'checkbox',
        'select': 'select',
        'radio': 'radio',
        'colorPicker': 'color',
        'richEditor': 'richtext',
        'markdown': 'textarea',
    };
    
    return typeMap[field.type] || 'text';
};
</script>

<template>
    <div class="w-80 bg-white border-l border-gray-200 flex flex-col">
        <div v-if="!selectedBlock" class="flex-1 flex items-center justify-center p-8 text-center">
            <div class="text-gray-400">
                <svg class="mx-auto h-12 w-12 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <p class="text-sm font-medium">No block selected</p>
                <p class="text-xs mt-1">Select a block to edit its properties</p>
            </div>
        </div>

        <div v-else class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <div class="px-4 py-3 border-b border-gray-200">
                <h3 class="text-sm font-semibold text-gray-900">
                    {{ selectedBlock.data?.component_name || 'Edit Block' }}
                </h3>
                <p class="text-xs text-gray-500 mt-1">
                    Configure block settings
                </p>
            </div>

            <!-- Form Fields -->
            <div class="flex-1 overflow-y-auto p-4">
                <div v-if="!componentSchema || !componentSchema.length" class="text-center py-8 text-gray-400">
                    <p class="text-sm">No editable fields</p>
                </div>

                <div v-else class="space-y-4">
                    <div
                        v-for="field in componentSchema"
                        :key="field.name"
                        class="form-group"
                    >
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            {{ field.label }}
                            <span v-if="field.required" class="text-red-500">*</span>
                        </label>

                        <!-- Text Input -->
                        <input
                            v-if="['text', 'email', 'url', 'number', 'date', 'color'].includes(getFieldType(field))"
                            v-model="formData[field.name]"
                            :type="getFieldType(field)"
                            :placeholder="field.placeholder"
                            @input="handleUpdate"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />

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
                                {{ field.helperText || 'Enable' }}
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
                        <textarea
                            v-else-if="getFieldType(field) === 'richtext'"
                            v-model="formData[field.name]"
                            :placeholder="field.placeholder"
                            @input="handleUpdate"
                            rows="8"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm font-mono focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />

                        <!-- Helper Text -->
                        <p v-if="field.helperText && getFieldType(field) !== 'checkbox'" class="text-xs text-gray-500 mt-1">
                            {{ field.helperText }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="px-4 py-3 border-t border-gray-200 bg-gray-50">
                <div class="flex items-center justify-between text-xs text-gray-500">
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
