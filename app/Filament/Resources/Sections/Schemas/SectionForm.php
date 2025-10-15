<?php

namespace App\Filament\Resources\Sections\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('slug')
                        ->label('Slug de la sección')
                        ->required()
                        ->maxLength(50)
                        ->disabled(),

                    TextInput::make('title')
                        ->label('Título')
                        ->required()
                        ->maxLength(100),

                    Textarea::make('description')
                        ->label('Descripción')
                        ->columnSpanFull(),

                    TextInput::make('menu_label')
                        ->label('Etiqueta del menú')
                        ->maxLength(50),

                    TextInput::make('order')
                        ->label('Orden')
                        ->required()
                        ->numeric()
                        ->default(0)
                        ->helperText('Sección se mostrará según este orden')
                        ->disabled(),

                    Toggle::make('enabled')
                        ->label('Habilitada')
                        ->required(),

                    Toggle::make('show_in_navbar')
                        ->label('Mostrar en navbar')
                        ->required(),

                    FileUpload::make('background_image')
                        ->label('Imagen de fondo')
                        ->image(),
            ]);
    }
}
