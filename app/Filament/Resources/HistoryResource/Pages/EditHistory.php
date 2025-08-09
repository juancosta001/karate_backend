<?php

namespace App\Filament\Resources\HistoryResource\Pages;

use App\Filament\Resources\HistoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHistory extends EditRecord
{
    protected static string $resource = HistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
     public function getTitle(): string
    {
        return 'Editar Historia';
    }
    protected function getRedirectUrl(): string
    {
        return route('filament.admin.resources.history.index'); // Redirige a la lista de historias
    }
}
