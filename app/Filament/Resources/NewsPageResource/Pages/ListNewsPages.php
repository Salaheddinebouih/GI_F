<?php

namespace App\Filament\Resources\NewsPageResource\Pages;

use App\Filament\Resources\NewsPageResource;
use Filament\Resources\Pages\ListRecords;

class ListNewsPages extends ListRecords
{
    protected static string $resource = NewsPageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Une seule page possible
        ];
    }
}
