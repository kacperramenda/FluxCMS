<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class DeliveryMethod extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'estimated_days',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'estimated_days' => 'integer',
    ];

    protected static function booted()
    {
        static::saved(function () {
            clearCmsCache('shop_pages');
        });

        static::deleted(function () {
            clearCmsCache('shop_pages');
        });
    }
}
