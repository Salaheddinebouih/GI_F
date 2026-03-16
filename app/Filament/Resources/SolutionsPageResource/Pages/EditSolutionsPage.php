<?php

namespace App\Filament\Resources\SolutionsPageResource\Pages;

use App\Filament\Resources\SolutionsPageResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditSolutionsPage extends EditRecord
{
    protected static string $resource = SolutionsPageResource::class;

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
            ->title('Page "Nos solutions" mise à jour')
            ->body('Les modifications ont été enregistrées avec succès.')
            ->duration(5000);
    }
}
