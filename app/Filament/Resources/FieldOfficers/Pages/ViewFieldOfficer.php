<?php

namespace App\Filament\Resources\FieldOfficers\Pages;

use App\Filament\Resources\FieldOfficers\FieldOfficerResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewFieldOfficer extends ViewRecord
{
    protected static string $resource = FieldOfficerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
