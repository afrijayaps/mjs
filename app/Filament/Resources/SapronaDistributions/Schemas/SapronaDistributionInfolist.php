<?php

namespace App\Filament\Resources\SapronaDistributions\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class SapronaDistributionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('distribution_date')->label('Tanggal')->date(),
                TextEntry::make('contract.contract_number')->label('Kontrak Turunan'),
                TextEntry::make('saprona.name')->label('Item Saprona'),
                TextEntry::make('quantity')->label('Jumlah')->numeric(decimalPlaces: 4),
                TextEntry::make('unit')->label('Satuan'),
                TextEntry::make('unit_price')->label('Harga Satuan')->numeric(decimalPlaces: 2),
                TextEntry::make('total_price')->label('Total Harga')->numeric(decimalPlaces: 2),
                TextEntry::make('notes')->label('Keterangan'),
                TextEntry::make('created_at')->label('Dibuat')->dateTime(),
                TextEntry::make('updated_at')->label('Diupdate')->dateTime(),
            ]);
    }
}
