<?php

if (! function_exists('fmt')) {
    /** Format angka gaya Indonesia: 84,70 */
    function fmt($n, int $d = 2): string
    {
        return $n === null || $n === '' ? '-' : number_format((float) $n, $d, ',', '.');
    }
}

if (! function_exists('huruf')) {
    /** Nilai huruf sesuai Tabel Konversi PNL (batas A dari pengaturan). */
    function huruf($nilai): string
    {
        return $nilai === null ? '-' : \App\Services\Penilaian::huruf((float) $nilai)[0];
    }
}
