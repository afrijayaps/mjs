<?php

namespace App\Filament\Resources\ContractSettlements\Pages;

use App\Filament\Resources\ContractSettlements\ContractSettlementResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListContractSettlements extends ListRecords
{
    protected static string $resource = ContractSettlementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
