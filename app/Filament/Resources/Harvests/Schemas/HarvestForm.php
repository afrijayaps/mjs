<?php

namespace App\Filament\Resources\Harvests\Schemas;

use App\Enums\ContractStatus;
use App\Enums\PaymentStatus;
use App\Models\Contract;
use App\Models\Harvest;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class HarvestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('harvest_date')
                    ->label('Tanggal Panen')
                    ->required()
                    ->default(now()),
                Select::make('contract_id')
                    ->label('Kontrak Turunan')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->options(static function (?Harvest $record): array {
                        $query = Contract::query()
                            ->orderByDesc('contract_date')
                            ->where(function ($contractQuery) use ($record): void {
                                $contractQuery->where('status', ContractStatus::Active->value);

                                if ($record?->contract_id) {
                                    $contractQuery->orWhereKey($record->contract_id);
                                }
                            });

                        return $query
                            ->get()
                            ->mapWithKeys(static fn (Contract $contract): array => [
                                $contract->id => sprintf(
                                    '%s | %s / %s / %s',
                                    $contract->contract_number,
                                    $contract->plasma_name_snapshot,
                                    $contract->farm_name_snapshot,
                                    $contract->cage_name_snapshot
                                ),
                            ])
                            ->all();
                    }),
                Select::make('bakul_id')
                    ->label('Bakul')
                    ->relationship('bakul', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),
                TextInput::make('quantity_ekor')
                    ->label('Jumlah Ekor')
                    ->required()
                    ->numeric()
                    ->minValue(1),
                TextInput::make('total_weight_kg')
                    ->label('Total Berat (Kg)')
                    ->required()
                    ->numeric()
                    ->minValue(0.0001),
                TextInput::make('price_per_kg')
                    ->label('Harga Jual / Kg')
                    ->required()
                    ->numeric()
                    ->minValue(0),
                TextInput::make('deduction_amount')
                    ->label('Total Potongan')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->minValue(0),
                Select::make('payment_status')
                    ->label('Status Pembayaran')
                    ->required()
                    ->options(PaymentStatus::options())
                    ->default(PaymentStatus::Unpaid->value)
                    ->live(),
                DateTimePicker::make('paid_at')
                    ->label('Tanggal Bayar')
                    ->visible(static fn (Get $get): bool => $get('payment_status') === PaymentStatus::Paid->value)
                    ->required(static fn (Get $get): bool => $get('payment_status') === PaymentStatus::Paid->value),
                Placeholder::make('avg_weight_preview')
                    ->label('Rata-rata Bobot (Kg/Ekor)')
                    ->content(static fn (Get $get): string => static::formatDecimal(
                        static::calculateAvgWeight(
                            $get('quantity_ekor'),
                            $get('total_weight_kg')
                        )
                    )),
                Placeholder::make('gross_amount_preview')
                    ->label('Gross Penjualan')
                    ->content(static fn (Get $get): string => static::formatDecimal(
                        static::calculateGrossAmount(
                            $get('total_weight_kg'),
                            $get('price_per_kg')
                        )
                    )),
                Placeholder::make('net_amount_preview')
                    ->label('Net Penjualan')
                    ->content(static fn (Get $get): string => static::formatDecimal(
                        static::calculateNetAmount(
                            $get('total_weight_kg'),
                            $get('price_per_kg'),
                            $get('deduction_amount')
                        )
                    )),
                Textarea::make('notes')
                    ->label('Catatan')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }

    private static function calculateAvgWeight(mixed $quantityEkor, mixed $totalWeightKg): float
    {
        $quantity = (float) ($quantityEkor ?? 0);
        $totalWeight = (float) ($totalWeightKg ?? 0);

        if ($quantity <= 0) {
            return 0;
        }

        return $totalWeight / $quantity;
    }

    private static function calculateGrossAmount(mixed $totalWeightKg, mixed $pricePerKg): float
    {
        return (float) ($totalWeightKg ?? 0) * (float) ($pricePerKg ?? 0);
    }

    private static function calculateNetAmount(mixed $totalWeightKg, mixed $pricePerKg, mixed $deductionAmount): float
    {
        return static::calculateGrossAmount($totalWeightKg, $pricePerKg) - (float) ($deductionAmount ?? 0);
    }

    private static function formatDecimal(float $value): string
    {
        return number_format($value, 4, '.', ',');
    }
}
