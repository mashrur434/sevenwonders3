<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('event_date')
                    
                    ->required(),
                TextInput::make('venue')
                    ->required(),
               

                Select::make('city')
                     ->options([
                    'Patuakhali' => 'Patuakhali',
                    'Dhaka' => 'Dhaka',
                    'Chattogram' => 'Chattogram',
                ])
                    ->required(),    
                Select::make('state')
                     ->options([
                    'NSW' => 'NSW',
                    'QLD' => 'QLD',
                    'VIC' => 'VIC',
                ])
                    ->required(),

                 FileUpload::make('images')
                    ->image()
                     ->disk('public')
                     ->directory('events')
                    ->required(), 
                    
                 TextInput::make('ticket_url')
                 ->label('Ticket Link')
    ->url()
    ,   
                
            ]);
    }
}
