<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Page extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'page_content',
        'template_id',
        'seo_title',
        'seo_description',
        'og_image',
        'seo_metadata',
    ];

    protected $casts = [
        'page_content' => 'array',
    ];

    protected static function booted()
    {
        static::saved(function () {
            clearCmsCache('pages');
            Cache::forget('sitemap_xml');
        });

        static::deleted(function () {
            clearCmsCache('pages');
            Cache::forget('sitemap_xml');
        });
    }

    public function template()
    {
        return $this->belongsTo(Template::class);
    }
}
