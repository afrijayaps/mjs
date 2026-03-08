<?php

namespace App\Filament\Resources\Contracts\Schemas;

use App\Enums\ContractStatus;
use App\Models\Cage;
use App\Models\Farm;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class ContractForm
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
                Select::make('plasma_id')
                    ->label('Plasma')
                    ->relationship('plasma', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function (Set $set): void {
                        $set('farm_id', null);
                        $set('cage_id', null);
                    }),
                Select::make('farm_id')
                    ->label('Farm')
                    ->required()
                    ->options(static fn (Get $get): array => blank($get('plasma_id'))
                        ? []
                        : Farm::query()
                            ->where('plasma_id', $get('plasma_id'))
                            ->orderBy('name')
                            ->pluck('name', 'id')
                            ->all())
                    ->searchable()
                    ->preload()
                    ->live()
                    ->disabled(static fn (Get $get): bool => blank($get('plasma_id')))
                    ->afterStateUpdated(fn (Set $set) => $set('cage_id', null)),
                Select::make('cage_id')
                    ->label('Kandang')
                    ->required()
                    ->options(static fn (Get $get): array => blank($get('farm_id'))
                        ? []
                        : Cage::query()
                            ->where('farm_id', $get('farm_id'))
                            ->orderBy('name')
                            ->pluck('name', 'id')
                            ->all())
                    ->searchable()
                    ->preload()
                    ->disabled(static fn (Get $get): bool => blank($get('farm_id'))),
                TextInput::make('contract_number')
                    ->label('Nomor Kontrak Turunan')
                    ->required()
                    ->maxLength(100)
                    ->unique(ignoreRecord: true),
                DatePicker::make('contract_date')
                    ->label('Tanggal Kontrak')
                    ->required()
                    ->default(now()),
                Select::make('status')
                    ->label('Status')
                    ->required()
                    ->options(ContractStatus::options())
                    ->default(ContractStatus::Draft->value),
                Textarea::make('notes')
                    ->label('Catatan')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
