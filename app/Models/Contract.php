<?php

namespace App\Models;

use App\Enums\ContractStatus;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Validation\ValidationException;

class Contract extends Model
{
    /** @use HasFactory<\Database\Factories\ContractFactory> */
    use HasFactory, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'contract_umbrella_id',
        'contract_number',
        'contract_date',
        'plasma_id',
        'farm_id',
        'cage_id',
        'plasma_name_snapshot',
        'farm_name_snapshot',
        'cage_name_snapshot',
        'status',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'contract_date' => 'date',
            'status' => ContractStatus::class,
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $contract): void {
            $hasCheckIns = $contract->exists && $contract->checkIns()->exists();
            $isIdentityChanged = $contract->isDirty([
                'contract_umbrella_id',
                'contract_number',
                'plasma_id',
                'farm_id',
                'cage_id',
            ]);

            if ($hasCheckIns && $isIdentityChanged) {
                throw ValidationException::withMessages([
                    'contract_number' => 'Kontrak yang sudah dipakai check-in tidak boleh mengubah nomor/plasma/farm/kandang. Buat kontrak baru.',
                ]);
            }

            $umbrella = ContractUmbrella::query()->find($contract->contract_umbrella_id);

            if (! $umbrella) {
                throw ValidationException::withMessages([
                    'contract_umbrella_id' => 'Kontrak payung tidak ditemukan.',
                ]);
            }

            $contractStatus = $contract->status instanceof ContractStatus ? $contract->status->value : (string) $contract->status;
            $umbrellaStatus = $umbrella->status instanceof ContractStatus ? $umbrella->status->value : (string) $umbrella->status;

            if ($contractStatus === ContractStatus::Active->value && $umbrellaStatus !== ContractStatus::Active->value) {
                throw ValidationException::withMessages([
                    'status' => 'Kontrak turunan tidak boleh active jika kontrak payung bukan active.',
                ]);
            }

            if ($contractStatus === ContractStatus::Active->value) {
                $hasActiveSibling = self::query()
                    ->where('contract_umbrella_id', $contract->contract_umbrella_id)
                    ->where('plasma_id', $contract->plasma_id)
                    ->where('farm_id', $contract->farm_id)
                    ->where('cage_id', $contract->cage_id)
                    ->where('status', ContractStatus::Active->value)
                    ->when($contract->exists, static fn ($query) => $query->whereKeyNot($contract->id))
                    ->exists();

                if ($hasActiveSibling) {
                    throw ValidationException::withMessages([
                        'status' => 'Sudah ada kontrak turunan active untuk kombinasi payung/plasma/farm/kandang ini.',
                    ]);
                }
            }

            if ($contract->exists && $contract->isDirty('status') && $contractStatus === ContractStatus::Closed->value) {
                if (! $contract->harvests()->exists()) {
                    throw ValidationException::withMessages([
                        'status' => 'Kontrak hanya bisa ditutup jika sudah memiliki data panen.',
                    ]);
                }

                $settlement = $contract->settlement()->first();

                if (! $settlement) {
                    throw ValidationException::withMessages([
                        'status' => 'Kontrak hanya bisa ditutup jika settlement plasma sudah dibuat.',
                    ]);
                }

                if ((float) $settlement->payable_to_plasma > 0
                    && $settlement->payment_status !== PaymentStatus::Paid
                ) {
                    throw ValidationException::withMessages([
                        'status' => 'Kontrak hanya bisa ditutup jika settlement payable sudah dibayar.',
                    ]);
                }
            }

            $plasma = Plasma::query()->find($contract->plasma_id);
            $farm = Farm::query()->find($contract->farm_id);
            $cage = Cage::query()->find($contract->cage_id);

            if (! $plasma || ! $farm || ! $cage) {
                throw ValidationException::withMessages([
                    'plasma_id' => 'Data plasma/farm/kandang tidak valid.',
                ]);
            }

            if ((int) $farm->plasma_id !== (int) $plasma->id) {
                throw ValidationException::withMessages([
                    'farm_id' => 'Farm tidak terhubung dengan plasma yang dipilih.',
                ]);
            }

            if ((int) $cage->farm_id !== (int) $farm->id) {
                throw ValidationException::withMessages([
                    'cage_id' => 'Kandang tidak terhubung dengan farm yang dipilih.',
                ]);
            }

            if ($contract->exists && $hasCheckIns) {
                return;
            }

            $contract->plasma_name_snapshot = $plasma->name;
            $contract->farm_name_snapshot = $farm->name;
            $contract->cage_name_snapshot = $cage->name;
            $contract->contract_date = $contract->contract_date ?? now();
            $contract->status = $contract->status ?? ContractStatus::Draft;
        });
    }

    public function checkIns(): HasMany
    {
        return $this->hasMany(CheckIn::class);
    }

    public function contractUmbrella(): BelongsTo
    {
        return $this->belongsTo(ContractUmbrella::class);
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

    public function costParameters(): HasMany
    {
        return $this->hasMany(ContractCostParameter::class);
    }

    public function sapronaDistributions(): HasMany
    {
        return $this->hasMany(SapronaDistribution::class);
    }

    public function harvests(): HasMany
    {
        return $this->hasMany(Harvest::class);
    }

    public function settlement(): HasOne
    {
        return $this->hasOne(ContractSettlement::class);
    }
}
