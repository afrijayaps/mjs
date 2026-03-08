<?php

namespace App\Filament\Resources\SapronaDistributions\Pages;

use App\Filament\Resources\SapronaDistributions\SapronaDistributionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditSapronaDistribution extends EditRecord
{
    protected static string $resource = SapronaDistributionResource::class;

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
