<?php

namespace App\Filament\Resources\ProjectsPageResource\Pages;

use App\Filament\Resources\ProjectsPageResource;
use Filament\Resources\Pages\ListRecords;

class ListProjectsPages extends ListRecords
{
    protected static string $resource = ProjectsPageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Une seule page possible
        ];
    }
}
