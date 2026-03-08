<?php

namespace App\Filament\Resources\FieldOfficers\Pages;

use App\Filament\Resources\FieldOfficers\FieldOfficerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFieldOfficers extends ListRecords
{
    protected static string $resource = FieldOfficerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
