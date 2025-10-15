<?php

namespace App\Filament\Resources\TeamMembers\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TeamMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->label('Nombre y Apellido')
                    ->placeholder('Jorge Rodriguez'),
                    
                TextInput::make('role')
                    ->required()
                    ->label('Rol / Cargo')
                    ->placeholder('Desarrollador Web'),

                FileUpload::make('image')
                    ->required()
                    ->image()
                    ->label('Foto del Miembro')
                    ->helperText('Sube una foto del miembro del equipo. Tamaño recomendado: 400x400px.'),
                TextInput::make('twitter_url')
                    ->url()
                    ->label('URL de Twitter')
                    ->placeholder('https://twitter.com/usuario'),
                TextInput::make('facebook_url')
                    ->url()
                    ->label('URL de Facebook')
                    ->placeholder('https://facebook.com/usuario'),
                TextInput::make('linkedin_url')
                    ->url()
                    ->label('URL de LinkedIn')
                    ->placeholder('https://linkedin.com/in/usuario'),
            ]);
    }
}
