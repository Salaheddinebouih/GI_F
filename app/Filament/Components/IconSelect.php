<?php

namespace App\Filament\Components;

use App\Enums\HeroIcon;
use Filament\Forms\Components\Select;

/**
 * Composant Select pour choisir des icons Heroicon
 */
class IconSelect
{
    /**
     * Créer un Select pour choisir une icône (requis)
     */
    public static function create(string $fieldName = 'icon'): Select
    {
        return Select::make($fieldName)
            ->label('Icône')
            ->options(HeroIcon::options())
            ->searchable()
            ->preload()
            ->helperText('Choisissez une icône Heroicon')
            ->required();
    }

    /**
     * Créer un Select pour choisir une icône (optionnel)
     */
    public static function optional(string $fieldName = 'icon'): Select
    {
        return self::create($fieldName)
            ->required(false)
            ->nullable();
    }
}
