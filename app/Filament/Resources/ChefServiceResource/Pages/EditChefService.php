<?php

namespace App\Filament\Resources\ChefServiceResource\Pages;

use App\Filament\Resources\ChefServiceResource;
use Filament\Resources\Pages\EditRecord;

class EditChefService extends EditRecord
{
    protected static string $resource = ChefServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}
