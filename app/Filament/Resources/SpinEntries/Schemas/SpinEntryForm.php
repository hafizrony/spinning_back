<?php

namespace App\Filament\Resources\SpinEntries\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SpinEntryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('client_id')
                    ->required()
                    ->numeric(),
                TextInput::make('title'),
                TextInput::make('phone')
                    ->tel(),
                Select::make('status')
                    ->options(['active' => 'Active', 'won' => 'Won'])
                    ->default('active')
                    ->required(),
                DateTimePicker::make('won_at'),
            ]);
    }
}
