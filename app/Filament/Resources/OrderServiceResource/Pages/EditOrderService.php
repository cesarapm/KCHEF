<?php

namespace App\Filament\Resources\OrderServiceResource\Pages;

use App\Filament\Resources\OrderServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOrderService extends EditRecord
{
    protected static string $resource = OrderServiceResource::class;

    protected bool $hasDraftSavedIndicator = false;

    public static function canAccess(array $parameters = []): bool
    {
        $user = auth()->user();
        
        // Admin siempre puede
        if ($user?->role === 'admin') {
            return true;
        }
        
        // Chef solo si es el asignado al servicio
        if ($user?->role === 'chef' && isset($parameters['record'])) {
            $record = $parameters['record'];
            return $user->id === $record->assigned_chef_id;
        }
        
        return false;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->visible(fn () => auth()->user()?->role === 'admin'),
        ];
    }

    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction(),
        ];
    }
}

