<?php

namespace App\Filament\Resources\Firsts\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class FirstForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                    ->image()
                     ->disk('public')
                     ->directory('first')
                    ->required(),
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                    
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull()
                    ->maxLength(500),
            ]);
    }
}
