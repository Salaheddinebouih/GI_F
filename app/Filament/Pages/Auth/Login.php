<?php

namespace App\Filament\Pages\Auth;

use App\Models\Contact;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;
use Filament\Notifications\Notification;
use Filament\Pages\Auth\Login as BaseLogin;

class Login extends BaseLogin
{
    public function authenticate(): ?LoginResponse
    {
        $response = parent::authenticate();
        
        // Si l'authentification a réussi, afficher une notification pour les contacts non lus
        if ($response) {
            $this->notifyUnreadContacts();
        }
        
        return $response;
    }

    protected function notifyUnreadContacts(): void
    {
        $unreadCount = Contact::where('is_read', false)->count();
        
        if ($unreadCount > 0) {
            Notification::make()
                ->title('Contacts non lus')
                ->body("Vous avez **{$unreadCount}** contact(s) non lu(s) en attente.")
                ->icon('heroicon-o-envelope')
                ->iconColor('warning')
                ->duration(10000) // 10 secondes
                ->actions([
                    \Filament\Notifications\Actions\Action::make('view')
                        ->label('Voir les contacts')
                        ->url(route('filament.admin.resources.contacts.index'))
                        ->button(),
                ])
                ->send();
        } else {
            Notification::make()
                ->title('Bienvenue !')
                ->body('Aucun nouveau contact en attente.')
                ->icon('heroicon-o-check-circle')
                ->iconColor('success')
                ->duration(5000)
                ->send();
        }
    }
}
