<?php

namespace App\Filament\Resources\DBDResource\Pages;

use App\Filament\Resources\DBDResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDBD extends EditRecord
{
    protected static string $resource = DBDResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
