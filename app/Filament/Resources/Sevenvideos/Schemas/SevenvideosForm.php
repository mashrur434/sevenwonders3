<?php

namespace App\Filament\Resources\Sevenvideos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;

use Filament\Schemas\Schema;

class SevenvideosForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                  
            
            TextInput::make('title')
                ->required()
                ->maxLength(255),

            FileUpload::make('video')
                 ->disk('public')
                ->directory('sevenvideos')
                ->acceptedFileTypes(['video/mp4'])
                ->required()
                ->maxSize(102400),

            Toggle::make('active')
                ->default(true),
        
            ]);
    }
}
