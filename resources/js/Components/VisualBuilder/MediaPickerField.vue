<script setup>
import { ref, computed, watch } from "vue";

const props = defineProps({
    modelValue: [String, Number],
    fieldName: String,
    isDarkMode: Boolean,
});

const emit = defineEmits(["update:modelValue", "media-select"]);

const isModalOpen = ref(false);
const search = ref("");
const filterType = ref("images");
const mediaItems = ref([]);
const isLoading = ref(false);
const isUploading = ref(false); // Nowy stan dla uploadu
const selectedMediaId = ref(null);
const previewUrl = ref("");
const selectedMediaName = ref("");
const fileInput = ref(null); // Ref do inputa pliku

// Dark mode colors
const colors = computed(() => ({
    bg: props.isDarkMode ? "#09090b" : "#ffffff",
    bgAlt: props.isDarkMode ? "#18181b" : "#f9fafb",
    border: props.isDarkMode ? "#27272a" : "#e5e7eb",
    text: props.isDarkMode ? "#fafafa" : "#111827",
    textMuted: props.isDarkMode ? "#71717a" : "#6b7280",
    primary: props.isDarkMode ? "#3fb950" : "#16a34a",
}));

// Watch for modelValue changes
watch(
    () => props.modelValue,
    async (newValue) => {
        if (newValue) {
            if (
                typeof newValue === "string" &&
                (newValue.startsWith("http") || newValue.startsWith("/storage"))
            ) {
                previewUrl.value = newValue;
                selectedMediaName.value = "";
            } else if (typeof newValue === "number" || !isNaN(newValue)) {
                try {
                    const response = await fetch(`/api/media/${newValue}`);
                    if (response.ok) {
                        const data = await response.json();
                        previewUrl.value = data.preview_url || data.url || "";
                        selectedMediaName.value = data.name || "";
                    }
                } catch (e) {
                    console.error("Failed to fetch media:", e);
                }
            }
        } else {
            previewUrl.value = "";
            selectedMediaName.value = "";
        }
    },
    { immediate: true },
);

const openModal = async () => {
    isModalOpen.value = true;
    await loadMedia();
};

const closeModal = () => {
    isModalOpen.value = false;
};

const loadMedia = async () => {
    isLoading.value = true;
    try {
        const params = new URLSearchParams({
            search: search.value,
            filter: filterType.value,
            accepted_types: JSON.stringify(["image/*"]),
        });

        const response = await fetch(`/api/media?${params}`);
        const data = await response.json();
        mediaItems.value = data.items;
    } catch (e) {
        console.error("Failed to load media:", e);
    }
    isLoading.value = false;
};

const triggerFileUpload = () => {
    fileInput.value.click();
};

const handleFileUpload = async (event) => {
    const file = event.target.files[0];
    if (!file) return;

    isUploading.value = true;
    const formData = new FormData();
    formData.append("file", file);

    try {
        // CSRF Token dla Laravela (jeśli potrzebny)
        const token = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content");

        const response = await fetch("/api/media/upload", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": token || "",
                Accept: "application/json",
            },
            body: formData,
        });

        if (!response.ok) throw new Error("Upload failed");

        const newMedia = await response.json();

        // Dodaj nowy plik na początek listy
        mediaItems.value.unshift(newMedia);

        // Automatycznie wybierz nowy plik
        selectMedia(newMedia);
    } catch (e) {
        console.error("Upload error:", e);
        alert("Wystąpił błąd podczas przesyłania pliku.");
    } finally {
        isUploading.value = false;
        // Reset inputa, aby można było wybrać ten sam plik ponownie
        if (fileInput.value) fileInput.value.value = "";
    }
};

const selectMedia = (media) => {
    selectedMediaId.value = media.id;
    previewUrl.value = media.preview_url || media.url;
    selectedMediaName.value = media.name;
    emit("update:modelValue", media.id);
    emit("media-select", {
        id: media.id,
        url: media.preview_url || media.url,
        name: media.name,
    });
    closeModal();
};

const removeMedia = () => {
    selectedMediaId.value = null;
    previewUrl.value = "";
    selectedMediaName.value = "";
    emit("update:modelValue", null);
    emit("media-select", null);
};

watch([search, filterType], () => {
    const timeoutId = setTimeout(() => loadMedia(), 300);
    return () => clearTimeout(timeoutId);
});
</script>

<template>
    <div class="space-y-2">
        <input
            type="file"
            ref="fileInput"
            class="hidden"
            accept="image/*"
            @change="handleFileUpload"
        />

        <div
            v-if="!previewUrl"
            class="flex flex-col items-center justify-center p-6 border-2 border-dashed rounded-lg hover:border-opacity-60 transition-colors cursor-pointer"
            :style="{
                borderColor: colors.border,
                backgroundColor: colors.bgAlt,
            }"
            @click="openModal"
        >
            <svg
                class="w-12 h-12 mb-3"
                :style="{ color: colors.textMuted }"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                />
            </svg>
            <p class="mb-2 text-sm font-medium" :style="{ color: colors.text }">
                Brak wybranego obrazu
            </p>
            <button
                type="button"
                class="px-4 py-2 text-sm font-medium text-white rounded-lg transition-colors"
                :style="{ backgroundColor: colors.primary }"
            >
                Wybierz obraz
            </button>
        </div>

        <div v-else class="relative group">
            <div
                class="relative overflow-hidden rounded-lg aspect-video"
                :style="{
                    backgroundColor: colors.bgAlt,
                    border: `1px solid ${colors.border}`,
                }"
            >
                <img
                    :src="previewUrl"
                    :alt="selectedMediaName"
                    class="object-contain w-full h-full"
                />
                <div
                    class="absolute inset-0 flex items-center justify-center gap-2 transition-opacity bg-black/60 opacity-0 group-hover:opacity-100"
                >
                    <button
                        type="button"
                        @click="openModal"
                        class="p-2 text-white transition-colors rounded-full bg-white/20 hover:bg-white/30"
                        title="Zmień obraz"
                    >
                        <svg
                            class="w-5 h-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
                            />
                        </svg>
                    </button>
                    <button
                        type="button"
                        @click.stop="removeMedia"
                        class="p-2 text-white transition-colors rounded-full bg-red-500/80 hover:bg-red-600"
                        title="Usuń obraz"
                    >
                        <svg
                            class="w-5 h-5"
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
            </div>
            <p
                v-if="selectedMediaName"
                class="mt-2 text-sm truncate"
                :style="{ color: colors.textMuted }"
            >
                {{ selectedMediaName }}
            </p>
        </div>

        <Teleport to="body">
            <div
                v-if="isModalOpen"
                class="fixed inset-0 z-50 overflow-y-auto"
                @keydown.escape="closeModal"
            >
                <div
                    class="fixed inset-0 bg-gray-500/75 dark:bg-gray-900/80"
                    @click="closeModal"
                ></div>

                <div class="flex items-center justify-center min-h-screen p-4">
                    <div
                        class="relative w-full max-w-5xl max-h-[85vh] flex flex-col rounded-xl shadow-xl"
                        :style="{
                            backgroundColor: colors.bg,
                            border: `1px solid ${colors.border}`,
                        }"
                        @click.stop
                    >
                        <div
                            class="flex items-center justify-between px-6 py-4"
                            :style="{
                                borderBottom: `1px solid ${colors.border}`,
                            }"
                        >
                            <h2
                                class="text-lg font-semibold"
                                :style="{ color: colors.text }"
                            >
                                Wybierz z biblioteki mediów
                            </h2>
                            <button
                                type="button"
                                @click="closeModal"
                                class="p-2 rounded-lg hover:bg-opacity-10"
                                :style="{
                                    color: colors.textMuted,
                                    '&:hover': {
                                        backgroundColor: colors.border,
                                    },
                                }"
                            >
                                <svg
                                    class="w-5 h-5"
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

                        <div
                            class="flex flex-col gap-4 px-6 py-4 sm:flex-row sm:items-center"
                            :style="{
                                borderBottom: `1px solid ${colors.border}`,
                            }"
                        >
                            <div class="flex-1 max-w-md">
                                <input
                                    v-model="search"
                                    type="text"
                                    placeholder="Szukaj plików..."
                                    class="w-full px-4 py-2 text-sm rounded-lg focus:outline-none focus:ring-2"
                                    :style="{
                                        backgroundColor: colors.bgAlt,
                                        border: `1px solid ${colors.border}`,
                                        color: colors.text,
                                        '--focus-ring-color': colors.primary,
                                    }"
                                />
                            </div>

                            <div class="flex gap-2">
                                <button
                                    type="button"
                                    class="px-4 py-2 text-sm font-medium rounded-lg transition-colors border"
                                    :style="{
                                        backgroundColor: colors.bgAlt,
                                        borderColor: colors.border,
                                        color: colors.text,
                                    }"
                                >
                                    <span class="flex items-center gap-1">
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
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                                            />
                                        </svg>
                                        Obrazy
                                    </span>
                                </button>

                                <button
                                    type="button"
                                    @click="triggerFileUpload"
                                    class="px-4 py-2 text-sm font-medium rounded-lg transition-colors shadow-sm flex items-center gap-2"
                                    :disabled="isUploading"
                                    :style="{
                                        backgroundColor: colors.primary,
                                        color: 'white',
                                        opacity: isUploading ? 0.7 : 1,
                                    }"
                                >
                                    <svg
                                        v-if="!isUploading"
                                        class="w-4 h-4"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"
                                        />
                                    </svg>
                                    <svg
                                        v-else
                                        class="animate-spin w-4 h-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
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
                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                        ></path>
                                    </svg>
                                    {{
                                        isUploading
                                            ? "Przesyłanie..."
                                            : "Prześlij plik"
                                    }}
                                </button>
                            </div>
                        </div>

                        <div class="flex-1 p-6 overflow-y-auto relative">
                            <div
                                v-if="isLoading && !isUploading"
                                class="absolute inset-0 flex items-center justify-center bg-white/50 z-10"
                            >
                                <div
                                    class="animate-spin rounded-full h-8 w-8 border-b-2"
                                    :style="{ borderColor: colors.primary }"
                                ></div>
                            </div>

                            <div
                                v-else-if="mediaItems.length === 0"
                                class="flex flex-col items-center justify-center py-12"
                            >
                                <svg
                                    class="w-16 h-16 mb-4"
                                    :style="{ color: colors.textMuted }"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                                    />
                                </svg>
                                <p :style="{ color: colors.textMuted }">
                                    Brak plików do wyświetlenia
                                </p>
                            </div>

                            <div
                                v-else
                                class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5"
                            >
                                <div
                                    v-for="media in mediaItems"
                                    :key="media.id"
                                    @click="selectMedia(media)"
                                    class="relative overflow-hidden transition-all rounded-lg shadow cursor-pointer group hover:shadow-lg"
                                    :style="{
                                        backgroundColor: colors.bgAlt,
                                        border:
                                            selectedMediaId === media.id
                                                ? `2px solid ${colors.primary}`
                                                : `1px solid ${colors.border}`,
                                    }"
                                >
                                    <div class="relative aspect-square">
                                        <img
                                            v-if="
                                                media.is_image &&
                                                (media.thumbnail_url ||
                                                    media.preview_url)
                                            "
                                            :src="
                                                media.thumbnail_url ||
                                                media.preview_url
                                            "
                                            :alt="media.name"
                                            class="object-cover w-full h-full"
                                            loading="lazy"
                                        />
                                        <div
                                            v-else
                                            class="flex items-center justify-center w-full h-full"
                                            :style="{
                                                backgroundColor: colors.bgAlt,
                                            }"
                                        >
                                            <svg
                                                class="w-12 h-12"
                                                :style="{
                                                    color: colors.textMuted,
                                                }"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"
                                                />
                                            </svg>
                                        </div>

                                        <div
                                            v-if="selectedMediaId === media.id"
                                            class="absolute inset-0 flex items-center justify-center"
                                            :style="{
                                                backgroundColor:
                                                    colors.primary + '33',
                                            }"
                                        >
                                            <div
                                                class="p-2 rounded-full"
                                                :style="{
                                                    backgroundColor:
                                                        colors.primary,
                                                }"
                                            >
                                                <svg
                                                    class="w-5 h-5 text-white"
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
                                            </div>
                                        </div>
                                    </div>

                                    <div class="p-2">
                                        <p
                                            class="text-xs font-medium truncate"
                                            :style="{ color: colors.text }"
                                        >
                                            {{ media.name }}
                                        </p>
                                        <p
                                            class="text-xs"
                                            :style="{ color: colors.textMuted }"
                                        >
                                            {{ media.size_formatted }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div
                            class="flex items-center justify-end gap-3 px-6 py-4"
                            :style="{ borderTop: `1px solid ${colors.border}` }"
                        >
                            <button
                                type="button"
                                @click="closeModal"
                                class="px-4 py-2 text-sm font-medium transition-colors rounded-lg"
                                :style="{
                                    backgroundColor: colors.bgAlt,
                                    color: colors.text,
                                    border: `1px solid ${colors.border}`,
                                }"
                            >
                                Anuluj
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </Teleport>
    </div>
</template>
