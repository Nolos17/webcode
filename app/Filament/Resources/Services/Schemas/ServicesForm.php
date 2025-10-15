<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ServicesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('icon')
                    ->required()
                    ->placeholder('fas fa-robot')
                    ->helperText('Icono de FontAwesome. Ejemplo: fas fa-robot'),
                TextInput::make('title')
                    ->required()
                    ->placeholder('Inteligencia artificial')
                    ->helperText('Título del servicio'),
                Textarea::make('description')
                    ->placeholder('Ofrecemos servicios de integración de IA para optimizar tus procesos y mejorar la experiencia del usuario.')
                    ->helperText('Descripción del servicio')
                    ->columnSpanFull(),
                
                // --- Nota informativa estática con Placeholder ---
                \Filament\Forms\Components\Placeholder::make('icon_source_note')
                    ->label('Nota') // Quita el label del campo para que no ocupe espacio innecesario
                    ->content(
                        'ℹ️ Puedes buscar iconos en: ' .
                        // El HTML está aquí para que el enlace sea clicable
                        '<a href="https://fontawesome.com/icons" target="_blank" rel="noopener noreferrer">https://fontawesome.com/icons</a>'
                    )
                    // ESTO ES CLAVE: Indica a Filament que renderice el contenido como HTML
                    ->html() 
                    ->columnSpanFull(),
                // ------------------------------------------------

                
            ]);
    }
}
