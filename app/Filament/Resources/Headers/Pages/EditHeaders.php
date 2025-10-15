<?php

namespace App\Filament\Resources\Headers\Pages;

use App\Filament\Resources\Headers\HeadersResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHeaders extends EditRecord
{
    protected static string $resource = HeadersResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
