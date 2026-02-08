<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'name',
        'sku',
        'image',
        'description',
        'stock',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $appends = ['image_url'];

    protected static function booted()
    {
        static::saved(function () {
            clearCmsCache('products');
        });

        static::deleted(function () {
            clearCmsCache('products');
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the resolved image URL
     */
    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image)) {
            return null;
        }

        // If it's a numeric ID, resolve from media library
        if (is_numeric($this->image)) {
            $media = Media::find((int) $this->image);
            if ($media && $media->disk) {
                try {
                    $url = $media->hasGeneratedConversion('optimized')
                        ? $media->getUrl('optimized')
                        : $media->getStorageUrl();
                    // If in Filament (admin), return full URL
                    if (request() && str_contains(request()->path(), 'admin')) {
                        return $url;
                    }
                    // Otherwise, return relative URL for frontend
                    $parsed = parse_url($url);
                    return ($parsed['path'] ?? '') . (isset($parsed['query']) ? '?' . $parsed['query'] : '');
                } catch (\Throwable) {
                    return null;
                }
            }
            return null;
        }

        // If it's already a URL, return as is
        if (str_starts_with($this->image, 'http') || str_starts_with($this->image, '/')) {
            return $this->image;
        }

        // Otherwise, treat as storage path
        if (request() && str_contains(request()->path(), 'admin')) {
            return url('/storage/' . ltrim($this->image, '/'));
        }
        return '/storage/' . ltrim($this->image, '/');
    }
}
