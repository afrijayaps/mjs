<?php

namespace App\Filament\Resources\ContractSettlements\Pages;

use App\Filament\Resources\ContractSettlements\ContractSettlementResource;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\ViewRecord;

class ViewContractSettlement extends ViewRecord
{
    protected static string $resource = ContractSettlementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
            RestoreAction::make(),
            ForceDeleteAction::make(),
        ];
    }
}
