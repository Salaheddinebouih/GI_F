<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class UserStatusWidget extends Widget
{
    protected static string $view = 'filament.widgets.user-status-widget';
    
    protected int | string | array $columnSpan = 'full';
    
    protected static ?int $sort = 100; // Afficher en bas du dashboard
    
    public function getUserStatus(): array
    {
        $user = Auth::user();
        
        // Dans Laravel, par défaut il n'y a pas de champ 'is_active', 
        // on considère que l'utilisateur est actif s'il peut se connecter
        $isActive = true;
        
        return [
            'name' => $user->name ?? 'Utilisateur',
            'email' => $user->email ?? '',
            'is_active' => $isActive,
            'last_login' => now()->format('d/m/Y à H:i'),
        ];
    }
}
