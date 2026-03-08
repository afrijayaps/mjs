<?php

namespace App\Filament\Resources\ContractSettlements\Schemas;

use App\Enums\PaymentStatus;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ContractSettlementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('settlement_date')->label('Tanggal Settlement')->date(),
                TextEntry::make('contract.contract_number')->label('Kontrak Turunan'),
                TextEntry::make('contract.plasma_name_snapshot')->label('Plasma'),
                TextEntry::make('contract.farm_name_snapshot')->label('Farm'),
                TextEntry::make('total_harvest_kg')->label('Total Harvest (Kg)')->numeric(decimalPlaces: 4),
                TextEntry::make('total_net_revenue')->label('Total Net Penjualan')->numeric(decimalPlaces: 4),
                TextEntry::make('bep_plasma_per_kg')->label('BEP Plasma / Kg')->numeric(decimalPlaces: 4),
                TextEntry::make('estimated_cost_plasma')->label('Estimasi Biaya Plasma')->numeric(decimalPlaces: 4),
                TextEntry::make('payable_to_plasma')->label('Payable ke Plasma')->numeric(decimalPlaces: 4),
                TextEntry::make('plasma_debt_amount')->label('Piutang ke Plasma')->numeric(decimalPlaces: 4),
                TextEntry::make('payment_status')
                    ->label('Status Pembayaran')
                    ->badge()
                    ->formatStateUsing(static fn ($state): string => $state instanceof PaymentStatus ? ucfirst($state->value) : ucfirst((string) $state)),
                TextEntry::make('paid_amount')->label('Nominal Dibayar')->numeric(decimalPlaces: 4),
                TextEntry::make('paid_at')->label('Tanggal Pembayaran')->dateTime(),
                TextEntry::make('notes')->label('Catatan'),
            ]);
    }
}
