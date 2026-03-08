<?php

namespace App\Models;

use App\Enums\ContractStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Validation\ValidationException;

class CheckIn extends Model
{
    /** @use HasFactory<\Database\Factories\CheckInFactory> */
    use HasFactory, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'contract_id',
        'check_in_date',
        'plasma_id',
        'farm_id',
        'cage_id',
        'initial_population',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'check_in_date' => 'date',
            'initial_population' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $checkIn): void {
            $contract = Contract::query()
                ->with(['plasma', 'farm', 'cage', 'contractUmbrella'])
                ->find($checkIn->contract_id);

            if (! $contract) {
                throw ValidationException::withMessages([
                    'contract_id' => 'Kontrak tidak ditemukan.',
                ]);
            }

            if ((! $checkIn->exists || $checkIn->isDirty('contract_id')) && $contract->status !== ContractStatus::Active) {
                throw ValidationException::withMessages([
                    'contract_id' => 'Check-In hanya boleh menggunakan kontrak berstatus active.',
                ]);
            }

            if ((! $checkIn->exists || $checkIn->isDirty('contract_id'))
                && $contract->contractUmbrella
                && $contract->contractUmbrella->status !== ContractStatus::Active
            ) {
                throw ValidationException::withMessages([
                    'contract_id' => 'Check-In hanya boleh menggunakan kontrak turunan dengan payung berstatus active.',
                ]);
            }

            $checkIn->plasma_id = $contract->plasma_id;
            $checkIn->farm_id = $contract->farm_id;
            $checkIn->cage_id = $contract->cage_id;
        });
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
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
