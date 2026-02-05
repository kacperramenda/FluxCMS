@php
$statePath = $getStatePath();
$state = $getState();
$selectedMedia = $getSelectedMedia();
$previewUrl = $getPreviewUrl();
$isMultiple = $isMultiple();
$acceptedTypes = $getAcceptedFileTypes();

// Determine if we should only show images based on accepted types
$imagesOnly = $acceptedTypes !== null && count($acceptedTypes) === 1 && $acceptedTypes[0] === 'image/*';
@endphp

<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field">
    <div
        x-data="{
            state: $wire.$entangle('{{ $statePath }}').live,
            isUploading: false,
            isModalOpen: false,
            search: '',
            filterType: '{{ $imagesOnly ? 'images' : 'all' }}',
            mediaItems: [],
            isLoading: false,
            previewUrl: @js($previewUrl),
            selectedMediaName: @js($selectedMedia?->name),
            initialStateSet: false,
            
            isUrl(value) {
                if (!value || typeof value !== 'string') return false;
                return value.startsWith('http') || value.startsWith('/');
            },
            
            async openModal() {
                this.isModalOpen = true;
                await this.loadMedia();
            },

            triggerFileUpload() {
                this.$refs.fileInput.click();
            },

            async handleFileUpload(event) {
                const file = event.target.files && event.target.files[0];
                if (!file) return;

                this.isUploading = true;
                const formData = new FormData();
                formData.append('file', file);

                try {
                    const token = document.querySelector('meta[name=\'csrf-token\']')?.getAttribute('content') || '';
                    console.log('[MediaPicker] Uploading file:', file.name);

                    const response = await fetch('/api/media/upload', {
                        method: 'POST',
                        headers: { 
                            'X-CSRF-TOKEN': token, 
                            'Accept': 'application/json',
                        },
                        body: formData,
                    });

                    if (!response.ok) throw new Error('Upload failed: ' + response.status);

                    const newMedia = await response.json();
                    console.log('[MediaPicker] Upload response:', newMedia);
                    console.log('[MediaPicker] Preview URL:', newMedia.preview_url);

                    this.mediaItems.unshift(newMedia);
                    console.log('[MediaPicker] Before selectMedia - state:', this.state);
                    this.selectMedia(newMedia);
                    console.log('[MediaPicker] After selectMedia - state:', this.state, 'previewUrl:', this.previewUrl);
                } catch (e) {
                    console.error('Upload error:', e);
                    alert('Wystąpił błąd podczas przesyłania pliku.');
                } finally {
                    this.isUploading = false;
                    if (this.$refs.fileInput) this.$refs.fileInput.value = '';
                }
            },

            closeModal() {
                this.isModalOpen = false;
            },

            async loadMedia() {
                this.isLoading = true;
                try {
                    // Używamy template literals (backticks) które są bezpieczne wewnątrz x-data
                    const response = await fetch(`/api/media?search=${encodeURIComponent(this.search)}&filter=${this.filterType}&accepted_types={{ urlencode(json_encode($acceptedTypes)) }}`);
                    const data = await response.json();
                    this.mediaItems = data.items;
                } catch (e) {
                    console.error('Failed to load media:', e);
                }
                this.isLoading = false;
            },

            async fetchMediaDetails(mediaId) {
                if (!mediaId || mediaId === '' || mediaId === null) {
                    this.previewUrl = null;
                    this.selectedMediaName = null;
                    return;
                }

                // If it's already a URL, just use it directly
                if (this.isUrl(mediaId)) {
                    this.previewUrl = mediaId;
                    this.selectedMediaName = '';
                    return;
                }

                try {
                    const response = await fetch(`/api/media/${mediaId}`);
                    if (!response.ok) {
                        console.error('Failed to fetch media:', response.status);
                        return;
                    }
                    const data = await response.json();
                    this.previewUrl = data.preview_url || data.url || data.thumbnail_url;
                    this.selectedMediaName = data.name;
                } catch (e) {
                    console.error('Failed to fetch media details:', e);
                }
            },

            selectMedia(media) {
                this.state = media.id;
                this.previewUrl = media.preview_url || media.url || media.thumbnail_url;
                this.selectedMediaName = media.name;
                this.closeModal();
            },

            removeMedia() {
                this.state = null;
                this.previewUrl = null;
                this.selectedMediaName = null;
            },

            init() {
                // Initial load if state exists
                const initialState = this.state;
                if (initialState && initialState !== '' && initialState !== null) {
                    this.fetchMediaDetails(initialState);
                    this.initialStateSet = true;
                }

                // Watch for state changes
                this.$watch('state', async (newValue, oldValue) => {
                    // Skip initial set
                    if (!this.initialStateSet && oldValue === undefined) {
                        this.initialStateSet = true;
                        if (newValue) {
                            await this.fetchMediaDetails(newValue);
                        }
                        return;
                    }

                    if (newValue && newValue !== oldValue) {
                        await this.fetchMediaDetails(newValue);
                    } else if (!newValue) {
                        this.previewUrl = null;
                        this.selectedMediaName = null;
                    }
                });

                this.$watch('search', () => {
                    clearTimeout(this.searchTimeout);
                    this.searchTimeout = setTimeout(() => this.loadMedia(), 300);
                });
                this.$watch('filterType', () => this.loadMedia());
            }
        }"
        class="w-full">

        <input
            type="file"
            x-ref="fileInput"
            class="hidden"
            @change="handleFileUpload"
            accept="{{ $acceptedTypes ? implode(',', $acceptedTypes) : 'image/*' }}" />

        {{-- Empty State --}}
        <template x-if="!state">
            <div class="flex flex-col items-center justify-center p-6 border-2 border-dashed rounded-lg border-gray-300 dark:border-gray-600 hover:border-primary-500 dark:hover:border-primary-500 transition-colors cursor-pointer"
                @click="openModal()">
                <x-heroicon-o-photo class="w-12 h-12 mb-3 text-gray-400" />
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">
                    Brak wybranego obrazu
                </p>
                <button type="button"
                    class="px-4 py-2 text-sm font-medium text-white transition-colors rounded-lg bg-primary-600 hover:bg-primary-700">
                    Wybierz obraz
                </button>
            </div>
        </template>

        {{-- Filled State --}}
        <template x-if="state">
            <div class="relative group">
                {{-- Preview Image --}}
                <div class="relative overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-700 aspect-video">
                    <template x-if="previewUrl">
                        <img :src="previewUrl"
                            :alt="selectedMediaName"
                            class="object-contain w-full h-full" />
                    </template>
                    <template x-if="!previewUrl">
                        <div class="flex items-center justify-center w-full h-full">
                            <x-heroicon-o-document class="w-16 h-16 text-gray-400" />
                        </div>
                    </template>

                    {{-- Overlay with actions --}}
                    <div class="absolute inset-0 flex items-center justify-center gap-2 transition-opacity bg-black/60 opacity-0 group-hover:opacity-100">
                        <button type="button"
                            @click="openModal()"
                            class="p-2 text-white transition-colors rounded-full bg-white/20 hover:bg-white/30"
                            title="Zmień obraz">
                            <x-heroicon-o-arrow-path class="w-5 h-5" />
                        </button>
                        <button type="button"
                            @click.stop="removeMedia()"
                            class="p-2 text-white transition-colors rounded-full bg-red-500/80 hover:bg-red-600"
                            title="Usuń obraz">
                            <x-heroicon-o-x-mark class="w-5 h-5" />
                        </button>
                    </div>
                </div>

                {{-- File name --}}
                <p class="mt-2 text-sm text-gray-600 truncate dark:text-gray-400" x-text="selectedMediaName"></p>
            </div>
        </template>

        {{-- Modal --}}
        <template x-teleport="body">
            <div x-show="isModalOpen"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 z-50 overflow-y-auto"
                style="display: none;"
                @keydown.escape.window="closeModal()">

                {{-- Backdrop --}}
                <div class="fixed inset-0 bg-gray-500/75 dark:bg-gray-900/80" @click="closeModal()"></div>

                {{-- Modal Content --}}
                <div class="flex items-center justify-center min-h-screen p-4">
                    <div x-show="isModalOpen"
                        x-transition:enter="ease-out duration-300"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="ease-in duration-200"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="relative w-full max-w-5xl max-h-[85vh] flex flex-col bg-white rounded-xl shadow-xl dark:bg-gray-800"
                        @click.stop>

                        {{-- Header --}}
                        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                                Wybierz z biblioteki mediów
                            </h2>
                            <button type="button"
                                @click="closeModal()"
                                class="p-2 text-gray-400 rounded-lg hover:text-gray-600 hover:bg-gray-100 dark:hover:text-gray-300 dark:hover:bg-gray-700">
                                <x-heroicon-o-x-mark class="w-5 h-5" />
                            </button>
                        </div>

                        {{-- Toolbar --}}
                        <div class="flex flex-col gap-4 px-6 py-4 border-b border-gray-200 sm:flex-row sm:items-center dark:border-gray-700">
                            {{-- Search --}}
                            <div class="flex-1 max-w-md">
                                <input type="text"
                                    x-model="search"
                                    placeholder="Szukaj plików..."
                                    class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500" />
                            </div>

                            {{-- Filters --}}
                            @unless($imagesOnly)
                            <div class="flex flex-wrap gap-2">
                                <button type="button"
                                    @click="filterType = 'all'"
                                    :class="filterType === 'all' ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600'"
                                    class="px-4 py-2 text-sm font-medium rounded-lg transition-colors">
                                    Wszystkie
                                </button>
                                <button type="button"
                                    @click="filterType = 'images'"
                                    :class="filterType === 'images' ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600'"
                                    class="px-4 py-2 text-sm font-medium rounded-lg transition-colors">
                                    <span class="flex items-center gap-1">
                                        <x-heroicon-o-photo class="w-4 h-4" />
                                        Obrazy
                                    </span>
                                </button>
                                <button type="button"
                                    @click="filterType = 'documents'"
                                    :class="filterType === 'documents' ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600'"
                                    class="px-4 py-2 text-sm font-medium rounded-lg transition-colors">
                                    <span class="flex items-center gap-1">
                                        <x-heroicon-o-document class="w-4 h-4" />
                                        Dokumenty
                                    </span>
                                </button>
                            </div>
                            @endunless

                            <div class="flex items-center gap-2">
                                <button type="button"
                                    @click="triggerFileUpload()"
                                    :disabled="isUploading"
                                    :class="isUploading ? 'opacity-70 cursor-not-allowed' : ''"
                                    class="px-4 py-2 text-sm font-medium rounded-lg bg-primary-600 text-white">
                                    <template x-if="!isUploading">
                                        <span>Prześlij plik</span>
                                    </template>
                                    <template x-if="isUploading">
                                        <span>Przesyłanie...</span>
                                    </template>
                                </button>
                            </div>
                        </div>

                        {{-- Media Grid --}}
                        <div class="flex-1 p-6 overflow-y-auto">
                            {{-- Loading State --}}
                            <template x-if="isLoading">
                                <div class="flex items-center justify-center py-12">
                                    <x-filament::loading-indicator class="w-8 h-8 text-primary-500" />
                                </div>
                            </template>

                            {{-- Empty State --}}
                            <template x-if="!isLoading && mediaItems.length === 0">
                                <div class="flex flex-col items-center justify-center py-12">
                                    <x-heroicon-o-photo class="w-16 h-16 mb-4 text-gray-400" />
                                    <p class="text-gray-500 dark:text-gray-400">
                                        Brak plików do wyświetlenia
                                    </p>
                                </div>
                            </template>

                            {{-- Grid --}}
                            <template x-if="!isLoading && mediaItems.length > 0">
                                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5">
                                    <template x-for="media in mediaItems" :key="media.id">
                                        <div @click="selectMedia(media)"
                                            :class="{ 'ring-2 ring-primary-500': state === media.id }"
                                            class="relative overflow-hidden transition-all bg-white rounded-lg shadow cursor-pointer group dark:bg-gray-700 hover:shadow-lg hover:ring-2 hover:ring-primary-500">
                                            <div class="relative aspect-square">
                                                <template x-if="media.is_image && media.thumbnail_url">
                                                    <img :src="media.thumbnail_url"
                                                        :alt="media.name"
                                                        class="object-cover w-full h-full"
                                                        loading="lazy" />
                                                </template>
                                                <template x-if="!media.is_image || !media.thumbnail_url">
                                                    <div class="flex items-center justify-center w-full h-full bg-gray-100 dark:bg-gray-600">
                                                        <template x-if="media.mime_type && media.mime_type.startsWith('video/')">
                                                            <x-heroicon-o-video-camera class="w-12 h-12 text-gray-400" />
                                                        </template>
                                                        <template x-if="media.mime_type === 'application/pdf'">
                                                            <x-heroicon-o-document class="w-12 h-12 text-red-500" />
                                                        </template>
                                                        <template x-if="!media.mime_type || (!media.mime_type.startsWith('video/') && media.mime_type !== 'application/pdf')">
                                                            <x-heroicon-o-document class="w-12 h-12 text-gray-400" />
                                                        </template>
                                                    </div>
                                                </template>

                                                {{-- Selection indicator --}}
                                                <template x-if="state === media.id">
                                                    <div class="absolute inset-0 flex items-center justify-center bg-primary-500/20">
                                                        <div class="p-2 rounded-full bg-primary-600">
                                                            <x-heroicon-o-check class="w-5 h-5 text-white" />
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>

                                            <div class="p-2">
                                                <p class="text-xs font-medium text-gray-900 truncate dark:text-white" x-text="media.name"></p>
                                                <p class="text-xs text-gray-500 dark:text-gray-400" x-text="media.size_formatted"></p>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>

                        {{-- Footer --}}
                        <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                            <button type="button"
                                @click="closeModal()"
                                class="px-4 py-2 text-sm font-medium text-gray-700 transition-colors bg-gray-100 rounded-lg hover:bg-gray-200 dark:text-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600">
                                Anuluj
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
</x-dynamic-component>