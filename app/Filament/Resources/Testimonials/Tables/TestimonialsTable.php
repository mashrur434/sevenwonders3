<?php

namespace App\Filament\Resources\Testimonials\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TestimonialsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('type')
                    ->label('Section')
                    ->formatStateUsing(fn($state) => $state === 'quote1' ? 'Quote 1 (Hero area)' : 'Quote 2 (About area)')
                    ->sortable(),

                TextColumn::make('description')
                    ->label('Quote')
                    ->limit(60)
                    ->searchable(),

                TextColumn::make('author_name')
                    ->label('Author')
                    ->default('—'),

                ImageColumn::make('image')
                    ->label('BG Image')
                    ->square(),

                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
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
