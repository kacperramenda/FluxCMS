<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Component extends Model
{
    protected $casts = [
        'fields_definition' => 'array',
    ];

    protected $fillable = [
        'name',
        'component_name',
        'category',
        'image',
        'fields_definition',
    ];
}
