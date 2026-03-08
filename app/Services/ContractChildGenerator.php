<?php

namespace App\Services;

use App\Enums\ContractStatus;
use App\Enums\SideType;
use App\Models\Contract;
use App\Models\ContractCostParameter;
use App\Models\ContractUmbrella;
use Illuminate\Support\Facades\DB;

class ContractChildGenerator
{
    /**
     * @param  array<int, array<string, mixed>>  $targets
     * @return array<int, Contract>
     */
    public function generate(ContractUmbrella $umbrella, array $targets): array
    {
        $umbrellaStatus = $umbrella->status instanceof ContractStatus
            ? $umbrella->status->value
            : (string) $umbrella->status;

        $nextCounter = Contract::query()
            ->withTrashed()
            ->where('contract_umbrella_id', $umbrella->id)
            ->count() + 1;

        $umbrellaCostParameters = $umbrella->costParameters()->get();
        $createdContracts = [];

        DB::transaction(function () use (
            $targets,
            $umbrella,
            $umbrellaStatus,
            $umbrellaCostParameters,
            &$createdContracts,
            &$nextCounter
        ): void {
            foreach ($targets as $target) {
                $contractNumber = trim((string) ($target['contract_number'] ?? ''));

                if ($contractNumber === '') {
                    $contractNumber = $this->generateContractNumber($umbrella->umbrella_number, $nextCounter);
                    $nextCounter++;
                }

                $contractDate = $target['contract_date'] ?? $umbrella->contract_date?->format('Y-m-d') ?? now()->toDateString();
                $status = $target['status'] ?? $umbrellaStatus;

                $contract = Contract::query()->create([
                    'contract_umbrella_id' => $umbrella->id,
                    'contract_number' => $contractNumber,
                    'contract_date' => $contractDate,
                    'plasma_id' => $target['plasma_id'],
                    'farm_id' => $target['farm_id'],
                    'cage_id' => $target['cage_id'],
                    'status' => $status,
                    'notes' => $target['notes'] ?? null,
                ]);

                foreach ($umbrellaCostParameters as $parameter) {
                    $sideType = $parameter->side_type instanceof SideType
                        ? $parameter->side_type->value
                        : (string) $parameter->side_type;

                    ContractCostParameter::query()->create([
                        'contract_id' => $contract->id,
                        'side_type' => $sideType,
                        'harga_doc_per_ekor' => $parameter->harga_doc_per_ekor,
                        'harga_pakan_starter_per_kg' => $parameter->harga_pakan_starter_per_kg,
                        'harga_pakan_finisher_per_kg' => $parameter->harga_pakan_finisher_per_kg,
                        'fcr_estimasi' => $parameter->fcr_estimasi,
                        'ovk_per_kg' => $parameter->ovk_per_kg,
                        'operasional_per_kg' => $parameter->operasional_per_kg,
                        'faktor_doc_per_kg' => $parameter->faktor_doc_per_kg,
                    ]);
                }

                $createdContracts[] = $contract;
            }
        });

        return $createdContracts;
    }

    private function generateContractNumber(string $umbrellaNumber, int $counter): string
    {
        $number = sprintf('%s-%03d', $umbrellaNumber, $counter);

        while (Contract::query()->withTrashed()->where('contract_number', $number)->exists()) {
            $counter++;
            $number = sprintf('%s-%03d', $umbrellaNumber, $counter);
        }

        return $number;
    }
}
