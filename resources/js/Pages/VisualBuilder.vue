<script setup>
import { ref, computed } from "vue";
import { Head, router, usePage } from "@inertiajs/vue3";
import { v4 as uuidv4 } from "uuid";
import ComponentsList from "../Components/VisualBuilder/ComponentsList.vue";
import ComponentEditor from "../Components/VisualBuilder/ComponentEditor.vue";
import PreviewPanel from "../Components/VisualBuilder/PreviewPanel.vue";

const props = defineProps({
    page: Object,
    content: Array,
    availableComponents: Array,
});

const pageContent = ref([...props.content]);
const selectedBlockIndex = ref(null);
const isSaving = ref(false);

const selectedBlock = computed(() => {
    if (selectedBlockIndex.value !== null) {
        return pageContent.value[selectedBlockIndex.value];
    }
    return null;
});

const addComponent = (component) => {
    const newBlock = {
        type: "component",
        data: {
            uuid: uuidv4(),
            component_id: component.id,
            component_name: component.component_name,
            fields_data: {},
        },
    };

    pageContent.value.push(newBlock);
    selectedBlockIndex.value = pageContent.value.length - 1;
};

const deleteBlock = (index) => {
    pageContent.value.splice(index, 1);
    if (selectedBlockIndex.value === index) {
        selectedBlockIndex.value = null;
    } else if (selectedBlockIndex.value > index) {
        selectedBlockIndex.value--;
    }
};

const moveBlock = (fromIndex, toIndex) => {
    const block = pageContent.value.splice(fromIndex, 1)[0];
    pageContent.value.splice(toIndex, 0, block);

    if (selectedBlockIndex.value === fromIndex) {
        selectedBlockIndex.value = toIndex;
    } else if (selectedBlockIndex.value === toIndex) {
        selectedBlockIndex.value =
            fromIndex < toIndex ? toIndex - 1 : toIndex + 1;
    }
};

const selectBlock = (index) => {
    selectedBlockIndex.value = index;
};

const updateBlockData = (data) => {
    if (selectedBlockIndex.value !== null) {
        pageContent.value[selectedBlockIndex.value].data.fields_data = data;
    }
};

const saveChanges = async () => {
    isSaving.value = true;

    try {
        // Get CSRF token from meta tag
        const token = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content");

        const response = await fetch(`/api/visual-builder/${props.page.id}`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": token,
                "X-Requested-With": "XMLHttpRequest",
            },
            body: JSON.stringify({
                content: pageContent.value,
            }),
        });

        if (!response.ok) {
            throw new Error("Failed to save changes");
        }

        const result = await response.json();

        // Show success message
        alert("Changes saved successfully!");
    } catch (error) {
        console.error("Error saving changes:", error);
        alert("Error saving changes. Please try again.");
    } finally {
        isSaving.value = false;
    }
};

const exitBuilder = () => {
    window.close();
};
</script>

<template>
    <Head>
        <title>Visual Builder - {{ page.title }}</title>
    </Head>

    <div class="visual-builder h-screen flex flex-col bg-gray-50">
        <!-- Header -->
        <header
            class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between shadow-sm"
        >
            <div class="flex items-center gap-4">
                <h1 class="text-xl font-semibold text-gray-900">
                    Visual Builder
                </h1>
                <span class="text-sm text-gray-500">{{ page.title }}</span>
            </div>

            <div class="flex items-center gap-3">
                <button
                    @click="saveChanges"
                    :disabled="isSaving"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                >
                    {{ isSaving ? "Saving..." : "Save Changes" }}
                </button>
                <button
                    @click="exitBuilder"
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors"
                >
                    Exit
                </button>
            </div>
        </header>

        <!-- Main Content -->
        <div class="flex-1 flex overflow-hidden">
            <!-- Left Sidebar - Components List -->
            <ComponentsList
                :available-components="availableComponents"
                :page-content="pageContent"
                :selected-index="selectedBlockIndex"
                @add-component="addComponent"
                @select-block="selectBlock"
                @delete-block="deleteBlock"
                @move-block="moveBlock"
            />

            <!-- Center - Preview -->
            <PreviewPanel
                :page="page"
                :content="pageContent"
                :selected-index="selectedBlockIndex"
                @select-block="selectBlock"
            />

            <!-- Right Sidebar - Component Editor -->
            <ComponentEditor
                :selected-block="selectedBlock"
                :available-components="availableComponents"
                @update="updateBlockData"
            />
        </div>
    </div>
</template>

<style scoped>
.visual-builder {
    font-family:
        -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue",
        Arial, sans-serif;
}
</style>
