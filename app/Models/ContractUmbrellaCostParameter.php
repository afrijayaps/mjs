<?php

namespace App\Models;

use App\Enums\SideType;
use App\Services\MjsCostCalculator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContractUmbrellaCostParameter extends Model
{
    /** @use HasFactory<\Database\Factories\ContractUmbrellaCostParameterFactory> */
    use HasFactory, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'contract_umbrella_id',
        'side_type',
        'harga_doc_per_ekor',
        'harga_pakan_starter_per_kg',
        'harga_pakan_finisher_per_kg',
        'fcr_estimasi',
        'ovk_per_kg',
        'operasional_per_kg',
        'faktor_doc_per_kg',
        'rata_rata_harga_pakan',
        'hpp',
        'doc_per_kg',
        'bep_dasar_per_kg',
        'bep_total_per_kg',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'side_type' => SideType::class,
            'harga_doc_per_ekor' => 'decimal:4',
            'harga_pakan_starter_per_kg' => 'decimal:4',
            'harga_pakan_finisher_per_kg' => 'decimal:4',
            'fcr_estimasi' => 'decimal:4',
            'ovk_per_kg' => 'decimal:4',
            'operasional_per_kg' => 'decimal:4',
            'faktor_doc_per_kg' => 'decimal:4',
            'rata_rata_harga_pakan' => 'decimal:4',
            'hpp' => 'decimal:4',
            'doc_per_kg' => 'decimal:4',
            'bep_dasar_per_kg' => 'decimal:4',
            'bep_total_per_kg' => 'decimal:4',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $parameter): void {
            /** @var MjsCostCalculator $calculator */
            $calculator = app(MjsCostCalculator::class);

            $result = $calculator->calculate($parameter->attributesToArray());

            $parameter->rata_rata_harga_pakan = $result['rata_rata_harga_pakan'];
            $parameter->hpp = $result['hpp'];
            $parameter->doc_per_kg = $result['doc_per_kg'];
            $parameter->bep_dasar_per_kg = $result['bep_dasar_per_kg'];
            $parameter->bep_total_per_kg = $result['bep_total_per_kg'];
        });
    }

    public function contractUmbrella(): BelongsTo
    {
        return $this->belongsTo(ContractUmbrella::class);
    }
}
