<?php

namespace App\Filament\Resources\Firsts\Pages;

use App\Filament\Resources\Firsts\FirstResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFirsts extends ListRecords
{
    protected static string $resource = FirstResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
