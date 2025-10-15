<?php

namespace App\Filament\Resources\Clients\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Placeholder; // 👈 Importa este componente
use Filament\Schemas\Schema;

class ClientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('slug')
                    ->required()
                    ->label('Slug')
                    ->placeholder('Mysql')
                    ->maxLength(100)
                    ->helperText('Nombre en minusculas de la URL del ícono del CDN.'),

                TextInput::make('name')
                    ->required()
                    ->label('Link')
                    ->placeholder('https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/mysql/mysql-original.svg')
                    ->maxLength(150)
                    ->helperText('Link exacto del archivo del ícono del CDN.'),

                Toggle::make('enabled')
                    ->required()
                    ->label('Habilitado')
                    ->default(true),
                
                // --- Nota informativa estática con Placeholder ---
                \Filament\Forms\Components\Placeholder::make('icon_source_note')
                    ->label('Nota') // Quita el label del campo para que no ocupe espacio innecesario
                    ->content(
                        'ℹ️ El link del icono en SVG se obtienen de: ' .
                        // El HTML está aquí para que el enlace sea clicable
                        '<a href="https://devicon.dev/" target="_blank" rel="noopener noreferrer">https://devicon.dev/</a>'
                    )
                    // ESTO ES CLAVE: Indica a Filament que renderice el contenido como HTML
                    ->html() 
                    ->columnSpanFull(),
                // ------------------------------------------------
            ]);
    }
}

