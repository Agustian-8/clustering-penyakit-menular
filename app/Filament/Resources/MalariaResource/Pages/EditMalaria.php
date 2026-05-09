<?php

namespace App\Filament\Resources\MalariaResource\Pages;

use App\Filament\Resources\MalariaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMalaria extends EditRecord
{
    protected static string $resource = MalariaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
