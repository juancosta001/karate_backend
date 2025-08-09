<?php

namespace App\Filament\Resources\HistoryResource\Pages;

use App\Filament\Resources\HistoryResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateHistory extends CreateRecord
{
    protected static string $resource = HistoryResource::class;
     public function getTitle(): string
    {
        return 'Crear Historia';
    }

    protected function getRedirectUrl(): string
    {
        return route('filament.admin.resources.history.index'); // Redirige a la lista de historias
    }
}
