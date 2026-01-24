<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'seo_title',
        'seo_description',
        'og_image',
        'seo_metadata',
    ];
    protected $casts = [
        'content' => 'array',
    ];
}
