<?php

namespace App\Filament\Resources\Sapronas\Pages;

use App\Filament\Resources\Sapronas\SapronaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSapronas extends ListRecords
{
    protected static string $resource = SapronaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
