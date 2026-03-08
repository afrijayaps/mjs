<?php

namespace App\Filament\Resources\ContractUmbrellaCostParameters\Schemas;

use App\Enums\SideType;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContractUmbrellaCostParameterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('contract_umbrella_id')
                    ->label('Kontrak Payung')
                    ->relationship('contractUmbrella', 'umbrella_number')
                    ->required()
                    ->searchable()
                    ->preload(),
                Select::make('side_type')
                    ->label('Sisi')
                    ->required()
                    ->options(SideType::options()),
                TextInput::make('harga_doc_per_ekor')
                    ->label('Harga DOC / Ekor')
                    ->required()
                    ->numeric()
                    ->minValue(0),
                TextInput::make('harga_pakan_starter_per_kg')
                    ->label('Harga Starter / Kg')
                    ->required()
                    ->numeric()
                    ->minValue(0),
                TextInput::make('harga_pakan_finisher_per_kg')
                    ->label('Harga Finisher / Kg')
                    ->required()
                    ->numeric()
                    ->minValue(0),
                TextInput::make('fcr_estimasi')
                    ->label('FCR Estimasi')
                    ->required()
                    ->numeric()
                    ->minValue(0),
                TextInput::make('ovk_per_kg')
                    ->label('OVK / Kg')
                    ->required()
                    ->numeric()
                    ->minValue(0),
                TextInput::make('operasional_per_kg')
                    ->label('Operasional / Kg')
                    ->required()
                    ->numeric()
                    ->minValue(0),
                TextInput::make('faktor_doc_per_kg')
                    ->label('Faktor DOC / Kg')
                    ->required()
                    ->numeric()
                    ->default(0.9)
                    ->minValue(0),
                TextInput::make('rata_rata_harga_pakan')
                    ->label('Rata-rata Harga Pakan')
                    ->numeric()
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('hpp')
                    ->label('HPP')
                    ->numeric()
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('doc_per_kg')
                    ->label('DOC / Kg')
                    ->numeric()
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('bep_dasar_per_kg')
                    ->label('BEP Dasar / Kg')
                    ->numeric()
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('bep_total_per_kg')
                    ->label('BEP Total / Kg')
                    ->numeric()
                    ->disabled()
                    ->dehydrated(false),
            ]);
    }
}
