<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Navigation extends Model
{
    protected $casts = ['items' => 'array'];
    protected $fillable = ['name', 'handle', 'items'];
}
