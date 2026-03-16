<?php

namespace App\Filament\Widgets;

use App\Models\Contact;
use Filament\Notifications\Notification;
use Filament\Widgets\Widget;

class UnreadContactsAlert extends Widget
{
    protected static string $view = 'filament.widgets.unread-contacts-alert';
    
    protected int | string | array $columnSpan = 'full';
    
    protected static ?int $sort = -1; // Afficher en premier sur le dashboard
    
    public static function canView(): bool
    {
        // Toujours afficher le widget pour avoir une vue sur les contacts
        return true;
    }
    
    public function getUnreadCount(): int
    {
        return Contact::where('is_read', false)->count();
    }
    
    public function getTodayCount(): int
    {
        return Contact::where('is_read', false)
            ->whereDate('created_at', today())
            ->count();
    }
    
    public function markAllAsRead(): void
    {
        Contact::where('is_read', false)->update(['is_read' => true]);
        
        Notification::make()
            ->title('Contacts marqués comme lus')
            ->success()
            ->send();
            
        // Rediriger pour recharger la page
        redirect()->to(route('filament.admin.pages.dashboard'));
    }
}
