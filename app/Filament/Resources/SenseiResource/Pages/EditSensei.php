<?php

namespace App\Filament\Resources\SenseiResource\Pages;

use App\Filament\Resources\SenseiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSensei extends EditRecord
{
    protected static string $resource = SenseiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
    public function getTitle(): string
    {
        return 'Editar Sensei';
    }
    public function getRedirectUrl(): string
    {
        return route('filament.admin.resources.sensei.index'); // Redirige a la lista de senseis
    }
}
