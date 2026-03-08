<?php

namespace App\Filament\Resources\Sapronas\Pages;

use App\Filament\Resources\Sapronas\SapronaResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSaprona extends ViewRecord
{
    protected static string $resource = SapronaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
