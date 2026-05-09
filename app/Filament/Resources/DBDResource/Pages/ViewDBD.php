<?php

namespace App\Filament\Resources\DBDResource\Pages;

use App\Filament\Resources\DBDResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewDBD extends ViewRecord
{
    protected static string $resource = DBDResource::class;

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