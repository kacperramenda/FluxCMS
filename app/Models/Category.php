<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'parent_id',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    protected $appends = ['image_url'];

    protected static function booted()
    {
        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });

        static::saved(function () {
            clearCmsCache('categories');
            Cache::forget('sitemap_xml');
        });

        static::deleted(function () {
            clearCmsCache('categories');
            Cache::forget('sitemap_xml');
        });
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('order');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function activeProducts(): HasMany
    {
        return $this->hasMany(Product::class)->where('is_active', true);
    }

    /**
     * Get all ancestor categories
     */
    public function ancestors()
    {
        $ancestors = collect();
        $parent = $this->parent;

        while ($parent) {
            $ancestors->prepend($parent);
            $parent = $parent->parent;
        }

        return $ancestors;
    }

    /**
     * Get full path name (e.g., "Parent > Child > Grandchild")
     */
    public function getFullPathAttribute(): string
    {
        $ancestors = $this->ancestors();
        $ancestors->push($this);

        return $ancestors->pluck('name')->implode(' > ');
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
