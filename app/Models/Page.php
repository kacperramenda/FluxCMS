<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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

    public function template()
    {
        return $this->belongsTo(Template::class);
    }
}
