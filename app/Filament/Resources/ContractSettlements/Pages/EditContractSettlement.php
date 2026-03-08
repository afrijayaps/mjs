<?php

namespace App\Filament\Resources\ContractSettlements\Pages;

use App\Filament\Resources\ContractSettlements\ContractSettlementResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditContractSettlement extends EditRecord
{
    protected static string $resource = ContractSettlementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
