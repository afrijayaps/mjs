<?php

namespace App\Filament\Resources\CheckIns\Schemas;

use App\Enums\ContractStatus;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CheckInInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('check_in_date')->label('Tanggal')->date(),
                TextEntry::make('contract.contract_number')->label('Kontrak Turunan'),
                TextEntry::make('contract.status')
                    ->label('Status Kontrak')
                    ->badge()
                    ->formatStateUsing(static fn ($state): string => $state instanceof ContractStatus ? ucfirst($state->value) : ucfirst((string) $state)),
                TextEntry::make('plasma.name')->label('Plasma'),
                TextEntry::make('farm.name')->label('Farm'),
                TextEntry::make('cage.name')->label('Kandang'),
                TextEntry::make('initial_population')->label('Populasi')->numeric(),
                TextEntry::make('notes')->label('Keterangan'),
                TextEntry::make('created_at')->label('Dibuat')->dateTime(),
                TextEntry::make('updated_at')->label('Diupdate')->dateTime(),
            ]);
    }
}
