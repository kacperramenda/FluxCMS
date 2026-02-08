<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ShopPage extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'type',
        'page_content',
        'template_id',
        'seo_title',
        'seo_description',
        'og_image',
        'seo_metadata',
    ];

    protected $casts = [
        'page_content' => 'array',
        'seo_metadata' => 'array',
    ];

    public function template()
    {
        return $this->belongsTo(Template::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($shopPage) {
            if (empty($shopPage->slug)) {
                $shopPage->slug = Str::slug($shopPage->name);
            }
        });

        static::saved(function () {
            clearCmsCache('shop_pages');
        });

        static::deleted(function () {
            clearCmsCache('shop_pages');
        });
    }
}
