<?php

namespace App\Filament\Resources\Bakuls\Pages;

use App\Filament\Resources\Bakuls\BakulResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBakuls extends ListRecords
{
    protected static string $resource = BakulResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
