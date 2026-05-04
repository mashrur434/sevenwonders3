<?php

namespace App\Filament\Resources\Seconds\Pages;

use App\Filament\Resources\Seconds\SecondResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSeconds extends ListRecords
{
    protected static string $resource = SecondResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
