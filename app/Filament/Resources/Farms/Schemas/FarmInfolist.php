<?php

namespace App\Filament\Resources\Farms\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class FarmInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('plasma.name')->label('Plasma'),
                TextEntry::make('name')->label('Nama Farm'),
                TextEntry::make('location')->label('Lokasi'),
                TextEntry::make('address')->label('Alamat'),
                IconEntry::make('is_active')->label('Aktif')->boolean(),
                TextEntry::make('notes')->label('Keterangan'),
                TextEntry::make('created_at')->label('Dibuat')->dateTime(),
                TextEntry::make('updated_at')->label('Diupdate')->dateTime(),
            ]);
    }
}
