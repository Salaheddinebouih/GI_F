<?php

namespace App\Services;

class IconMapper
{
    /**
     * Map simple icon names to Heroicon names
     */
    private static array $iconMap = [
        'eye' => 'heroicon-o-eye',
        'target' => 'heroicon-o-target',
        'sun' => 'heroicon-o-sun',
        'zap' => 'heroicon-o-lightning-bolt',
        'battery' => 'heroicon-o-battery-100',
        'home' => 'heroicon-o-home',
        'wrench' => 'heroicon-o-wrench',
        'chart' => 'heroicon-o-chart-bar',
        'users' => 'heroicon-o-users',
        'settings' => 'heroicon-o-cog-6-tooth',
    ];

    /**
     * Get Heroicon name from simple icon name
     */
    public static function toHeroicon(string $iconName): string
    {
        return self::$iconMap[$iconName] ?? $iconName;
    }

    /**
     * Get simple icon name from Heroicon name
     */
    public static function fromHeroicon(string $heroiconName): string
    {
        $key = array_search($heroiconName, self::$iconMap);
        return $key !== false ? $key : $heroiconName;
    }

    /**
     * Get all available icons mapping
     */
    public static function all(): array
    {
        return self::$iconMap;
    }
}
