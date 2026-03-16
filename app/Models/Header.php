<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Header extends Model
{
    protected $fillable = [
        'logo',
        'menu_items',
        'contact_button_text',
        'contact_button_link',
        'is_active',
    ];

    protected $casts = [
        'menu_items' => 'array',
        'is_active' => 'boolean',
    ];
}
