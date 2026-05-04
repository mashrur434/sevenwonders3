<?php

namespace App\Filament\Resources\Seconds\Pages;

use App\Filament\Resources\Seconds\SecondResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSecond extends EditRecord
{
    protected static string $resource = SecondResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
