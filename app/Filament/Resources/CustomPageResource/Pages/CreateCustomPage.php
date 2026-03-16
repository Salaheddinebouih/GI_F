<?php

namespace App\Filament\Resources\CustomPageResource\Pages;

use App\Filament\Resources\CustomPageResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateCustomPage extends CreateRecord
{
    protected static string $resource = CustomPageResource::class;
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    
    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Page créée')
            ->body('La nouvelle page a été créée avec succès.');
    }
    
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Si settings est vide, initialiser avec un tableau vide
        if (!isset($data['settings']) || empty($data['settings'])) {
            $data['settings'] = [];
        }
        
        return $data;
    }
}
