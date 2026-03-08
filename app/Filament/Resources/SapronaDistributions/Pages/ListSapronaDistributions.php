<?php

namespace App\Filament\Resources\SapronaDistributions\Pages;

use App\Filament\Resources\SapronaDistributions\SapronaDistributionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSapronaDistributions extends ListRecords
{
    protected static string $resource = SapronaDistributionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
