<?php

namespace App\Filament\Resources\HeaderHeroResource\Pages;

use App\Filament\Resources\HeaderHeroResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditHeaderHero extends EditRecord
{
    protected static string $resource = HeaderHeroResource::class;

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
            ->title('Header & Hero mis à jour')
            ->body('Les modifications ont été enregistrées avec succès.')
            ->duration(5000);
    }
}
