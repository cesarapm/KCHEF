<?php

namespace App\Filament\Resources\ChefServiceResource\Pages;

use App\Filament\Resources\ChefServiceResource;
use Filament\Resources\Pages\ListRecords;

class ListChefServices extends ListRecords
{
    protected static string $resource = ChefServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}
