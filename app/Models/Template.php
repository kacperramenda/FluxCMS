<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Template extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'components',
        'thumbnail',
        'is_active',
    ];

    protected $casts = [
        'components' => 'array',
        'is_active' => 'boolean',
    ];

    protected static function booted()
    {
        static::creating(function ($template) {
            if (empty($template->slug)) {
                $template->slug = Str::slug($template->name);
            }
        });

        static::updating(function ($template) {
            if ($template->isDirty('name') && empty($template->slug)) {
                $template->slug = Str::slug($template->name);
            }
        });

        static::saved(function () {
            clearCmsCache('templates');
        });

        static::deleted(function () {
            clearCmsCache('templates');
        });
    }

    /**
     * Pobierz wszystkie aktywne szablony
     */
    public static function active()
    {
        return static::where('is_active', true)->get();
    }
}
