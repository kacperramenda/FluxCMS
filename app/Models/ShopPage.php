<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ShopPage extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'type',
        'content',
    ];

    protected $casts = [
        'content' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($shopPage) {
            if (empty($shopPage->slug)) {
                $shopPage->slug = Str::slug($shopPage->name);
            }
        });
    }
}
