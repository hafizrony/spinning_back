<?php

namespace App\Filament\Resources\SpinEntries;

use App\Filament\Resources\SpinEntries\Pages\CreateSpinEntry;
use App\Filament\Resources\SpinEntries\Pages\EditSpinEntry;
use App\Filament\Resources\SpinEntries\Pages\ListSpinEntries;
use App\Filament\Resources\SpinEntries\Schemas\SpinEntryForm;
use App\Filament\Resources\SpinEntries\Tables\SpinEntriesTable;
use App\Models\SpinEntry;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SpinEntryResource extends Resource
{
    protected static ?string $model = SpinEntry::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'SpinEntry';

    public static function form(Schema $schema): Schema
    {
        return SpinEntryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SpinEntriesTable::configure($table);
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
            'index' => ListSpinEntries::route('/'),
            'create' => CreateSpinEntry::route('/create'),
            'edit' => EditSpinEntry::route('/{record}/edit'),
        ];
    }
}
