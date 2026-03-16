<?php

namespace App\Filament\Resources\HeaderHeroResource\Pages;

use App\Filament\Resources\HeaderHeroResource;
use Filament\Resources\Pages\ListRecords;

class ListHeaderHeros extends ListRecords
{
    protected static string $resource = HeaderHeroResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Une seule page possible
        ];
    }
}
