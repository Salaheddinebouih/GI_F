<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class QuickActionsWidget extends Widget
{
    protected static ?int $sort = -2; // Positionner en haut
    
    protected int | string | array $columnSpan = [
        'md' => 6,  // Sur tablette/desktop : 6 colonnes sur 12 (moitié)
        'xl' => 4,  // Sur grand écran : 4 colonnes sur 12 (1/3)
    ];
    
    protected static string $view = 'filament.widgets.quick-actions-widget';
}
