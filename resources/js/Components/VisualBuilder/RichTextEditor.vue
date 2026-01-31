<script setup>
import { ref, watch } from "vue";
import { QuillEditor } from "@vueup/vue-quill";
import "@vueup/vue-quill/dist/vue-quill.snow.css";

const props = defineProps({
    modelValue: String,
    placeholder: String,
});

const emit = defineEmits(["update:modelValue"]);

const content = ref(props.modelValue || "");

watch(
    () => props.modelValue,
    (newValue) => {
        if (newValue !== content.value) {
            content.value = newValue || "";
        }
    },
);

const handleUpdate = () => {
    emit("update:modelValue", content.value);
};

const toolbarOptions = [
    [{ header: [1, 2, 3, false] }],
    ["bold", "italic", "underline", "strike"],
    [{ list: "ordered" }, { list: "bullet" }],
    [{ color: [] }, { background: [] }],
    [{ align: [] }],
    ["link"],
    ["clean"],
];
</script>

<template>
    <div class="rich-text-editor">
        <QuillEditor
            v-model:content="content"
            :placeholder="placeholder || 'Enter text...'"
            theme="snow"
            :toolbar="toolbarOptions"
            @update:content="handleUpdate"
            content-type="html"
        />
    </div>
</template>

<style>
.rich-text-editor .ql-container {
    font-size: 14px;
    min-height: 200px;
}

.rich-text-editor .ql-editor {
    min-height: 200px;
}

.rich-text-editor .ql-toolbar {
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
    background: #f9fafb;
    border-color: #d1d5db;
}

.rich-text-editor .ql-container {
    border-bottom-left-radius: 8px;
    border-bottom-right-radius: 8px;
    border-color: #d1d5db;
}

.rich-text-editor .ql-editor:focus {
    outline: none;
}
</style>
