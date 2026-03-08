<?php

namespace App\Filament\Resources\Harvests\Schemas;

use App\Enums\PaymentStatus;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class HarvestInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('harvest_date')->label('Tanggal Panen')->date(),
                TextEntry::make('contract.contract_number')->label('Kontrak Turunan'),
                TextEntry::make('bakul.name')->label('Bakul'),
                TextEntry::make('plasma.name')->label('Plasma'),
                TextEntry::make('farm.name')->label('Farm'),
                TextEntry::make('cage.name')->label('Kandang'),
                TextEntry::make('quantity_ekor')->label('Jumlah Ekor')->numeric(),
                TextEntry::make('total_weight_kg')->label('Total Berat (Kg)')->numeric(decimalPlaces: 4),
                TextEntry::make('avg_weight_kg')->label('Rata-rata Bobot (Kg/Ekor)')->numeric(decimalPlaces: 4),
                TextEntry::make('price_per_kg')->label('Harga Jual / Kg')->numeric(decimalPlaces: 4),
                TextEntry::make('gross_amount')->label('Gross Penjualan')->numeric(decimalPlaces: 4),
                TextEntry::make('deduction_amount')->label('Total Potongan')->numeric(decimalPlaces: 4),
                TextEntry::make('net_amount')->label('Net Penjualan')->numeric(decimalPlaces: 4),
                TextEntry::make('payment_status')
                    ->label('Status Pembayaran')
                    ->badge()
                    ->formatStateUsing(static fn ($state): string => $state instanceof PaymentStatus ? ucfirst($state->value) : ucfirst((string) $state)),
                TextEntry::make('paid_at')->label('Tanggal Bayar')->dateTime(),
                TextEntry::make('notes')->label('Catatan'),
                TextEntry::make('created_at')->label('Dibuat')->dateTime(),
                TextEntry::make('updated_at')->label('Diupdate')->dateTime(),
            ]);
    }
}
