<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Services\IconMapper;

class AboutPage extends Model
{
    protected $fillable = [
        'title',
        'content',
        'mission',
        'vision',
        'mission_icon',
        'vision_icon',
        'values',
        'team_section',
        'image',
        'is_active',
    ];

    protected $casts = [
        'team_section' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get vision_icon as Heroicon format
     */
    public function getVisionIconAttribute($value): string
    {
        return IconMapper::toHeroicon($value ?? 'eye');
    }

    /**
     * Get mission_icon as Heroicon format
     */
    public function getMissionIconAttribute($value): string
    {
        return IconMapper::toHeroicon($value ?? 'target');
    }

    /**
     * Set vision_icon - accepts both simple names and Heroicon names
     */
    public function setVisionIconAttribute($value): void
    {
        $this->attributes['vision_icon'] = IconMapper::fromHeroicon($value);
    }

    /**
     * Set mission_icon - accepts both simple names and Heroicon names
     */
    public function setMissionIconAttribute($value): void
    {
        $this->attributes['mission_icon'] = IconMapper::fromHeroicon($value);
    }
}

