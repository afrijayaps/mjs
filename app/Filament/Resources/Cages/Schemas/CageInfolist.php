<?php

namespace App\Filament\Resources\Cages\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('farm.plasma.name')->label('Plasma'),
                TextEntry::make('farm.name')->label('Farm'),
                TextEntry::make('code')->label('Kode'),
                TextEntry::make('name')->label('Nama Kandang'),
                TextEntry::make('capacity')->label('Kapasitas'),
                IconEntry::make('is_active')->label('Aktif')->boolean(),
                TextEntry::make('notes')->label('Keterangan'),
                TextEntry::make('created_at')->label('Dibuat')->dateTime(),
                TextEntry::make('updated_at')->label('Diupdate')->dateTime(),
            ]);
    }
}
