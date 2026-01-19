<?php

namespace App\Filament\Resources\SpinEntries\Pages;

use App\Filament\Resources\SpinEntries\SpinEntryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSpinEntry extends EditRecord
{
    protected static string $resource = SpinEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
