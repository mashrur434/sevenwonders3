<?php

namespace App\Filament\Resources\HeroVideos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class HeroVideoForm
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
                ->directory('herovideos')
                ->acceptedFileTypes(['video/mp4'])
                
                ->maxSize(102400),

                TextInput::make('youtube_link')
                
              
               ->url(),
                
                Toggle::make('active')
                    ->required(),
            ]);
    }
}
