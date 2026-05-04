<?php

namespace App\Filament\Resources\Seconds;

use App\Filament\Resources\Seconds\Pages\CreateSecond;
use App\Filament\Resources\Seconds\Pages\EditSecond;
use App\Filament\Resources\Seconds\Pages\ListSeconds;
use App\Filament\Resources\Seconds\Schemas\SecondForm;
use App\Filament\Resources\Seconds\Tables\SecondsTable;
use App\Models\Second;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SecondResource extends Resource
{
    protected static ?string $model = Second::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Second';

    public static function form(Schema $schema): Schema
    {
        return SecondForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SecondsTable::configure($table);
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
            'index' => ListSeconds::route('/'),
            'create' => CreateSecond::route('/create'),
            'edit' => EditSecond::route('/{record}/edit'),
        ];
    }
}
