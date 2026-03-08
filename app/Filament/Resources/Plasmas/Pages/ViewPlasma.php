<?php

namespace App\Filament\Resources\Plasmas\Pages;

use App\Filament\Resources\Plasmas\PlasmaResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPlasma extends ViewRecord
{
    protected static string $resource = PlasmaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
