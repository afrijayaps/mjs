<?php

namespace App\Filament\Resources\Cages\Pages;

use App\Filament\Resources\Cages\CageResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCage extends ViewRecord
{
    protected static string $resource = CageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
