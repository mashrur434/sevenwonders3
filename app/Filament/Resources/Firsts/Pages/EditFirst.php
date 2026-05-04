<?php

namespace App\Filament\Resources\Firsts\Pages;

use App\Filament\Resources\Firsts\FirstResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFirst extends EditRecord
{
    protected static string $resource = FirstResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
