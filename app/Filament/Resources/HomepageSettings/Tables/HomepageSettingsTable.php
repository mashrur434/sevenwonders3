<?php

namespace App\Filament\Resources\HomepageSettings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HomepageSettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('meta_title')
                    ->searchable(),
                TextColumn::make('intro_title')
                    ->searchable(),
                ImageColumn::make('intro_image'),
                ImageColumn::make('Phenomenals_image'),
                ImageColumn::make('empowering_image'),
                TextColumn::make('Partnerships_button_text')
                    ->searchable(),
                ImageColumn::make('contents_image'),
                TextColumn::make('contents_title')
                    ->searchable(),
                TextColumn::make('contents_name')
                    ->searchable(),
                TextColumn::make('contents_home')
                    ->searchable(),
                TextColumn::make('contents_home_owner')
                    ->searchable(),
                TextColumn::make('contents_home_company')
                    ->searchable(),
                TextColumn::make('contents_home_mail')
                    ->searchable(),
                TextColumn::make('contents_international_home')
                    ->searchable(),
                TextColumn::make('contents_international_owner')
                    ->searchable(),
                TextColumn::make('contents_international_company')
                    ->searchable(),
                TextColumn::make('contents_international_mail')
                    ->searchable(),
                TextColumn::make('contents_privacy')
                    ->searchable(),
                TextColumn::make('contents_copyright')
                    ->searchable(),
                TextColumn::make('contents_mothercompany')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
