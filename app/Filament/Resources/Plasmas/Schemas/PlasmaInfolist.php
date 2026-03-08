<?php

namespace App\Filament\Resources\Plasmas\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PlasmaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('code')->label('Kode'),
                TextEntry::make('name')->label('Nama Plasma'),
                TextEntry::make('phone')->label('Telepon'),
                TextEntry::make('region')->label('Wilayah'),
                TextEntry::make('address')->label('Alamat'),
                IconEntry::make('is_active')->label('Aktif')->boolean(),
                TextEntry::make('notes')->label('Catatan'),
                TextEntry::make('created_at')->label('Dibuat')->dateTime(),
                TextEntry::make('updated_at')->label('Diupdate')->dateTime(),
            ]);
    }
}
