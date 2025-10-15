<?php

namespace App\Filament\Resources\Trayectories\Pages;

use App\Filament\Resources\Trayectories\TrayectoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTrayectories extends ListRecords
{
    protected static string $resource = TrayectoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
