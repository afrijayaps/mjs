<?php

namespace App\Filament\Resources\Contracts\Schemas;

use App\Enums\ContractStatus;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ContractInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('contract_number')->label('Nomor Kontrak'),
                TextEntry::make('contract_date')->label('Tanggal Kontrak')->date(),
                TextEntry::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(static fn ($state): string => $state instanceof ContractStatus ? ucfirst($state->value) : ucfirst((string) $state)),
                TextEntry::make('check_ins_count')
                    ->label('Jumlah Check-In')
                    ->counts('checkIns'),
                TextEntry::make('plasma_name_snapshot')->label('Snapshot Plasma'),
                TextEntry::make('farm_name_snapshot')->label('Snapshot Farm'),
                TextEntry::make('cage_name_snapshot')->label('Snapshot Kandang'),
                TextEntry::make('notes')->label('Catatan'),
                TextEntry::make('created_at')->label('Dibuat')->dateTime(),
                TextEntry::make('updated_at')->label('Diupdate')->dateTime(),
            ]);
    }
}
