<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Navigation extends Model
{
    protected $casts = ['items' => 'array'];
    protected $fillable = ['name', 'handle', 'items'];

    protected static function booted()
    {
        static::saved(function () {
            \Illuminate\Support\Facades\Cache::forget('global_menus');
        });

        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('global_menus');
        });
    }
}
