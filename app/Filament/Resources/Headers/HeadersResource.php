<?php

namespace App\Filament\Resources\Headers;

use App\Filament\Resources\Headers\Pages\CreateHeaders;
use App\Filament\Resources\Headers\Pages\EditHeaders;
use App\Filament\Resources\Headers\Pages\ListHeaders;
use App\Filament\Resources\Headers\Schemas\HeadersForm;
use App\Filament\Resources\Headers\Tables\HeadersTable;
use App\Models\Headers;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class HeadersResource extends Resource
{
    protected static ?string $model = Headers::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'titulo';

    public static function form(Schema $schema): Schema
    {
        return HeadersForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HeadersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHeaders::route('/'),
            'create' => CreateHeaders::route('/create'),
            'edit' => EditHeaders::route('/{record}/edit'),
        ];
    }
}
