<?php

namespace App\Filament\Resources\FieldOfficers\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class FieldOfficerInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')->label('Nama'),
                TextEntry::make('phone')->label('Telepon'),
                TextEntry::make('region')->label('Wilayah'),
                TextEntry::make('position')->label('Jabatan'),
                IconEntry::make('is_active')->label('Aktif')->boolean(),
                TextEntry::make('notes')->label('Keterangan'),
                TextEntry::make('created_at')->label('Dibuat')->dateTime(),
                TextEntry::make('updated_at')->label('Diupdate')->dateTime(),
            ]);
    }
}
