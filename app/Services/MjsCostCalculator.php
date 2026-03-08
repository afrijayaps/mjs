<?php

namespace App\Services;

class MjsCostCalculator
{
    /**
     * @param array<string, float|int|string|null> $input
     * @return array<string, float>
     */
    public function calculate(array $input): array
    {
        $hargaDoc = (float) ($input['harga_doc_per_ekor'] ?? 0);
        $hargaStarter = (float) ($input['harga_pakan_starter_per_kg'] ?? 0);
        $hargaFinisher = (float) ($input['harga_pakan_finisher_per_kg'] ?? 0);
        $fcr = (float) ($input['fcr_estimasi'] ?? 0);
        $ovk = (float) ($input['ovk_per_kg'] ?? 0);
        $operasional = (float) ($input['operasional_per_kg'] ?? 0);
        $faktorDoc = (float) ($input['faktor_doc_per_kg'] ?? 0.9);

        $rataRataHargaPakan = ($hargaStarter + $hargaFinisher) / 2;
        $hpp = $rataRataHargaPakan * $fcr;
        $docPerKg = $hargaDoc * $faktorDoc;
        $bepDasarPerKg = $hpp + $docPerKg;
        $bepTotalPerKg = $bepDasarPerKg + $ovk + $operasional;

        return [
            'rata_rata_harga_pakan' => $rataRataHargaPakan,
            'hpp' => $hpp,
            'doc_per_kg' => $docPerKg,
            'bep_dasar_per_kg' => $bepDasarPerKg,
            'bep_total_per_kg' => $bepTotalPerKg,
        ];
    }

    /**
     * @param array<string, float|int|string|null> $inti
     * @param array<string, float|int|string|null> $plasma
     * @return array<string, float>
     */
    public function compare(array $inti, array $plasma): array
    {
        $intiResult = $this->calculate($inti);
        $plasmaResult = $this->calculate($plasma);

        return [
            'selisih_hpp' => $plasmaResult['hpp'] - $intiResult['hpp'],
            'selisih_bep_dasar' => $plasmaResult['bep_dasar_per_kg'] - $intiResult['bep_dasar_per_kg'],
            'selisih_bep_total' => $plasmaResult['bep_total_per_kg'] - $intiResult['bep_total_per_kg'],
        ];
    }
}
