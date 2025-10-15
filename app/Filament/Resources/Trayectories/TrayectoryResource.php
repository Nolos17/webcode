<?php

namespace App\Filament\Resources\Trayectories;

use App\Filament\Resources\Trayectories\Pages\CreateTrayectory;
use App\Filament\Resources\Trayectories\Pages\EditTrayectory;
use App\Filament\Resources\Trayectories\Pages\ListTrayectories;
use App\Filament\Resources\Trayectories\Schemas\TrayectoryForm;
use App\Filament\Resources\Trayectories\Tables\TrayectoriesTable;
use App\Models\Trayectory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TrayectoryResource extends Resource
{
    protected static ?string $model = Trayectory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return TrayectoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TrayectoriesTable::configure($table);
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
            'index' => ListTrayectories::route('/'),
            'create' => CreateTrayectory::route('/create'),
            'edit' => EditTrayectory::route('/{record}/edit'),
        ];
    }
}
