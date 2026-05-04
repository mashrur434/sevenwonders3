<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('type')
                ->label('Section')
                ->options([
                    'quote1' => 'Quote Section 1 (below Hero)',
                    'quote2' => 'Quote Section 2 (below About)',
                    'quote3' => 'Quote Section 3 ("Phenomenal Show" — fixed bg)',
                ])
                ->required(),

            FileUpload::make('image')
                ->label('Background Image')
                ->image()
                ->disk('public')
                ->directory('testimonials')
                ->nullable(),

            Textarea::make('description')
                ->label('Quote Text')
                ->rows(4)
                ->required(),

            TextInput::make('author_name')
                ->label('Author / Attribution')
                ->nullable(),

            Toggle::make('is_active')
                ->label('Active')
                ->default(true),
        ]);
    }
}
