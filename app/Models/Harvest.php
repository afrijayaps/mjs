<?php

namespace App\Models;

use App\Enums\ContractStatus;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Validation\ValidationException;

class Harvest extends Model
{
    /** @use HasFactory<\Database\Factories\HarvestFactory> */
    use HasFactory, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'contract_id',
        'bakul_id',
        'harvest_date',
        'plasma_id',
        'farm_id',
        'cage_id',
        'quantity_ekor',
        'total_weight_kg',
        'avg_weight_kg',
        'price_per_kg',
        'gross_amount',
        'deduction_amount',
        'net_amount',
        'payment_status',
        'paid_at',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harvest_date' => 'date',
            'quantity_ekor' => 'integer',
            'total_weight_kg' => 'decimal:4',
            'avg_weight_kg' => 'decimal:4',
            'price_per_kg' => 'decimal:4',
            'gross_amount' => 'decimal:4',
            'deduction_amount' => 'decimal:4',
            'net_amount' => 'decimal:4',
            'payment_status' => PaymentStatus::class,
            'paid_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $harvest): void {
            $contract = Contract::query()->find($harvest->contract_id);

            if (! $contract) {
                throw ValidationException::withMessages([
                    'contract_id' => 'Kontrak turunan tidak ditemukan.',
                ]);
            }

            if ($contract->status !== ContractStatus::Active) {
                throw ValidationException::withMessages([
                    'contract_id' => 'Panen hanya boleh menggunakan kontrak turunan berstatus active.',
                ]);
            }

            $quantityEkor = (int) $harvest->quantity_ekor;
            $totalWeight = (float) $harvest->total_weight_kg;
            $pricePerKg = (float) $harvest->price_per_kg;
            $deductionAmount = (float) ($harvest->deduction_amount ?? 0);
            $paymentStatus = $harvest->payment_status instanceof PaymentStatus
                ? $harvest->payment_status->value
                : (string) $harvest->payment_status;

            if ($quantityEkor <= 0) {
                throw ValidationException::withMessages([
                    'quantity_ekor' => 'Jumlah ekor harus lebih dari 0.',
                ]);
            }

            if ($totalWeight <= 0) {
                throw ValidationException::withMessages([
                    'total_weight_kg' => 'Total berat (Kg) harus lebih dari 0.',
                ]);
            }

            if ($pricePerKg < 0) {
                throw ValidationException::withMessages([
                    'price_per_kg' => 'Harga per Kg tidak boleh kurang dari 0.',
                ]);
            }

            if ($deductionAmount < 0) {
                throw ValidationException::withMessages([
                    'deduction_amount' => 'Potongan tidak boleh kurang dari 0.',
                ]);
            }

            if ($paymentStatus === PaymentStatus::Paid->value && blank($harvest->paid_at)) {
                throw ValidationException::withMessages([
                    'paid_at' => 'Tanggal bayar wajib diisi saat status pembayaran paid.',
                ]);
            }

            if ($paymentStatus === PaymentStatus::Unpaid->value) {
                $harvest->paid_at = null;
            }

            $harvest->plasma_id = $contract->plasma_id;
            $harvest->farm_id = $contract->farm_id;
            $harvest->cage_id = $contract->cage_id;

            $harvest->avg_weight_kg = $totalWeight / $quantityEkor;
            $harvest->gross_amount = $totalWeight * $pricePerKg;
            $harvest->net_amount = $harvest->gross_amount - $deductionAmount;
            $harvest->deduction_amount = $deductionAmount;
            $harvest->payment_status = $paymentStatus !== ''
                ? $paymentStatus
                : PaymentStatus::Unpaid->value;
            $harvest->harvest_date = $harvest->harvest_date ?? now();
        });
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function bakul(): BelongsTo
    {
        return $this->belongsTo(Bakul::class);
    }

    public function plasma(): BelongsTo
    {
        return $this->belongsTo(Plasma::class);
    }

    public function farm(): BelongsTo
    {
        return $this->belongsTo(Farm::class);
    }

    public function cage(): BelongsTo
    {
        return $this->belongsTo(Cage::class);
    }
}
