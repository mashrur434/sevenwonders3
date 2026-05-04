<?php

namespace App\Filament\Resources\Videos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class VideoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('Video Title')
                ->required(),

            TextInput::make('youtube_url')
                ->label('YouTube URL')
                ->url()
                ->prefix('https://')
                ->placeholder('https://www.youtube.com/watch?v=...')
                ->required(),

            TextInput::make('sort_order')
                ->label('Display Order')
                ->numeric()
                ->default(0),

            Toggle::make('is_active')
                ->label('Active')
                ->default(true),
        ]);
    }
}
