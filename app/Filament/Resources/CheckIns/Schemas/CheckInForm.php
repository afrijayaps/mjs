<?php

namespace App\Filament\Resources\CheckIns\Schemas;

use App\Enums\ContractStatus;
use App\Models\CheckIn;
use App\Models\Contract;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;

class CheckInForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('contract_id')
                    ->label('Kontrak Turunan')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->live()
                    ->disabledOn('edit')
                    ->options(static function (?CheckIn $record): array {
                        $query = Contract::query()
                            ->with('contractUmbrella')
                            ->orderByDesc('contract_date')
                            ->where(function ($contractQuery) use ($record): void {
                                $contractQuery->where(function ($activeContractQuery): void {
                                    $activeContractQuery
                                        ->where('status', ContractStatus::Active->value)
                                        ->whereHas('contractUmbrella', static function ($umbrellaQuery): void {
                                            $umbrellaQuery->where('status', ContractStatus::Active->value);
                                        });
                                });

                                if ($record?->contract_id) {
                                    $contractQuery->orWhereKey($record->contract_id);
                                }
                            });

                        return $query
                            ->get()
                            ->mapWithKeys(static fn (Contract $contract): array => [
                                $contract->id => sprintf(
                                    '%s (%s) | %s / %s / %s',
                                    $contract->contract_number,
                                    $contract->contractUmbrella?->umbrella_number ?? '-',
                                    $contract->plasma_name_snapshot,
                                    $contract->farm_name_snapshot,
                                    $contract->cage_name_snapshot
                                ),
                            ])
                            ->all();
                    }),
                Placeholder::make('plasma_preview')
                    ->label('Plasma')
                    ->content(static fn (Get $get): string => static::resolveContractLabel($get, 'plasma_name_snapshot')),
                Placeholder::make('farm_preview')
                    ->label('Farm')
                    ->content(static fn (Get $get): string => static::resolveContractLabel($get, 'farm_name_snapshot')),
                Placeholder::make('cage_preview')
                    ->label('Kandang')
                    ->content(static fn (Get $get): string => static::resolveContractLabel($get, 'cage_name_snapshot')),
                DatePicker::make('check_in_date')
                    ->label('Tanggal Check-In')
                    ->required(),
                TextInput::make('initial_population')
                    ->label('Populasi Awal')
                    ->required()
                    ->numeric()
                    ->minValue(1),
                Textarea::make('notes')
                    ->label('Keterangan')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }

    private static function resolveContractLabel(Get $get, string $field): string
    {
        $contractId = $get('contract_id');

        if (! $contractId) {
            return '-';
        }

        $contract = Contract::query()->find($contractId);

        if (! $contract) {
            return '-';
        }

        return (string) ($contract->{$field} ?? '-');
    }
}
