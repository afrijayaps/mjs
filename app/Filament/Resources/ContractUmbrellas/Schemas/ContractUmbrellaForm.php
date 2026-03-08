<?php

namespace App\Filament\Resources\ContractUmbrellas\Schemas;

use App\Enums\ContractStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ContractUmbrellaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('umbrella_number')
                    ->label('Nomor Kontrak Payung')
                    ->required()
                    ->maxLength(100)
                    ->unique(ignoreRecord: true),
                TextInput::make('title')
                    ->label('Judul Kontrak Payung')
                    ->required()
                    ->maxLength(255),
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
