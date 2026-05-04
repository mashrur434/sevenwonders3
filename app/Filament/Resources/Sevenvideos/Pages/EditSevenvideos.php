<?php

namespace App\Filament\Resources\Sevenvideos\Pages;

use App\Filament\Resources\Sevenvideos\SevenvideosResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSevenvideos extends EditRecord
{
    protected static string $resource = SevenvideosResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
