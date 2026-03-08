<?php

namespace App\Filament\Resources\ContractCostParameters\Pages;

use App\Filament\Resources\ContractCostParameters\ContractCostParameterResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditContractCostParameter extends EditRecord
{
    protected static string $resource = ContractCostParameterResource::class;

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
