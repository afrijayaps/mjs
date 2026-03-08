<?php

namespace App\Filament\Resources\ContractUmbrellas\Schemas;

use App\Enums\ContractStatus;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ContractUmbrellaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('umbrella_number')->label('Nomor Kontrak Payung'),
                TextEntry::make('title')->label('Judul'),
                TextEntry::make('contract_date')->label('Tanggal Kontrak')->date(),
                TextEntry::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(static fn ($state): string => $state instanceof ContractStatus ? ucfirst($state->value) : ucfirst((string) $state)),
                TextEntry::make('contracts_count')
                    ->label('Jumlah Kontrak Turunan')
                    ->counts('contracts'),
                TextEntry::make('notes')->label('Catatan'),
                TextEntry::make('created_at')->label('Dibuat')->dateTime(),
                TextEntry::make('updated_at')->label('Diupdate')->dateTime(),
            ]);
    }
}
