<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    public static function canAccess(array $parameters = []): bool
    {
        $user = auth()->user();
        
        // Admin siempre puede
        if ($user?->role === 'admin') {
            return true;
        }
        
        // Chef solo si es el asignado a la orden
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
}

