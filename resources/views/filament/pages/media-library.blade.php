<x-filament-panels::page>
    {{-- Sekcja statystyk --}}
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="p-4 bg-white rounded-lg shadow dark:bg-gray-800">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Wszystkie pliki</div>
            <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $this->stats['total'] }}</div>
        </div>
        <div class="p-4 bg-white rounded-lg shadow dark:bg-gray-800">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Rozmiar</div>
            <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $this->stats['totalSize'] }}</div>
        </div>
    </div>

    {{-- Pasek narzędzi --}}
    <div class="flex flex-col gap-4 p-4 mb-6 bg-white rounded-lg shadow dark:bg-gray-800 sm:flex-row sm:items-center sm:justify-between">
        {{-- Wyszukiwarka --}}
        <div class="flex-1 max-w-md">
            <div class="relative">
                <input
                    type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Szukaj plików..."
                    class="w-full py-2 pl-2 pr-4 text-sm border border-gray-300 rounded-lg dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500" />
            </div>
        </div>

        {{-- Przyciski filtrów --}}
        <div class="flex flex-wrap gap-2">
            <button
                wire:click="$set('filterType', 'all')"
                @class([ 'px-4 py-2 text-sm font-medium rounded-lg transition-colors' , 'bg-primary-600 text-white'=> $filterType === 'all',
                'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600' => $filterType !== 'all',
                ])
                >
                Wszystkie
            </button>
            <button
                wire:click="$set('filterType', 'images')"
                @class([ 'px-4 py-2 text-sm font-medium rounded-lg transition-colors' , 'bg-primary-600 text-white'=> $filterType === 'images',
                'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600' => $filterType !== 'images',
                ])
                >
                <span class="flex items-center gap-1">
                    <x-heroicon-o-photo class="w-4 h-4" />
                    Obrazy
                </span>
            </button>
            <button
                wire:click="$set('filterType', 'documents')"
                @class([ 'px-4 py-2 text-sm font-medium rounded-lg transition-colors' , 'bg-primary-600 text-white'=> $filterType === 'documents',
                'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600' => $filterType !== 'documents',
                ])
                >
                <span class="flex items-center gap-1">
                    <x-heroicon-o-document class="w-4 h-4" />
                    Dokumenty
                </span>
            </button>
            <button
                wire:click="$set('filterType', 'videos')"
                @class([ 'px-4 py-2 text-sm font-medium rounded-lg transition-colors' , 'bg-primary-600 text-white'=> $filterType === 'videos',
                'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600' => $filterType !== 'videos',
                ])
                >
                <span class="flex items-center gap-1">
                    <x-heroicon-o-video-camera class="w-4 h-4" />
                    Wideo
                </span>
            </button>
        </div>

        {{-- Przycisk przesyłania --}}
        <div class="flex gap-2">
            {{ $this->optimizeAllAction }}
            {{ $this->uploadAction }}
        </div>
    </div>

    {{-- Główny kontener z siatką i panelem bocznym --}}
    <div class="flex gap-6">
        {{-- Siatka mediów --}}
        <div class="flex-1 min-w-0">
            @if($this->mediaItems->isEmpty())
            <div class="flex flex-col items-center justify-center p-12 bg-white rounded-lg shadow dark:bg-gray-800">
                <x-heroicon-o-photo class="w-16 h-16 mb-4 text-gray-400" />
                <h3 class="mb-2 text-lg font-medium text-gray-900 dark:text-white">Brak plików</h3>
                <p class="mb-4 text-gray-500 dark:text-gray-400">Zacznij od przesłania pierwszego pliku.</p>
                {{ $this->uploadAction }}
            </div>
            @else
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4">
                @foreach($this->mediaItems as $media)
                <div
                    wire:key="media-{{ $media->id }}"
                    wire:click="editMedia({{ $media->id }})"
                    class="relative overflow-hidden transition-all bg-white rounded-lg shadow cursor-pointer group dark:bg-gray-800 hover:shadow-lg hover:ring-2 hover:ring-primary-500">
                    {{-- Podgląd pliku --}}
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
                            class="object-cover w-full h-auto"
                            loading="lazy" />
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

                        {{-- Nakładka przy najechaniu --}}
                        <div class="absolute inset-0 flex items-center justify-center gap-2 transition-opacity bg-black/60 opacity-0 group-hover:opacity-100">
                            <span class="p-2 text-white transition-colors rounded-full bg-white/20">
                                <x-heroicon-o-pencil-square class="w-5 h-5" />
                            </span>
                        </div>
                    </div>

                    {{-- Informacje o pliku --}}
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
                            $formattedSize = $size . ' bajtów';
                            }
                            @endphp
                            {{ $formattedSize }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <div class="flex flex-col min-h-[600px] bg-white rounded-lg shadow dark:bg-gray-800 min-w-96 p-4 border border-gray-200 dark:border-gray-700">

            {{-- Nagłówek --}}
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Edytuj plik</h2>
            </div>
            {{-- Panel boczny edycji pliku --}}
            @if($selectedMediaId && $this->selectedMedia)

            <div class="space-y-6">
                {{-- Informacje o pliku --}}
                <div class="p-4 space-y-2 text-sm dark:bg-gray-700 rounded-lg">
                    <div class="flex justify-between">
                        <span class="text-gray-500 dark:text-gray-400">Nazwa pliku:</span>
                        <span class="font-medium text-gray-900 dark:text-white truncate ml-2 max-w-[140px]" title="{{ $this->selectedMedia->file_name }}">{{ $this->selectedMedia->file_name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500 dark:text-gray-400">Typ:</span>
                        <span class="font-medium text-gray-900 dark:text-white">{{ $this->selectedMedia->mime_type }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500 dark:text-gray-400">Rozmiar:</span>
                        <span class="font-medium text-gray-900 dark:text-white">
                            @php
                            $size = $this->selectedMedia->size;
                            if ($size >= 1048576) {
                            echo number_format($size / 1048576, 2) . ' MB';
                            } elseif ($size >= 1024) {
                            echo number_format($size / 1024, 2) . ' KB';
                            } else {
                            echo $size . ' bajtów';
                            }
                            @endphp
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500 dark:text-gray-400">Przesłano:</span>
                        <span class="font-medium text-gray-900 dark:text-white">{{ $this->selectedMedia->created_at->format('d.m.Y H:i') }}</span>
                    </div>
                </div>

                {{-- Formularz edycji --}}
                <div class="space-y-4">
                    <div>
                        <label for="media-name" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Nazwa
                        </label>
                        <input
                            type="text"
                            id="media-name"
                            wire:model="editData.name"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500" />
                    </div>

                    <div>
                        <label for="media-alt" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Tekst alternatywny
                        </label>
                        <input
                            type="text"
                            id="media-alt"
                            wire:model="editData.alt"
                            placeholder="Opisz obraz dla dostępności"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500" />
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Używany przez czytniki ekranowe.
                        </p>
                    </div>

                    <div>
                        <label for="media-title" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Tytuł
                        </label>
                        <input
                            type="text"
                            id="media-title"
                            wire:model="editData.title"
                            placeholder="Opcjonalny atrybut title"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500" />
                    </div>

                    {{-- Kopiowanie URL --}}
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Adres URL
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
                                class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg dark:border-gray-600 dark:bg-gray-600 dark:text-white" />
                            <button
                                wire:click="copyUrl({{ $this->selectedMedia->id }})"
                                class="px-3 py-2 text-white transition-colors rounded-lg bg-primary-600 hover:bg-primary-700"
                                title="Kopiuj URL">
                                <x-heroicon-o-clipboard class="w-5 h-5" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Stopka --}}
            <div class="flex flex-col gap-2 mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                <button
                    wire:click="saveMedia"
                    class="w-full px-4 py-2 text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700 transition-colors">
                    Zapisz zmiany
                </button>
                <button
                    wire:click="deleteMedia({{ $this->selectedMediaId }})"
                    wire:confirm="Czy na pewno chcesz usunąć ten plik?"
                    class="fi-color fi-color-danger fi-bg-color-600 hover:fi-bg-color-500 dark:fi-bg-color-600 dark:hover:fi-bg-color-500 fi-text-color-0 hover:fi-text-color-0 dark:fi-text-color-0 dark:hover:fi-text-color-0 fi-btn fi-size-md  fi-ac-btn-action">
                    Usuń plik
                </button>
            </div>
        </div>
        @else
        <div class="flex flex-col items-center justify-center h-full">
            <x-heroicon-o-photo class="w-16 h-16 mb-4 text-gray-400" />
            <h3 class="mb-2 text-lg font-medium text-gray-900 dark:text-white">Wybierz plik</h3>
            <p class="mb-4 text-gray-500 dark:text-gray-400">Wybierz plik aby edytować.</p>
        </div>
        @endif
    </div>
    {{-- Skrypt kopiowania do schowka --}}
    @script
    <script>
        $wire.on('copy-to-clipboard', ({
            url
        }) => {
            navigator.clipboard.writeText(url).then(() => {
                // Powiadomienie o sukcesie obsługiwane przez Livewire
            }).catch(err => {
                console.error('Nie udało się skopiować URL: ', err);
            });
        });
    </script>
    @endscript
</x-filament-panels::page>