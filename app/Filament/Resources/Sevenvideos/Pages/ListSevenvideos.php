<?php

namespace App\Filament\Resources\Sevenvideos\Pages;

use App\Filament\Resources\Sevenvideos\SevenvideosResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSevenvideos extends ListRecords
{
    protected static string $resource = SevenvideosResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
