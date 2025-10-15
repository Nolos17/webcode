<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\FileUpload;
use Filament\Support\Icons\Heroicon;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Información General')
                    ->description('Configura la información básica de tu sitio web.')
                    ->icon(Heroicon::InformationCircle)
                    ->schema([
                        TextInput::make('site_name')
                            ->required()
                            ->label('Nombre del sitio')
                            ->placeholder('Mi web increíble'),

                        TextInput::make('site_web')
                            ->prefix('https://')
                            ->label('Sitio web')
                            ->placeholder('www.example.com'),

                        TextInput::make('email')
                            ->label('Correo electrónico')
                            ->email()
                            ->placeholder('info@example.com'),

                        TextInput::make('phone')
                            ->prefix('+593')
                            ->label('Teléfono')
                            ->tel()
                            ->placeholder('9 999 9999'),

                        TextInput::make('address')
                            ->label('Dirección')
                            ->placeholder('Calle Falsa 123, Quito, Ecuador'),
                    ]),
                Section::make('Redes Sociales')
                    ->description('Agrega las URLs de tus perfiles sociales.')
                    ->icon(Heroicon::Share)
                    ->schema([
                        TextInput::make('linkedin')
                            ->prefix('https://www.linkedin.com/in/')
                            ->placeholder('usuario-ejemplo')
                            ->label('LinkedIn'),

                        TextInput::make('facebook')
                            ->prefix('https://www.facebook.com/')
                            ->placeholder('usuario-ejemplo')
                            ->label('Facebook'),

                        TextInput::make('twitter')
                            ->prefix('https://www.twitter.com/')
                            ->placeholder('usuario-ejemplo')
                            ->label('Twitter'),

                        TextInput::make('instagram')
                            ->prefix('https://www.instagram.com/')
                            ->placeholder('usuario-ejemplo')
                            ->label('Instagram'),
                        TextInput::make('telegram')
                            ->prefix('https://t.me/')
                            ->placeholder('usuario-ejemplo')
                            ->label('Usuario Telegram'),
                    ]),


                Section::make('Medios y Apariencia')
                    ->description('Configura los medios visuales y los colores del sitio.')
                    ->icon(Heroicon::Wrench)   
                    ->schema([
                        FileUpload::make('logo')
                            ->label('Logo del sitio')
                            ->helperText('Se mostrará en la cabecera del sitio.'),
                        
                        FileUpload::make('favicon')
                            ->label('Favicon')
                            ->helperText('Icono que aparece en la pestaña del navegador.'),
                        
                        FileUpload::make('background_page')
                            ->label('Fondo global')
                            ->helperText('Imagen de fondo que se aplicará a toda la página si no hay fondo en secciones específicas.'),
                        
                        TextInput::make('primary_color')
                            ->label('Color principal')
                            ->placeholder('#0d6efd')
                            ->helperText('Color principal de la interfaz, en formato HEX.'),
                        
                        TextInput::make('secondary_color')
                            ->label('Color secundario')
                            ->placeholder('#6c757d')
                            ->helperText('Color secundario de la interfaz, en formato HEX.'),
                    ]),
                Section::make('SEO y Scripts')
                    ->description('Configura los medios visuales y los colores del sitio.')
                    ->icon(Heroicon::ChartBar)
                    ->schema([
                        TextInput::make('meta_title')
                            ->label('Título SEO')
                            ->placeholder('Título de la página'),

                        Textarea::make('meta_description')
                            ->label('Descripción SEO')
                            ->columnSpanFull()
                            ->placeholder('Descripción para SEO'),

                        Textarea::make('meta_keywords')
                            ->label('Palabras clave')
                            ->columnSpanFull()
                            ->placeholder('palabra1, palabra2, palabra3'),

                        Textarea::make('custom_head_script')
                            ->label('Script en <head>')
                            ->columnSpanFull()
                            ->placeholder('<script>...</script>'),

                        Textarea::make('custom_body_script')
                            ->label('Script antes de </body>')
                            ->columnSpanFull()
                            ->placeholder('<script>...</script>'),
                    ]),
                Section::make('Configuraciones')
                    ->description('Otras configuraciones del sitio.')
                    ->icon(Heroicon::Cog)
                    ->schema([
                        Toggle::make('is_maintenance')
                            ->label('Modo mantenimiento')
                            ->required(),

                        TextInput::make('maintenance_message')
                            ->label('Mensaje de mantenimiento')
                            ->placeholder('Sitio en mantenimiento...'),

                        TextInput::make('locale')
                            ->label('Idioma predeterminado')
                            ->required()
                            ->default('es'),

                        TextInput::make('copyright')
                            ->label('Copyright')
                            ->required()
                            ->default('© The Web Code 2025'),
                    ]),

            ]);
    }
}
