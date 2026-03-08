<?php

namespace App\Filament\Resources\ContractCostParameters\Pages;

use App\Filament\Resources\ContractCostParameters\ContractCostParameterResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewContractCostParameter extends ViewRecord
{
    protected static string $resource = ContractCostParameterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
