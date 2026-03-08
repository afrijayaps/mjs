<?php

namespace App\Filament\Resources\ContractUmbrellaCostParameters\Pages;

use App\Filament\Resources\ContractUmbrellaCostParameters\ContractUmbrellaCostParameterResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListContractUmbrellaCostParameters extends ListRecords
{
    protected static string $resource = ContractUmbrellaCostParameterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
