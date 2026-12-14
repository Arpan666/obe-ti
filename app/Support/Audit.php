<?php

namespace App\Support;

use App\Models\RiwayatPerubahan;

class Audit
{
    /** Catat perubahan data penting ke riwayat_perubahan. */
    public static function catat(string $tabel, ?int $recordId, mixed $lama, mixed $baru): void
    {
        $enc = fn ($v) => $v === null ? null : json_encode($v, JSON_UNESCAPED_UNICODE);

        RiwayatPerubahan::create([
            'user_id' => auth()->id(),
            'tabel' => $tabel,
            'record_id' => $recordId,
            'nilai_lama' => $enc($lama),
            'nilai_baru' => $enc($baru),
            'waktu' => now(),
        ]);
    }
}
