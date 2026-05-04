<?php

namespace App\Filament\Resources\Blogs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BlogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->required(),

            DatePicker::make('post_date')
                ->required(),

            Textarea::make('description')
                ->label('Content')
                ->rows(6)
                ->columnSpanFull(),

            Toggle::make('is_active')
                ->label('Published')
                ->default(true),
        ]);
    }
}
