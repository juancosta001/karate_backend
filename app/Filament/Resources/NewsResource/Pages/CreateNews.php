<?php

namespace App\Filament\Resources\NewsResource\Pages;

use App\Filament\Resources\NewsResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateNews extends CreateRecord
{
    protected static string $resource = NewsResource::class;
    public function getTitle(): string
    {
        return 'Crear Noticia';
    }
    
    protected function getRedirectUrl(): string
    {
        return route('filament.admin.resources.news.index'); // Redirige a la lista de noticias
    }
}
