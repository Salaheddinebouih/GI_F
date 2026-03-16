<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Footer extends Model
{
    protected $fillable = [
        'description',
        'address',
        'phone',
        'email',
        'social_links',
        'quick_links',
        'copyright_text',
        'is_active',
    ];

    protected $casts = [
        'social_links' => 'array',
        'quick_links' => 'array',
        'is_active' => 'boolean',
    ];
}
