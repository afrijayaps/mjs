<?php

namespace App\Filament\Resources\ContractUmbrellas\Pages;

use App\Filament\Resources\ContractUmbrellas\ContractUmbrellaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListContractUmbrellas extends ListRecords
{
    protected static string $resource = ContractUmbrellaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
