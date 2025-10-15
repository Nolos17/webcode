<?php

namespace App\Filament\Resources\Trayectories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TrayectoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('year')
                    ->required()
                    ->label('Año(s)')
                    ->placeholder('2009-2011')
                    ->helperText('Ej: "2009-2011", "March 2011"'),

                TextInput::make('title')
                    ->required()
                    ->label('Título')
                    ->placeholder('Nuestros humildes comienzos'),

                Textarea::make('description')
                    ->columnSpanFull()
                    ->label('Descripción'),

                TextInput::make('order')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->label('Orden'),

                FileUpload::make('image')
                    ->image()
                    ->label('Imagen'),

                Toggle::make('inverted')
                    ->required()
                    ->label('Invertido'),
            ]);
    }
}
