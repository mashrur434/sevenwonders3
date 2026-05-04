<?php

namespace App\Filament\Resources\Firsts;

use App\Filament\Resources\Firsts\Pages\CreateFirst;
use App\Filament\Resources\Firsts\Pages\EditFirst;
use App\Filament\Resources\Firsts\Pages\ListFirsts;
use App\Filament\Resources\Firsts\Schemas\FirstForm;
use App\Filament\Resources\Firsts\Tables\FirstsTable;
use App\Models\First;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FirstResource extends Resource
{
    protected static ?string $model = First::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'First';

    public static function form(Schema $schema): Schema
    {
        return FirstForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FirstsTable::configure($table);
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
            'index' => ListFirsts::route('/'),
            'create' => CreateFirst::route('/create'),
            'edit' => EditFirst::route('/{record}/edit'),
        ];
    }
}
