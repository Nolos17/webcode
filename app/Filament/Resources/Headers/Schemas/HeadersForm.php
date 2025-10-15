<?php

namespace App\Filament\Resources\Headers\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class HeadersForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('titulo')
                    ->required()
                    ->placeholder('Pagina increible y Sofisticada')
                    ->helperText('Título principal del header'),
                TextInput::make('subtitulo')
                    ->placeholder('Desarrollada con Laravel y Filament')
                    ->helperText('Subtítulo del header'),
                TextInput::make('button_text')
                    ->placeholder('Contáctanos')
                    ->helperText('Texto del botón del header'),
                FileUpload::make('image')
                    ->image()
                    ->helperText('Sube una imagen para el header')
            ]);
    }
}
