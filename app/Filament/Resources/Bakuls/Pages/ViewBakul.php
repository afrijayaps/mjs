<?php

namespace App\Filament\Resources\Bakuls\Pages;

use App\Filament\Resources\Bakuls\BakulResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewBakul extends ViewRecord
{
    protected static string $resource = BakulResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
