<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Post extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'thumbnail',
        'page_content',
        'template_id',
        'seo_title',
        'seo_description',
        'og_image',
        'is_published',
        'published_at'
    ];

    protected $casts = [
        'page_content' => 'array',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::saved(function () {
            clearCmsCache('posts');
            Cache::forget('sitemap_xml');
        });

        static::deleted(function () {
            clearCmsCache('posts');
            Cache::forget('sitemap_xml');
        });
    }

    public function template()
    {
        return $this->belongsTo(Template::class);
    }
}
