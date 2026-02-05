<?php

declare(strict_types=1);

namespace App\Filament\Forms\Components;

use App\Models\Media;
use Closure;
use Filament\Forms\Components\Field;
use Illuminate\Contracts\Support\Htmlable;

class MediaPicker extends Field
{
    protected string $view = 'filament.forms.components.media-picker';

    /**
     * Allowed file types for filtering.
     *
     * @var array<string>|null
     */
    protected array|null $acceptedFileTypes = null;

    /**
     * Whether to allow multiple selection.
     */
    protected bool $multiple = false;

    /**
     * The conversion to use for preview.
     */
    protected string $previewConversion = 'thumbnail';

    /**
     * Search query for filtering media.
     */
    public string $mediaSearch = '';

    /**
     * Current filter type (all, images, documents, videos).
     */
    public string $mediaFilterType = 'all';

    protected function setUp(): void
    {
        parent::setUp();

        $this->default(null);

        // Dehydrate state to integer ID
        $this->dehydrateStateUsing(static function ($state): ?int {
            if ($state === null || $state === '') {
                return null;
            }

            return (int) $state;
        });
    }

    /**
     * Set accepted file types (e.g., ['image/*', 'application/pdf']).
     *
     * @param  array<string>|null  $types
     */
    public function acceptedFileTypes(?array $types): static
    {
        $this->acceptedFileTypes = $types;

        return $this;
    }

    /**
     * Get accepted file types.
     *
     * @return array<string>|null
     */
    public function getAcceptedFileTypes(): ?array
    {
        return $this->acceptedFileTypes;
    }

    /**
     * Shortcut to only allow images.
     */
    public function image(): static
    {
        return $this->acceptedFileTypes(['image/*']);
    }

    /**
     * Enable multiple selection.
     */
    public function multiple(bool $condition = true): static
    {
        $this->multiple = $condition;

        return $this;
    }

    /**
     * Check if multiple selection is enabled.
     */
    public function isMultiple(): bool
    {
        return $this->multiple;
    }

    /**
     * Set the conversion to use for preview.
     */
    public function previewConversion(string $conversion): static
    {
        $this->previewConversion = $conversion;

        return $this;
    }

    /**
     * Get the preview conversion name.
     */
    public function getPreviewConversion(): string
    {
        return $this->previewConversion;
    }

    /**
     * Get the selected media model.
     */
    public function getSelectedMedia(): ?Media
    {
        $state = $this->getState();

        if ($state === null || $state === '') {
            return null;
        }

        // If state is a URL (string starting with http or /), return null
        // as we can't resolve media from a URL
        if (is_string($state) && (str_starts_with($state, 'http') || str_starts_with($state, '/'))) {
            return null;
        }

        return Media::find((int) $state);
    }

    /**
     * Get the preview URL for the selected media.
     */
    public function getPreviewUrl(): ?string
    {
        $media = $this->getSelectedMedia();

        if ($media === null) {
            return null;
        }

        try {
            if (! $media->disk) {
                return null;
            }

            if ($media->hasGeneratedConversion($this->previewConversion)) {
                return $media->getUrl($this->previewConversion);
            }

            return $media->getStorageUrl();
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Get available media items for the picker modal.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, Media>
     */
    public function getAvailableMedia(string $search = '', string $filterType = 'all'): \Illuminate\Database\Eloquent\Collection
    {
        $query = Media::query()
            ->whereNotNull('disk')
            ->orderBy('created_at', 'desc');

        // Filter by accepted file types
        if ($this->acceptedFileTypes !== null) {
            $query->where(function ($q): void {
                foreach ($this->acceptedFileTypes as $type) {
                    if (str_ends_with($type, '/*')) {
                        $prefix = str_replace('/*', '', $type);
                        $q->orWhere('mime_type', 'like', $prefix . '/%');
                    } else {
                        $q->orWhere('mime_type', $type);
                    }
                }
            });
        }

        // Apply search filter
        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('file_name', 'like', '%' . $search . '%');
            });
        }

        // Apply type filter
        if ($filterType !== 'all') {
            $query->where(function ($q) use ($filterType): void {
                match ($filterType) {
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

        return $query->limit(50)->get();
    }
}
