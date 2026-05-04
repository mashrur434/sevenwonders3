<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            DatePicker::make('event_date')
                ->required(),

            TextInput::make('venue')
                ->required(),

            TextInput::make('city')
                ->required(),

            TextInput::make('state')
                ->required(),

            TextInput::make('latitude')
                ->numeric()
                ->step('any')
                ->minValue(-90)
                ->maxValue(90)
                ->nullable(),

            TextInput::make('longitude')
                ->numeric()
                ->step('any')
                ->minValue(-180)
                ->maxValue(180)
                ->nullable(),

            TextInput::make('ticket_url')
                ->label('Ticket Link')
                ->url()
                ->nullable(),

            FileUpload::make('image')
                ->label('Event Image')
                ->image()
                ->disk('public')
                ->directory('events')
                ->nullable(),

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
