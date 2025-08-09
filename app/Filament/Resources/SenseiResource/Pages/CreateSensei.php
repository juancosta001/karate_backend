<?php

namespace App\Filament\Resources\SenseiResource\Pages;

use App\Filament\Resources\SenseiResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSensei extends CreateRecord
{
    protected static string $resource = SenseiResource::class;
    public function getTitle(): string
    {
        return 'Crear Sensei';
    }
    
    protected function getRedirectUrl(): string
    {
        return route('filament.admin.resources.sensei.index'); // Redirige a la lista de senseis
    }
}
