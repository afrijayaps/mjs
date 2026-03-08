<?php

namespace App\Filament\Resources\Farms\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FarmForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('plasma_id')
                    ->label('Plasma')
                    ->relationship('plasma', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),
                TextInput::make('name')
                    ->label('Nama Farm')
                    ->required()
                    ->maxLength(255),
                Textarea::make('address')
                    ->label('Alamat Farm')
                    ->rows(2)
                    ->columnSpanFull(),
                TextInput::make('location')
                    ->label('Lokasi')
                    ->maxLength(255),
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true)
                    ->required(),
                Textarea::make('notes')
                    ->label('Keterangan')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
