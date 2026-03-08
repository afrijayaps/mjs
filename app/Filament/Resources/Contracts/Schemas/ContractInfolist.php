<?php

namespace App\Filament\Resources\Contracts\Schemas;

use App\Enums\ContractStatus;
use App\Enums\PaymentStatus;
use App\Models\Contract;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ContractInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('contract_number')->label('Nomor Kontrak Turunan'),
                TextEntry::make('contractUmbrella.umbrella_number')->label('Kontrak Payung'),
                TextEntry::make('contract_date')->label('Tanggal Kontrak')->date(),
                TextEntry::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(static fn ($state): string => $state instanceof ContractStatus ? ucfirst($state->value) : ucfirst((string) $state)),
                TextEntry::make('check_ins_count')
                    ->label('Jumlah Check-In')
                    ->counts('checkIns'),
                TextEntry::make('harvests_count')
                    ->label('Jumlah Panen')
                    ->counts('harvests'),
                TextEntry::make('harvest_total_weight_kg')
                    ->label('Total Kg Panen')
                    ->state(static fn (Contract $record): float => (float) $record->harvests()->sum('total_weight_kg'))
                    ->numeric(decimalPlaces: 2),
                TextEntry::make('harvest_total_net_amount')
                    ->label('Total Net Panen')
                    ->state(static fn (Contract $record): float => (float) $record->harvests()->sum('net_amount'))
                    ->numeric(decimalPlaces: 2),
                TextEntry::make('settlement.payment_status')
                    ->label('Status Settlement')
                    ->badge()
                    ->formatStateUsing(static fn ($state): string => $state instanceof PaymentStatus
                        ? ucfirst($state->value)
                        : (filled($state) ? ucfirst((string) $state) : '-')),
                TextEntry::make('settlement.payable_to_plasma')
                    ->label('Payable Plasma')
                    ->numeric(decimalPlaces: 2),
                TextEntry::make('settlement.plasma_debt_amount')
                    ->label('Piutang ke Plasma')
                    ->numeric(decimalPlaces: 2),
                TextEntry::make('plasma_name_snapshot')->label('Snapshot Plasma'),
                TextEntry::make('farm_name_snapshot')->label('Snapshot Farm'),
                TextEntry::make('cage_name_snapshot')->label('Snapshot Kandang'),
                TextEntry::make('notes')->label('Catatan'),
                TextEntry::make('created_at')->label('Dibuat')->dateTime(),
                TextEntry::make('updated_at')->label('Diupdate')->dateTime(),
            ]);
    }
}
