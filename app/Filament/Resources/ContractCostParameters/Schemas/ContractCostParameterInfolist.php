<?php

namespace App\Filament\Resources\ContractCostParameters\Schemas;

use App\Enums\SideType;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ContractCostParameterInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('contract.contract_number')->label('Kontrak Turunan'),
                TextEntry::make('contract.contractUmbrella.umbrella_number')->label('Kontrak Payung'),
                TextEntry::make('side_type')
                    ->label('Sisi')
                    ->badge()
                    ->formatStateUsing(static fn ($state): string => $state instanceof SideType ? ucfirst($state->value) : ucfirst((string) $state)),
                TextEntry::make('harga_doc_per_ekor')->label('Harga DOC / Ekor')->numeric(decimalPlaces: 4),
                TextEntry::make('harga_pakan_starter_per_kg')->label('Harga Starter / Kg')->numeric(decimalPlaces: 4),
                TextEntry::make('harga_pakan_finisher_per_kg')->label('Harga Finisher / Kg')->numeric(decimalPlaces: 4),
                TextEntry::make('fcr_estimasi')->label('FCR')->numeric(decimalPlaces: 4),
                TextEntry::make('ovk_per_kg')->label('OVK / Kg')->numeric(decimalPlaces: 4),
                TextEntry::make('operasional_per_kg')->label('Operasional / Kg')->numeric(decimalPlaces: 4),
                TextEntry::make('faktor_doc_per_kg')->label('Faktor DOC')->numeric(decimalPlaces: 4),
                TextEntry::make('rata_rata_harga_pakan')->label('Rata-rata Pakan')->numeric(decimalPlaces: 4),
                TextEntry::make('hpp')->label('HPP')->numeric(decimalPlaces: 4),
                TextEntry::make('doc_per_kg')->label('DOC / Kg')->numeric(decimalPlaces: 4),
                TextEntry::make('bep_dasar_per_kg')->label('BEP Dasar / Kg')->numeric(decimalPlaces: 4),
                TextEntry::make('bep_total_per_kg')->label('BEP Total / Kg')->numeric(decimalPlaces: 4),
            ]);
    }
}
