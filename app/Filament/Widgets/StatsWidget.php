<?php

namespace App\Filament\Widgets;

use App\Models\Contact;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;
    
    protected function getStats(): array
    {
        $totalContacts = Contact::count();
        $todayContacts = Contact::whereDate('created_at', today())->count();
        $unreadContacts = Contact::where('is_read', false)->count();
        $readContacts = Contact::where('is_read', true)->count();
        $lastContact = Contact::latest()->first();

        return [
            Stat::make('Total des contacts', $totalContacts)
                ->description('Nombre total de contacts')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success')
                ->chart([7, 12, 15, 18, 22, 25, $totalContacts]),

            Stat::make('Contacts non lus', $unreadContacts)
                ->description('À traiter')
                ->descriptionIcon('heroicon-m-envelope')
                ->color('warning')
                ->url(route('filament.admin.resources.contacts.index', ['tableFilters' => ['is_read' => ['value' => false]]])),

            Stat::make('Contacts lus', $readContacts)
                ->description('Traités')
                ->descriptionIcon('heroicon-m-envelope-open')
                ->color('success')
                ->url(route('filament.admin.resources.contacts.index', ['tableFilters' => ['is_read' => ['value' => true]]])),

            Stat::make('Contacts aujourd\'hui', $todayContacts)
                ->description('Nouveaux contacts du jour')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('info'),
        ];
    }
}
