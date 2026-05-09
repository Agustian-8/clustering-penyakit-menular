<?php

namespace App\Filament\Resources\MalariaResource\Pages;

use App\Filament\Resources\MalariaResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewMalaria extends ViewRecord
{
    protected static string $resource = MalariaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->color('warning'),
            Actions\DeleteAction::make()
                ->color('danger'),
            Actions\Action::make('back')
                ->label('Kembali')
                ->url(static::$resource::getUrl('index'))
                ->color('gray'),
        ];
    }
}