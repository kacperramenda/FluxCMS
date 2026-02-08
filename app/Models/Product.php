<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'sku',
        'description',
        'price',
        'image',
        'is_active',
        'stock',
        'category_id',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    protected $appends = ['url', 'image_url'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->title);
            }
        });

        static::saved(function () {
            clearCmsCache('products');
            Cache::forget('sitemap_xml');
        });

        static::deleted(function () {
            clearCmsCache('products');
            Cache::forget('sitemap_xml');
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the product URL with category prefix if available
     */
    public function getUrlAttribute(): string
    {
        if ($this->category) {
            return '/' . $this->category->slug . '/' . $this->slug;
        }

        return '/produkt/' . $this->slug;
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
