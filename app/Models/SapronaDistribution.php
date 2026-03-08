<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SapronaDistribution extends Model
{
    /** @use HasFactory<\Database\Factories\SapronaDistributionFactory> */
    use HasFactory, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'distribution_date',
        'contract_id',
        'saprona_id',
        'quantity',
        'unit',
        'unit_price',
        'total_price',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'distribution_date' => 'date',
            'quantity' => 'decimal:4',
            'unit_price' => 'decimal:4',
            'total_price' => 'decimal:4',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $distribution): void {
            if (blank($distribution->unit) && $distribution->saprona_id) {
                $saprona = Saprona::query()->find($distribution->saprona_id);

                if ($saprona && filled($saprona->unit)) {
                    $distribution->unit = (string) $saprona->unit;
                }
            }

            $quantity = (float) $distribution->quantity;
            $unitPrice = (float) $distribution->unit_price;
            $distribution->total_price = $quantity * $unitPrice;
        });
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function saprona(): BelongsTo
    {
        return $this->belongsTo(Saprona::class);
    }
}
