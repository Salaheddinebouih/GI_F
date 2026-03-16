<?php

namespace App\Filament\Resources\SolutionsPageResource\Pages;

use App\Filament\Resources\SolutionsPageResource;
use Filament\Resources\Pages\ListRecords;

class ListSolutionsPages extends ListRecords
{
    protected static string $resource = SolutionsPageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Une seule page possible
        ];
    }
}
