<?php

namespace App\Filament\Resources\SectionResource\Pages;

use App\Filament\Resources\SectionResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSection extends CreateRecord
{
    protected static string $resource = SectionResource::class;
    public function getTitle(): string
    {
        return 'Crear Sección';
    }
    
    protected function getRedirectUrl(): string
    {
        return route('filament.admin.resources.section.index'); // Redirige a la lista de secciones
    }
}
