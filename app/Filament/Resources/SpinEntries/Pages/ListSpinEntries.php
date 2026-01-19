<?php

namespace App\Filament\Resources\SpinEntries\Pages;

use App\Filament\Resources\SpinEntries\SpinEntryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSpinEntries extends ListRecords
{
    protected static string $resource = SpinEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
