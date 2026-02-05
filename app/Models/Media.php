<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\MediaCollections\Models\Media as BaseMedia;
use Spatie\MediaLibrary\Support\ImageFactory;

class Media extends BaseMedia
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'model_type',
        'model_id',
        'uuid',
        'collection_name',
        'name',
        'file_name',
        'mime_type',
        'disk',
        'conversions_disk',
        'size',
        'manipulations',
        'custom_properties',
        'generated_conversions',
        'responsive_images',
        'order_column',
    ];

    /**
     * Register media conversions for thumbnails and webp optimization.
     */
    public function registerMediaConversions(): void
    {
        $this->addMediaConversion('thumbnail')
            ->fit(Fit::Crop, 300, 300)
            ->format('webp')
            ->quality(75)
            ->optimize()
            ->nonQueued();

        $this->addMediaConversion('preview')
            ->fit(Fit::Contain, 800, 800)
            ->format('webp')
            ->quality(80)
            ->optimize()
            ->nonQueued();

        $this->addMediaConversion('optimized')
            ->fit(Fit::Max, 1920, 1920)
            ->format('webp')
            ->quality(85)
            ->optimize()
            ->nonQueued();

        // Original size but optimized and converted to WebP for smaller file size
        $this->addMediaConversion('original-optimized')
            ->format('webp')
            ->quality(85)
            ->optimize()
            ->keepOriginalImageFormat()
            ->nonQueued();
    }

    /**
     * Get the alt text for the media.
     */
    protected function alt(): Attribute
    {
        return Attribute::make(
            get: fn(): ?string => $this->getCustomProperty('alt'),
            set: fn(?string $value): array => ['custom_properties' => array_merge(
                $this->custom_properties ?? [],
                ['alt' => $value]
            )],
        );
    }

    /**
     * Get the title for the media.
     */
    protected function title(): Attribute
    {
        return Attribute::make(
            get: fn(): ?string => $this->getCustomProperty('title'),
            set: fn(?string $value): array => ['custom_properties' => array_merge(
                $this->custom_properties ?? [],
                ['title' => $value]
            )],
        );
    }

    /**correct storage URL for the media file.
     * This is preferred over getUrl() since we store files directly in storage.
     */
    public function getStorageUrl(): ?string
    {
        if (!$this->disk) {
            return null;
        }

        $fileName = $this->file_name ?? '';

        // If file_name looks like a path (contains a slash), use it directly.
        $possiblePaths = [];
        if (str_contains($fileName, '/')) {
            $possiblePaths[] = $fileName;
        } else {
            // Common locations we store uploads in
            $possiblePaths[] = 'media/' . $fileName;
            $possiblePaths[] = $fileName;
        }

        foreach ($possiblePaths as $path) {
            if (Storage::disk($this->disk)->exists($path)) {
                return Storage::disk($this->disk)->url($path);
            }
        }

        // As a last resort try Spatie's path generation
        try {
            return $this->getUrl();
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Get the thumbnail URL for the media.
     */
    public function getThumbnailUrl(): string
    {
        if ($this->hasGeneratedConversion('thumbnail')) {
            return $this->getUrl('thumbnail');
        }

        return $this->getStorageUrl() ??
            $this->getUrl();
    }

    /**
     * Get the preview URL for the media.
     */
    public function getPreviewUrl(): string
    {
        if ($this->hasGeneratedConversion('preview')) {
            return $this->getUrl('preview');
        }

        return $this->getUrl();
    }

    /**
     * Check if the media is an image.
     */
    public function isImage(): bool
    {
        return str_starts_with($this->mime_type ?? '', 'image/');
    }

    /**
     * Get formatted file size.
     */
    public function getFormattedSize(): string
    {
        $bytes = $this->size;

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

    /**
     * Get dimensions for images.
     *
     * @return array{width: int|null, height: int|null}
     */
    public function getDimensions(): array
    {
        if (! $this->isImage()) {
            return ['width' => null, 'height' => null];
        }

        $path = $this->getPath();

        if (! file_exists($path)) {
            return ['width' => null, 'height' => null];
        }

        $imageSize = @getimagesize($path);

        if ($imageSize === false) {
            return ['width' => null, 'height' => null];
        }

        return [
            'width' => $imageSize[0],
            'height' => $imageSize[1],
        ];
    }
}
