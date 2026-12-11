<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->visible(fn () => auth()->user()?->role === 'admin' || auth()->user()?->id === $this->record->assigned_chef_id),
            Actions\DeleteAction::make()
                ->visible(fn () => auth()->user()?->role === 'admin'),
        ];
    }
}
