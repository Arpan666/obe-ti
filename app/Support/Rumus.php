<?php

namespace App\Support;

/**
 * Rumus murni (tanpa database) agar mudah diuji.
 * Skala huruf mengikuti Tabel Konversi & Bobot Nilai PNL.
 */
class Rumus
{
    /** N = Σ (nilai komponen × bobot). Bobot dalam persen, total 100. */
    public static function nilaiCpmk(array $pasangan): ?float
    {
        if (! $pasangan) {
            return null;
        }
        $n = 0.0;
        foreach ($pasangan as [$nilai, $bobot]) {
            $n += $nilai * $bobot / 100;
        }

        return $n;
    }

    /**
     * NCPL = Σ (N CPMK × bobot kontribusi). Bila baru sebagian CPMK punya nilai,
     * hasil dinormalisasi terhadap bobot yang sudah terisi.
     */
    public static function nilaiCpl(array $pasangan): ?float
    {
        $tb = 0.0;
        $n = 0.0;
        foreach ($pasangan as [$nilai, $bobot]) {
            $tb += $bobot;
            $n += $nilai * $bobot;
        }

        return $tb > 0 ? $n / $tb : null;
    }

    /** K = Jk ÷ Jv × 100% */
    public static function persen(int|float $jk, int|float $jv): ?float
    {
        return $jv > 0 ? $jk / $jv * 100 : null;
    }

    /** @return array{0:string,1:float,2:string} huruf, bobot mutu, sebutan */
    public static function huruf(?float $nilai, float $batasA = 80): array
    {
        if ($nilai === null) {
            return ['-', 0.0, '-'];
        }
        $skala = [
            [$batasA, 'A', 4.0, 'Istimewa / Sangat Baik'],
            [75, 'AB', 3.5, 'Baik Sekali'],
            [70, 'B', 3.0, 'Baik'],
            [66, 'BC', 2.5, 'Cukup Baik'],
            [60, 'C', 2.0, 'Cukup'],
            [40, 'D', 1.0, 'Kurang'],
        ];
        foreach ($skala as [$min, $h, $mutu, $sebutan]) {
            if ($nilai >= $min) {
                return [$h, $mutu, $sebutan];
            }
        }

        return ['E', 0.0, 'Gagal (Wajib Mengulang)'];
    }
}
