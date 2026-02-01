<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Models\Media;
use App\Models\MediaLibraryItem;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\WithFileUploads;
use UnitEnum;

class MediaLibrary extends Page implements HasActions, HasForms
{
    use InteractsWithActions;
    use InteractsWithForms;
    use WithFileUploads;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Photo;

    protected static ?string $navigationLabel = 'Media Library';

    protected static string|UnitEnum|null $navigationGroup = 'Strona';

    protected static ?int $navigationSort = 50;

    protected string $view = 'filament.pages.media-library';

    /**
     * @var array<int, \Livewire\Features\SupportFileUploads\TemporaryUploadedFile>
     */
    public array $uploads = [];

    /**
     * The currently selected media for editing.
     */
    public ?int $selectedMediaId = null;

    /**
     * Form data for editing media.
     *
     * @var array<string, mixed>
     */
    public array $editData = [
        'name' => '',
        'alt' => '',
        'title' => '',
    ];

    /**
     * Search query for filtering media.
     */
    public string $search = '';

    /**
     * Current filter type (all, images, documents, videos).
     */
    public string $filterType = 'all';

    /**
     * Get the page title.
     */
    public function getTitle(): string
    {
        return 'Media Library';
    }

    /**
     * Get all media items.
     *
     * @return Collection<int, Media>
     */
    #[Computed]
    public function mediaItems(): Collection
    {
        $query = Media::query()
            ->orderBy('created_at', 'desc');

        if ($this->search !== '') {
            $query->where(function ($q): void {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('file_name', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filterType !== 'all') {
            $query->where(function ($q): void {
                match ($this->filterType) {
                    'images' => $q->where('mime_type', 'like', 'image/%'),
                    'documents' => $q->whereIn('mime_type', [
                        'application/pdf',
                        'application/msword',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                        'application/vnd.ms-excel',
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        'text/plain',
                    ]),
                    'videos' => $q->where('mime_type', 'like', 'video/%'),
                    default => null,
                };
            });
        }

        return $query->get();
    }

    /**
     * Get the upload action.
     */
    public function uploadAction(): Action
    {
        return Action::make('upload')
            ->label('Upload Media')
            ->icon('heroicon-o-arrow-up-tray')
            ->color('primary')
            ->form([
                FileUpload::make('files')
                    ->label('Files')
                    ->multiple()
                    ->maxFiles(20)
                    ->maxSize(10240) // 10MB
                    ->acceptedFileTypes([
                        'image/*',
                        'video/*',
                        'application/pdf',
                        'application/msword',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                        'application/vnd.ms-excel',
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        'text/plain',
                    ])
                    ->disk('public')
                    ->directory('media')
                    ->visibility('public')
                    ->imagePreviewHeight('150')
                    ->panelLayout('grid')
                    ->required(),
            ])
            ->action(function (array $data): void {
                $this->handleUpload($data['files']);
            })
            ->modalHeading('Upload Media Files')
            ->modalDescription('Drag and drop files or click to browse. Maximum 20 files, 10MB each.')
            ->modalSubmitActionLabel('Upload')
            ->modalWidth('lg');
    }

    /**
     * Handle the file upload.
     *
     * @param  array<int, string>  $files
     */
    protected function handleUpload(array $files): void
    {
        $uploadedCount = 0;

        foreach ($files as $filePath) {
            // Create a MediaLibraryItem to attach media to
            $item = MediaLibraryItem::create([
                'name' => pathinfo($filePath, PATHINFO_FILENAME),
            ]);

            // Add media from the uploaded file path
            $fullPath = Storage::disk('public')->path($filePath);

            if (file_exists($fullPath)) {
                $item->addMedia($fullPath)
                    ->toMediaCollection('default');

                $uploadedCount++;
            }
        }

        if ($uploadedCount > 0) {
            Notification::make()
                ->title('Upload Successful')
                ->body("Successfully uploaded {$uploadedCount} file(s).")
                ->success()
                ->send();

            // Reset computed property
            unset($this->mediaItems);
        }
    }

    /**
     * Open the edit modal for a media item.
     */
    public function editMedia(int $mediaId): void
    {
        $media = Media::find($mediaId);

        if ($media === null) {
            return;
        }

        $this->selectedMediaId = $mediaId;
        $this->editData = [
            'name' => $media->name,
            'alt' => $media->getCustomProperty('alt', ''),
            'title' => $media->getCustomProperty('title', ''),
        ];

        $this->dispatch('open-modal', id: 'edit-media-modal');
    }

    /**
     * Save the edited media.
     */
    public function saveMedia(): void
    {
        if ($this->selectedMediaId === null) {
            return;
        }

        $media = Media::find($this->selectedMediaId);

        if ($media === null) {
            return;
        }

        $media->name = $this->editData['name'];
        $media->setCustomProperty('alt', $this->editData['alt']);
        $media->setCustomProperty('title', $this->editData['title']);
        $media->save();

        Notification::make()
            ->title('Media Updated')
            ->body('Media details have been updated successfully.')
            ->success()
            ->send();

        $this->closeEditModal();
        unset($this->mediaItems);
    }

    /**
     * Close the edit modal.
     */
    public function closeEditModal(): void
    {
        $this->selectedMediaId = null;
        $this->editData = [
            'name' => '',
            'alt' => '',
            'title' => '',
        ];

        $this->dispatch('close-modal', id: 'edit-media-modal');
    }

    /**
     * Delete a media item.
     */
    public function deleteMedia(int $mediaId): void
    {
        $media = Media::find($mediaId);

        if ($media === null) {
            return;
        }

        // Also delete the parent MediaLibraryItem if it exists
        if ($media->model_type === MediaLibraryItem::class) {
            MediaLibraryItem::find($media->model_id)?->delete();
        }

        $media->delete();

        Notification::make()
            ->title('Media Deleted')
            ->body('The media file has been deleted successfully.')
            ->success()
            ->send();

        $this->closeEditModal();
        unset($this->mediaItems);
    }

    /**
     * Copy the media URL to clipboard.
     */
    public function copyUrl(int $mediaId): void
    {
        $media = Media::find($mediaId);

        if ($media === null || empty($media->disk)) {
            Notification::make()
                ->title('Error')
                ->body('Unable to get URL for this media file.')
                ->danger()
                ->send();

            return;
        }

        try {
            $url = $media->getUrl();
            $this->dispatch('copy-to-clipboard', url: $url);

            Notification::make()
                ->title('URL Copied')
                ->body('The media URL has been copied to your clipboard.')
                ->success()
                ->send();
        } catch (\Throwable $e) {
            Notification::make()
                ->title('Error')
                ->body('Unable to get URL for this media file.')
                ->danger()
                ->send();
        }
    }

    /**
     * Update the search query.
     */
    public function updatedSearch(): void
    {
        unset($this->mediaItems);
    }

    /**
     * Update the filter type.
     */
    public function updatedFilterType(): void
    {
        unset($this->mediaItems);
    }

    /**
     * Get the selected media for the edit modal.
     */
    #[Computed]
    public function selectedMedia(): ?Media
    {
        if ($this->selectedMediaId === null) {
            return null;
        }

        return Media::find($this->selectedMediaId);
    }

    /**
     * Get media statistics.
     *
     * @return array{total: int, images: int, documents: int, videos: int, totalSize: string}
     */
    #[Computed]
    public function stats(): array
    {
        $allMedia = Media::all();

        $totalSize = $allMedia->sum('size');
        $formattedSize = $this->formatBytes($totalSize);

        return [
            'total' => $allMedia->count(),
            'images' => $allMedia->where('mime_type', 'like', 'image/%')->count(),
            'documents' => $allMedia->whereIn('mime_type', [
                'application/pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/vnd.ms-excel',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'text/plain',
            ])->count(),
            'videos' => $allMedia->filter(fn ($m) => str_starts_with($m->mime_type ?? '', 'video/'))->count(),
            'totalSize' => $formattedSize,
        ];
    }

    /**
     * Format bytes to human-readable format.
     */
    protected function formatBytes(int $bytes): string
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        }

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }

        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }

        return $bytes . ' bytes';
    }
}
