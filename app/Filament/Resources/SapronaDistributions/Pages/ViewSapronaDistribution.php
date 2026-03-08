<?php

namespace App\Filament\Resources\SapronaDistributions\Pages;

use App\Filament\Resources\SapronaDistributions\SapronaDistributionResource;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSapronaDistribution extends ViewRecord
{
    protected static string $resource = SapronaDistributionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
            RestoreAction::make(),
            ForceDeleteAction::make(),
        ];
    }
}
