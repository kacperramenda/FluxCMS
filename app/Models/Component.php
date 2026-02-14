<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Component extends Model
{
    protected $casts = [
        'fields_definition' => 'array',
        'is_layout' => 'boolean',
    ];

    protected $fillable = [
        'name',
        'component_name',
        'category',
        'folder',
        'is_layout',
        'image',
        'fields_definition',
    ];

    protected static function booted()
    {
        static::saved(function () {
            clearCmsCache('components');
        });

        static::deleted(function () {
            clearCmsCache('components');
        });
    }
}
