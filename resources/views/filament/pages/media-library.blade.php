<x-filament-panels::page>
    {{-- Stats Section --}}
    <div class="grid grid-cols-2 gap-4 mb-6 sm:grid-cols-4">
        <div class="p-4 bg-white rounded-lg shadow dark:bg-gray-800">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Files</div>
            <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $this->stats['total'] }}</div>
        </div>
        <div class="p-4 bg-white rounded-lg shadow dark:bg-gray-800">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Images</div>
            <div class="text-2xl font-bold text-primary-600">{{ $this->stats['images'] }}</div>
        </div>
        <div class="p-4 bg-white rounded-lg shadow dark:bg-gray-800">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Documents</div>
            <div class="text-2xl font-bold text-warning-600">{{ $this->stats['documents'] }}</div>
        </div>
        <div class="p-4 bg-white rounded-lg shadow dark:bg-gray-800">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Size</div>
            <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $this->stats['totalSize'] }}</div>
        </div>
    </div>

    {{-- Toolbar --}}
    <div class="flex flex-col gap-4 p-4 mb-6 bg-white rounded-lg shadow dark:bg-gray-800 sm:flex-row sm:items-center sm:justify-between">
        {{-- Search --}}
        <div class="flex-1 max-w-md">
            <div class="relative">
                <x-heroicon-o-magnifying-glass class="absolute w-5 h-5 text-gray-400 -translate-y-1/2 left-3 top-1/2" />
                <input
                    type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Search media..."
                    class="w-full py-2 pl-10 pr-4 text-sm border border-gray-300 rounded-lg dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                />
            </div>
        </div>

        {{-- Filter Buttons --}}
        <div class="flex flex-wrap gap-2">
            <button
                wire:click="$set('filterType', 'all')"
                @class([
                    'px-4 py-2 text-sm font-medium rounded-lg transition-colors',
                    'bg-primary-600 text-white' => $filterType === 'all',
                    'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600' => $filterType !== 'all',
                ])
            >
                All
            </button>
            <button
                wire:click="$set('filterType', 'images')"
                @class([
                    'px-4 py-2 text-sm font-medium rounded-lg transition-colors',
                    'bg-primary-600 text-white' => $filterType === 'images',
                    'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600' => $filterType !== 'images',
                ])
            >
                <span class="flex items-center gap-1">
                    <x-heroicon-o-photo class="w-4 h-4" />
                    Images
                </span>
            </button>
            <button
                wire:click="$set('filterType', 'documents')"
                @class([
                    'px-4 py-2 text-sm font-medium rounded-lg transition-colors',
                    'bg-primary-600 text-white' => $filterType === 'documents',
                    'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600' => $filterType !== 'documents',
                ])
            >
                <span class="flex items-center gap-1">
                    <x-heroicon-o-document class="w-4 h-4" />
                    Documents
                </span>
            </button>
            <button
                wire:click="$set('filterType', 'videos')"
                @class([
                    'px-4 py-2 text-sm font-medium rounded-lg transition-colors',
                    'bg-primary-600 text-white' => $filterType === 'videos',
                    'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600' => $filterType !== 'videos',
                ])
            >
                <span class="flex items-center gap-1">
                    <x-heroicon-o-video-camera class="w-4 h-4" />
                    Videos
                </span>
            </button>
        </div>

        {{-- Upload Button --}}
        <div>
            {{ $this->uploadAction }}
        </div>
    </div>

    {{-- Media Grid --}}
    @if($this->mediaItems->isEmpty())
        <div class="flex flex-col items-center justify-center p-12 bg-white rounded-lg shadow dark:bg-gray-800">
            <x-heroicon-o-photo class="w-16 h-16 mb-4 text-gray-400" />
            <h3 class="mb-2 text-lg font-medium text-gray-900 dark:text-white">No media files</h3>
            <p class="mb-4 text-gray-500 dark:text-gray-400">Get started by uploading your first file.</p>
            {{ $this->uploadAction }}
        </div>
    @else
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6">
            @foreach($this->mediaItems as $media)
                <div
                    wire:key="media-{{ $media->id }}"
                    class="relative overflow-hidden transition-all bg-white rounded-lg shadow group dark:bg-gray-800 hover:shadow-lg hover:ring-2 hover:ring-primary-500"
                >
                    {{-- Media Preview --}}
                    <div class="relative aspect-square">
                        @if(str_starts_with($media->mime_type ?? '', 'image/'))
                            @php
                                try {
                                    $thumbnailUrl = $media->disk ? ($media->hasGeneratedConversion('thumbnail') ? $media->getUrl('thumbnail') : $media->getUrl()) : '';
                                } catch (\Throwable $e) {
                                    $thumbnailUrl = '';
                                }
                            @endphp
                            <img
                                src="{{ $thumbnailUrl }}"
                                alt="{{ $media->getCustomProperty('alt', $media->name) }}"
                                class="object-cover w-full h-full"
                                loading="lazy"
                            />
                        @elseif(str_starts_with($media->mime_type ?? '', 'video/'))
                            <div class="flex items-center justify-center w-full h-full bg-gray-100 dark:bg-gray-700">
                                <x-heroicon-o-video-camera class="w-12 h-12 text-gray-400" />
                            </div>
                        @elseif($media->mime_type === 'application/pdf')
                            <div class="flex items-center justify-center w-full h-full bg-red-50 dark:bg-red-900/20">
                                <x-heroicon-o-document class="w-12 h-12 text-red-500" />
                            </div>
                        @else
                            <div class="flex items-center justify-center w-full h-full bg-gray-100 dark:bg-gray-700">
                                <x-heroicon-o-document class="w-12 h-12 text-gray-400" />
                            </div>
                        @endif

                        {{-- Hover Overlay --}}
                        <div class="absolute inset-0 flex items-center justify-center gap-2 transition-opacity bg-black/60 opacity-0 group-hover:opacity-100">
                            <button
                                wire:click="editMedia({{ $media->id }})"
                                class="p-2 text-white transition-colors rounded-full bg-white/20 hover:bg-white/30"
                                title="Edit"
                            >
                                <x-heroicon-o-pencil-square class="w-5 h-5" />
                            </button>
                            <button
                                wire:click="copyUrl({{ $media->id }})"
                                class="p-2 text-white transition-colors rounded-full bg-white/20 hover:bg-white/30"
                                title="Copy URL"
                            >
                                <x-heroicon-o-clipboard class="w-5 h-5" />
                            </button>
                            <a
                                href="{{ $media->disk ? $media->getUrl() : '#' }}"
                                target="_blank"
                                class="p-2 text-white transition-colors rounded-full bg-white/20 hover:bg-white/30"
                                title="View Original"
                            >
                                <x-heroicon-o-arrow-top-right-on-square class="w-5 h-5" />
                            </a>
                        </div>
                    </div>

                    {{-- Media Info --}}
                    <div class="p-3">
                        <p class="text-sm font-medium text-gray-900 truncate dark:text-white" title="{{ $media->file_name }}">
                            {{ $media->name }}
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            @php
                                $size = $media->size;
                                if ($size >= 1048576) {
                                    $formattedSize = number_format($size / 1048576, 2) . ' MB';
                                } elseif ($size >= 1024) {
                                    $formattedSize = number_format($size / 1024, 2) . ' KB';
                                } else {
                                    $formattedSize = $size . ' bytes';
                                }
                            @endphp
                            {{ $formattedSize }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Edit Media Modal --}}
    <x-filament::modal id="edit-media-modal" width="lg">
        <x-slot name="heading">
            Edit Media
        </x-slot>

        @if($this->selectedMedia)
            <div class="space-y-6">
                {{-- Preview --}}
                <div class="flex justify-center">
                    @if(str_starts_with($this->selectedMedia->mime_type ?? '', 'image/'))
                        @php
                            try {
                                $previewUrl = $this->selectedMedia->disk ? ($this->selectedMedia->hasGeneratedConversion('preview') ? $this->selectedMedia->getUrl('preview') : $this->selectedMedia->getUrl()) : '';
                            } catch (\Throwable $e) {
                                $previewUrl = '';
                            }
                        @endphp
                        <img
                            src="{{ $previewUrl }}"
                            alt="{{ $this->selectedMedia->getCustomProperty('alt', $this->selectedMedia->name) }}"
                            class="object-contain max-w-full max-h-64 rounded-lg"
                        />
                    @else
                        <div class="flex items-center justify-center w-32 h-32 bg-gray-100 rounded-lg dark:bg-gray-700">
                            <x-heroicon-o-document class="w-16 h-16 text-gray-400" />
                        </div>
                    @endif
                </div>

                {{-- File Info --}}
                <div class="p-4 space-y-2 text-sm bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <div class="flex justify-between">
                        <span class="text-gray-500 dark:text-gray-400">File Name:</span>
                        <span class="font-medium text-gray-900 dark:text-white">{{ $this->selectedMedia->file_name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500 dark:text-gray-400">Type:</span>
                        <span class="font-medium text-gray-900 dark:text-white">{{ $this->selectedMedia->mime_type }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500 dark:text-gray-400">Size:</span>
                        <span class="font-medium text-gray-900 dark:text-white">
                            @php
                                $size = $this->selectedMedia->size;
                                if ($size >= 1048576) {
                                    echo number_format($size / 1048576, 2) . ' MB';
                                } elseif ($size >= 1024) {
                                    echo number_format($size / 1024, 2) . ' KB';
                                } else {
                                    echo $size . ' bytes';
                                }
                            @endphp
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500 dark:text-gray-400">Uploaded:</span>
                        <span class="font-medium text-gray-900 dark:text-white">{{ $this->selectedMedia->created_at->format('M d, Y H:i') }}</span>
                    </div>
                </div>

                {{-- Edit Form --}}
                <div class="space-y-4">
                    <div>
                        <label for="media-name" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Name
                        </label>
                        <input
                            type="text"
                            id="media-name"
                            wire:model="editData.name"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                        />
                    </div>

                    <div>
                        <label for="media-alt" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Alt Text
                        </label>
                        <input
                            type="text"
                            id="media-alt"
                            wire:model="editData.alt"
                            placeholder="Describe the image for accessibility"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                        />
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Used for screen readers and when the image cannot be displayed.
                        </p>
                    </div>

                    <div>
                        <label for="media-title" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Title
                        </label>
                        <input
                            type="text"
                            id="media-title"
                            wire:model="editData.title"
                            placeholder="Optional title attribute"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                        />
                    </div>

                    {{-- URL Copy --}}
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            URL
                        </label>
                        <div class="flex gap-2">
                            @php
                                try {
                                    $mediaUrl = $this->selectedMedia->disk ? $this->selectedMedia->getUrl() : '';
                                } catch (\Throwable $e) {
                                    $mediaUrl = '';
                                }
                            @endphp
                            <input
                                type="text"
                                readonly
                                value="{{ $mediaUrl }}"
                                class="flex-1 px-3 py-2 text-sm bg-gray-100 border border-gray-300 rounded-lg dark:border-gray-600 dark:bg-gray-600 dark:text-white"
                            />
                            <button
                                wire:click="copyUrl({{ $this->selectedMedia->id }})"
                                class="px-3 py-2 text-white transition-colors rounded-lg bg-primary-600 hover:bg-primary-700"
                            >
                                <x-heroicon-o-clipboard class="w-5 h-5" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <x-slot name="footerActions">
            <div class="flex justify-between w-full">
                <x-filament::button
                    color="danger"
                    wire:click="deleteMedia({{ $this->selectedMediaId }})"
                    wire:confirm="Are you sure you want to delete this media file?"
                >
                    Delete
                </x-filament::button>

                <div class="flex gap-2">
                    <x-filament::button
                        color="gray"
                        wire:click="closeEditModal"
                    >
                        Cancel
                    </x-filament::button>
                    <x-filament::button
                        wire:click="saveMedia"
                    >
                        Save Changes
                    </x-filament::button>
                </div>
            </div>
        </x-slot>
    </x-filament::modal>

    {{-- Clipboard Copy Script --}}
    @script
    <script>
        $wire.on('copy-to-clipboard', ({ url }) => {
            navigator.clipboard.writeText(url).then(() => {
                // Success notification is handled by Livewire
            }).catch(err => {
                console.error('Failed to copy URL: ', err);
            });
        });
    </script>
    @endscript
</x-filament-panels::page>
