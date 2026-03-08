<?php

namespace App\Filament\Resources\ContractUmbrellas\Pages;

use App\Filament\Resources\ContractUmbrellas\ContractUmbrellaResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewContractUmbrella extends ViewRecord
{
    protected static string $resource = ContractUmbrellaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
