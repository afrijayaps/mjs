<?php

namespace App\Filament\Resources\ContractCostParameters\Pages;

use App\Filament\Resources\ContractCostParameters\ContractCostParameterResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListContractCostParameters extends ListRecords
{
    protected static string $resource = ContractCostParameterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
