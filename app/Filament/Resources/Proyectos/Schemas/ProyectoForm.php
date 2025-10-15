<?php

namespace App\Filament\Resources\Proyectos\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ProyectoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->required()
                    ->placeholder('Proyecto Increíble')
                    ->helperText('Nombre del proyecto'),
                Textarea::make('descripcion')
                    ->columnSpanFull()
                    ->placeholder('Descripción breve del proyecto')
                    ->helperText('Descripción del proyecto'),
                FileUpload::make('image')
                    ->image()
                    ->helperText('Sube una imagen representativa del proyecto'),
                TextInput::make('url')
                    ->url()
                    ->placeholder('https://mi-proyecto.com')
                    ->helperText('URL del proyecto'),
            ]);
    }
}
