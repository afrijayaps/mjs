<?php

namespace App\Filament\Resources\ContractUmbrellaCostParameters\Pages;

use App\Filament\Resources\ContractUmbrellaCostParameters\ContractUmbrellaCostParameterResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditContractUmbrellaCostParameter extends EditRecord
{
    protected static string $resource = ContractUmbrellaCostParameterResource::class;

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
