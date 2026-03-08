<?php

namespace App\Filament\Resources\Sapronas\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class SapronaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')->label('Item'),
                TextEntry::make('category')->label('Kategori'),
                TextEntry::make('unit')->label('Satuan'),
                IconEntry::make('is_active')->label('Aktif')->boolean(),
                TextEntry::make('notes')->label('Keterangan'),
                TextEntry::make('created_at')->label('Dibuat')->dateTime(),
                TextEntry::make('updated_at')->label('Diupdate')->dateTime(),
            ]);
    }
}
