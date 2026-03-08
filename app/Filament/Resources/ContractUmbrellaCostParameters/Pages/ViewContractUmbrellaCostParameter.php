<?php

namespace App\Filament\Resources\ContractUmbrellaCostParameters\Pages;

use App\Filament\Resources\ContractUmbrellaCostParameters\ContractUmbrellaCostParameterResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewContractUmbrellaCostParameter extends ViewRecord
{
    protected static string $resource = ContractUmbrellaCostParameterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
