<?php

namespace App\Filament\Resources\HomepageSettings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class HomepageSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('meta_title'),
                Textarea::make('meta_description')
                    ->columnSpanFull(),
                TextInput::make('intro_title'),
                Textarea::make('intro_text')
                    ->columnSpanFull(),
                FileUpload::make('intro_image')
                    ->image(),
                FileUpload::make('Phenomenals_image')
                    ->image(),
                Textarea::make('Phenomenals_content')
                    ->columnSpanFull(),
                Textarea::make('about_text')
                    ->columnSpanFull(),
                Textarea::make('about_content')
                    ->columnSpanFull(),
                FileUpload::make('empowering_image')
                    ->image(),
                Textarea::make('empowering_content')
                    ->columnSpanFull(),
                TextInput::make('Partnerships_button_text'),
                Textarea::make('Partnerships_text')
                    ->columnSpanFull(),
                Textarea::make('Partnerships_content')
                    ->columnSpanFull(),
                FileUpload::make('contents_image')
                    ->image(),
                TextInput::make('contents_title'),
                TextInput::make('contents_name'),
                TextInput::make('contents_home'),
                TextInput::make('contents_home_owner'),
                TextInput::make('contents_home_company'),
                TextInput::make('contents_home_mail'),
                TextInput::make('contents_international_home'),
                TextInput::make('contents_international_owner'),
                TextInput::make('contents_international_company'),
                TextInput::make('contents_international_mail'),
                TextInput::make('contents_privacy'),
                TextInput::make('contents_copyright'),
                TextInput::make('contents_mothercompany'),
            ]);
    }
}
