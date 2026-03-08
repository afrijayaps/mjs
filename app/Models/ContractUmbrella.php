<?php

namespace App\Models;

use App\Enums\ContractStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContractUmbrella extends Model
{
    /** @use HasFactory<\Database\Factories\ContractUmbrellaFactory> */
    use HasFactory, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'umbrella_number',
        'title',
        'contract_date',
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
        static::saving(function (self $umbrella): void {
            $umbrella->contract_date = $umbrella->contract_date ?? now();
            $umbrella->status = $umbrella->status ?? ContractStatus::Draft;
        });
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }

    public function costParameters(): HasMany
    {
        return $this->hasMany(ContractUmbrellaCostParameter::class);
    }
}
