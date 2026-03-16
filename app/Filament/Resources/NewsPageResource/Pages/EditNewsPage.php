<?php

namespace App\Filament\Resources\NewsPageResource\Pages;

use App\Filament\Resources\NewsPageResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditNewsPage extends EditRecord
{
    protected static string $resource = NewsPageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->getRecord()]);
    }
    
    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Page "Actualités" mise à jour')
            ->body('Les modifications ont été enregistrées avec succès.')
            ->duration(5000);
    }
}
