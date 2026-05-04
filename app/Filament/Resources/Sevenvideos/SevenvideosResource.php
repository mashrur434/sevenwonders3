<?php

namespace App\Filament\Resources\Sevenvideos;

use App\Filament\Resources\Sevenvideos\Pages\CreateSevenvideos;
use App\Filament\Resources\Sevenvideos\Pages\EditSevenvideos;
use App\Filament\Resources\Sevenvideos\Pages\ListSevenvideos;
use App\Filament\Resources\Sevenvideos\Schemas\SevenvideosForm;
use App\Filament\Resources\Sevenvideos\Tables\SevenvideosTable;
use App\Models\sevenvideo;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SevenvideosResource extends Resource
{
    protected static ?string $model = sevenvideo::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'sevenvideos';

    public static function form(Schema $schema): Schema
    {
        return SevenvideosForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SevenvideosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSevenvideos::route('/'),
            'create' => CreateSevenvideos::route('/create'),
            'edit' => EditSevenvideos::route('/{record}/edit'),
        ];
    }
}
