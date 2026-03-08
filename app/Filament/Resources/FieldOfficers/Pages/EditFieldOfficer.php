<?php

namespace App\Filament\Resources\FieldOfficers\Pages;

use App\Filament\Resources\FieldOfficers\FieldOfficerResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditFieldOfficer extends EditRecord
{
    protected static string $resource = FieldOfficerResource::class;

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
