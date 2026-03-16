<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = ['category', 'settings'];

    protected $casts = [
        'settings' => 'array',
    ];

    public static $categories = [
        'general' => 'Page Accueil & Sections'
    ];
}
