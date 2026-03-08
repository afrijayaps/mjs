<?php

namespace App\Filament\Resources\ContractSettlements\Schemas;

use App\Enums\ContractStatus;
use App\Enums\PaymentStatus;
use App\Enums\SideType;
use App\Models\Contract;
use App\Models\ContractSettlement;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class ContractSettlementForm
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
                    ->options(static function (?ContractSettlement $record): array {
                        $query = Contract::query()
                            ->orderByDesc('contract_date')
                            ->where(function ($contractQuery) use ($record): void {
                                $contractQuery
                                    ->whereIn('status', [ContractStatus::Active->value, ContractStatus::Closed->value]);

                                if ($record?->contract_id) {
                                    $contractQuery->orWhereKey($record->contract_id);
                                }
                            })
                            ->where(function ($contractQuery) use ($record): void {
                                $contractQuery->whereDoesntHave('settlement');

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
                DatePicker::make('settlement_date')
                    ->label('Tanggal Settlement')
                    ->required()
                    ->default(now()),
                Select::make('payment_status')
                    ->label('Status Pembayaran')
                    ->required()
                    ->options(PaymentStatus::options())
                    ->default(PaymentStatus::Unpaid->value)
                    ->live(),
                TextInput::make('paid_amount')
                    ->label('Nominal Dibayar')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->minValue(0),
                DateTimePicker::make('paid_at')
                    ->label('Tanggal Pembayaran')
                    ->visible(static fn (Get $get): bool => $get('payment_status') === PaymentStatus::Paid->value)
                    ->required(static fn (Get $get): bool => $get('payment_status') === PaymentStatus::Paid->value),
                Placeholder::make('total_harvest_kg_preview')
                    ->label('Total Harvest (Kg)')
                    ->content(static fn (Get $get): string => static::formatDecimal(static::resolveMetric($get('contract_id'))['total_harvest_kg'])),
                Placeholder::make('total_net_revenue_preview')
                    ->label('Total Net Penjualan')
                    ->content(static fn (Get $get): string => static::formatDecimal(static::resolveMetric($get('contract_id'))['total_net_revenue'])),
                Placeholder::make('bep_plasma_per_kg_preview')
                    ->label('BEP Plasma / Kg')
                    ->content(static fn (Get $get): string => static::formatDecimal(static::resolveMetric($get('contract_id'))['bep_plasma_per_kg'])),
                Placeholder::make('estimated_cost_plasma_preview')
                    ->label('Estimasi Biaya Plasma')
                    ->content(static fn (Get $get): string => static::formatDecimal(static::resolveMetric($get('contract_id'))['estimated_cost_plasma'])),
                Placeholder::make('payable_to_plasma_preview')
                    ->label('Payable ke Plasma')
                    ->content(static fn (Get $get): string => static::formatDecimal(static::resolveMetric($get('contract_id'))['payable_to_plasma'])),
                Placeholder::make('plasma_debt_amount_preview')
                    ->label('Piutang ke Plasma')
                    ->content(static fn (Get $get): string => static::formatDecimal(static::resolveMetric($get('contract_id'))['plasma_debt_amount'])),
                Textarea::make('notes')
                    ->label('Catatan')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }

    /**
     * @return array{total_harvest_kg: float, total_net_revenue: float, bep_plasma_per_kg: float, estimated_cost_plasma: float, payable_to_plasma: float, plasma_debt_amount: float}
     */
    private static function resolveMetric(mixed $contractId): array
    {
        if (blank($contractId)) {
            return [
                'total_harvest_kg' => 0,
                'total_net_revenue' => 0,
                'bep_plasma_per_kg' => 0,
                'estimated_cost_plasma' => 0,
                'payable_to_plasma' => 0,
                'plasma_debt_amount' => 0,
            ];
        }

        $contract = Contract::query()->find($contractId);

        if (! $contract) {
            return [
                'total_harvest_kg' => 0,
                'total_net_revenue' => 0,
                'bep_plasma_per_kg' => 0,
                'estimated_cost_plasma' => 0,
                'payable_to_plasma' => 0,
                'plasma_debt_amount' => 0,
            ];
        }

        $totalHarvestKg = (float) $contract->harvests()->sum('total_weight_kg');
        $totalNetRevenue = (float) $contract->harvests()->sum('net_amount');
        $bepPlasmaPerKg = (float) ($contract->costParameters()
            ->where('side_type', SideType::Plasma->value)
            ->value('bep_total_per_kg') ?? 0);
        $estimatedCostPlasma = $totalHarvestKg * $bepPlasmaPerKg;
        $difference = $totalNetRevenue - $estimatedCostPlasma;

        return [
            'total_harvest_kg' => $totalHarvestKg,
            'total_net_revenue' => $totalNetRevenue,
            'bep_plasma_per_kg' => $bepPlasmaPerKg,
            'estimated_cost_plasma' => $estimatedCostPlasma,
            'payable_to_plasma' => max($difference, 0),
            'plasma_debt_amount' => max($difference * -1, 0),
        ];
    }

    private static function formatDecimal(float $value): string
    {
        return number_format($value, 4, '.', ',');
    }
}
