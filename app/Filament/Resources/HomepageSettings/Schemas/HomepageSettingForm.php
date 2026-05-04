<?php

namespace App\Filament\Resources\HomepageSettings\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class HomepageSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Homepage Settings')
                ->tabs([
                    Tab::make('Hero')
                        ->schema([
                            Section::make('Hero Section')
                                ->schema([
                                    TextInput::make('hero_title1')
                                        ->label('Title Line 1 (e.g. SEVENTH WONDER)')
                                        ->default('SEVENTH WONDER'),
                                    TextInput::make('hero_subtitle')
                                        ->label('Subtitle (e.g. PERFORMS)')
                                        ->default('PERFORMS'),
                                    TextInput::make('hero_title2')
                                        ->label('Title Line 2 (e.g. FLEETWOOD MAC)')
                                        ->default('FLEETWOOD MAC'),
                                    TextInput::make('hero_ticket_url')
                                        ->label('Buy Tickets URL')
                                        ->nullable(),
                                    FileUpload::make('hero_video')
                                        ->label('Background Video')
                                        ->disk('public')
                                        ->directory('videos')
                                        ->acceptedFileTypes(['video/mp4', 'video/webm'])
                                        ->nullable(),
                                ]),
                        ]),

                    Tab::make('Quote 3')
                        ->schema([
                            Section::make('Quote Section 3 — "Phenomenal Show"')
                                ->schema([
                                    FileUpload::make('quote3_image')
                                        ->label('Background Image')
                                        ->image()
                                        ->disk('public')
                                        ->directory('sections')
                                        ->nullable(),
                                    Textarea::make('quote3_text')
                                        ->label('Quote Text')
                                        ->rows(3)
                                        ->nullable(),
                                    TextInput::make('quote3_author')
                                        ->label('Author / Attribution')
                                        ->nullable(),
                                ]),
                        ]),

                    Tab::make('About')
                        ->schema([
                            Section::make('About Section')
                                ->schema([
                                    TextInput::make('about_title')
                                        ->label('Section Title')
                                        ->nullable(),
                                    Textarea::make('about_content')
                                        ->label('About Text (HTML allowed)')
                                        ->rows(8)
                                        ->nullable(),
                                ]),
                        ]),

                    Tab::make('Partner')
                        ->schema([
                            Section::make('Partner With Us')
                                ->schema([
                                    TextInput::make('partner_heading')
                                        ->label('Heading')
                                        ->nullable(),
                                    Textarea::make('partner_description')
                                        ->label('Description')
                                        ->rows(4)
                                        ->nullable(),
                                    TextInput::make('partner_btn_text')
                                        ->label('Button Text')
                                        ->nullable(),
                                    TextInput::make('partner_btn_url')
                                        ->label('Button URL')
                                        ->url()
                                        ->nullable(),
                                ]),
                        ]),

                    Tab::make('Contact')
                        ->schema([
                            Section::make('Contact')
                                ->schema([
                                    TextInput::make('contact_au_name')->label('AU Contact Name')->nullable(),
                                    TextInput::make('contact_au_company')->label('AU Company')->nullable(),
                                    TextInput::make('contact_au_email')->label('AU Email')->email()->nullable(),
                                    TextInput::make('contact_intl_name')->label('International Contact Name')->nullable(),
                                    TextInput::make('contact_intl_company')->label('International Company')->nullable(),
                                    TextInput::make('contact_intl_email')->label('International Email')->email()->nullable(),
                                ]),
                        ]),
                ])
                ->columnSpanFull(),

        ]);
    }
}
