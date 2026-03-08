<?php

namespace App\Models;

use App\Enums\ContractStatus;
use App\Enums\PaymentStatus;
use App\Enums\SideType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Validation\ValidationException;

class ContractSettlement extends Model
{
    /** @use HasFactory<\Database\Factories\ContractSettlementFactory> */
    use HasFactory, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'contract_id',
        'settlement_date',
        'total_harvest_kg',
        'total_net_revenue',
        'bep_plasma_per_kg',
        'estimated_cost_plasma',
        'payable_to_plasma',
        'plasma_debt_amount',
        'payment_status',
        'paid_amount',
        'paid_at',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'settlement_date' => 'date',
            'total_harvest_kg' => 'decimal:4',
            'total_net_revenue' => 'decimal:4',
            'bep_plasma_per_kg' => 'decimal:4',
            'estimated_cost_plasma' => 'decimal:4',
            'payable_to_plasma' => 'decimal:4',
            'plasma_debt_amount' => 'decimal:4',
            'payment_status' => PaymentStatus::class,
            'paid_amount' => 'decimal:4',
            'paid_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $settlement): void {
            $contract = Contract::query()->find($settlement->contract_id);

            if (! $contract) {
                throw ValidationException::withMessages([
                    'contract_id' => 'Kontrak turunan tidak ditemukan.',
                ]);
            }

            if (! in_array($contract->status->value, [ContractStatus::Active->value, ContractStatus::Closed->value], true)) {
                throw ValidationException::withMessages([
                    'contract_id' => 'Settlement hanya boleh untuk kontrak turunan status active atau closed.',
                ]);
            }

            $hasHarvest = $contract->harvests()->exists();

            if (! $hasHarvest) {
                throw ValidationException::withMessages([
                    'contract_id' => 'Settlement membutuhkan minimal 1 data panen.',
                ]);
            }

            $totalHarvestKg = (float) $contract->harvests()->sum('total_weight_kg');
            $totalNetRevenue = (float) $contract->harvests()->sum('net_amount');

            $plasmaCostParameter = $contract->costParameters()
                ->where('side_type', SideType::Plasma->value)
                ->first();

            $bepPlasmaPerKg = (float) ($plasmaCostParameter?->bep_total_per_kg ?? 0);
            $estimatedCostPlasma = $totalHarvestKg * $bepPlasmaPerKg;
            $difference = $totalNetRevenue - $estimatedCostPlasma;
            $payableToPlasma = max($difference, 0);
            $plasmaDebtAmount = max($difference * -1, 0);

            $paymentStatus = $settlement->payment_status instanceof PaymentStatus
                ? $settlement->payment_status->value
                : (string) $settlement->payment_status;
            $paidAmount = (float) ($settlement->paid_amount ?? 0);

            if ($paidAmount < 0) {
                throw ValidationException::withMessages([
                    'paid_amount' => 'Nominal pembayaran tidak boleh kurang dari 0.',
                ]);
            }

            if ($paymentStatus === PaymentStatus::Paid->value) {
                if (blank($settlement->paid_at)) {
                    throw ValidationException::withMessages([
                        'paid_at' => 'Tanggal pembayaran wajib diisi saat status paid.',
                    ]);
                }

                if ($payableToPlasma > 0 && $paidAmount < $payableToPlasma) {
                    throw ValidationException::withMessages([
                        'paid_amount' => 'Nominal pembayaran harus >= nilai payable ke plasma.',
                    ]);
                }
            }

            if ($paymentStatus === PaymentStatus::Unpaid->value) {
                $settlement->paid_at = null;
            }

            $settlement->settlement_date = $settlement->settlement_date ?? now();
            $settlement->payment_status = $paymentStatus !== ''
                ? $paymentStatus
                : PaymentStatus::Unpaid->value;
            $settlement->paid_amount = $paidAmount;

            $settlement->total_harvest_kg = $totalHarvestKg;
            $settlement->total_net_revenue = $totalNetRevenue;
            $settlement->bep_plasma_per_kg = $bepPlasmaPerKg;
            $settlement->estimated_cost_plasma = $estimatedCostPlasma;
            $settlement->payable_to_plasma = $payableToPlasma;
            $settlement->plasma_debt_amount = $plasmaDebtAmount;
        });
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }
}
