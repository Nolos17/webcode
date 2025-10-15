<?php

namespace App\Filament\Resources\Trayectories\Pages;

use App\Filament\Resources\Trayectories\TrayectoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTrayectory extends EditRecord
{
    protected static string $resource = TrayectoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
