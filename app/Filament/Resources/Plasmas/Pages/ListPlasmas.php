<?php

namespace App\Filament\Resources\Plasmas\Pages;

use App\Filament\Resources\Plasmas\PlasmaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPlasmas extends ListRecords
{
    protected static string $resource = PlasmaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
