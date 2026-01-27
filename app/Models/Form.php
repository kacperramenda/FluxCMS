<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    protected $fillable = ['name', 'handle', 'schema', 'emails_to', 'subject', 'success_message', 'submit_label', 'smtp_settings'];

    protected $casts = [
        'schema' => 'array',
        'smtp_settings' => 'array',
    ];

    public function submissions()
    {
        return $this->hasMany(FormSubmission::class);
    }
}
