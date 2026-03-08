<?php

namespace App\Filament\Resources\SapronaDistributions\Schemas;

use App\Models\Saprona;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class SapronaDistributionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('distribution_date')
                    ->label('Tanggal Distribusi')
                    ->required()
                    ->default(now()),
                Select::make('contract_id')
                    ->label('Kontrak Turunan')
                    ->relationship('contract', 'contract_number')
                    ->required()
                    ->searchable()
                    ->preload(),
                Select::make('saprona_id')
                    ->label('Item Saprona')
                    ->relationship('saprona', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function (?string $state, Set $set): void {
                        if (blank($state)) {
                            return;
                        }

                        $saprona = Saprona::query()->find($state);

                        if ($saprona && filled($saprona->unit)) {
                            $set('unit', $saprona->unit);
                        }
                    }),
                TextInput::make('quantity')
                    ->label('Jumlah')
                    ->required()
                    ->numeric()
                    ->minValue(0.0001),
                TextInput::make('unit')
                    ->label('Satuan')
                    ->required()
                    ->maxLength(50),
                TextInput::make('unit_price')
                    ->label('Harga Satuan')
                    ->required()
                    ->numeric()
                    ->minValue(0),
                Textarea::make('notes')
                    ->label('Keterangan')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
