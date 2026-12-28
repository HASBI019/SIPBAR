<?php

namespace App\Support;

class BacaBahanOpname
{
    public static function baca(string $teks): array
    {
        $s = trim(preg_replace('/\s+/u', ' ', $teks));
        $bagian = preg_split('/(?<!\d)(?=\d{1,4} \d{16} )/', $s, -1, PREG_SPLIT_NO_EMPTY);
        $hasil = [];

        foreach ($bagian as $p) {
            if (! preg_match('/^(\d{1,4}) (\d{16}) (.*)$/s', $p, $m)) continue;

            $sisa = preg_split(
                '~ (?:\d{2}/\d{2}/\d{4}|Tanggal Cetak|Tanggal Opnam|KODE UAKPB|UAKPB :|Halaman|BAHAN OPNAME|No\. Kode Barang|\d+ dari \d+)~',
                $m[3]
            )[0];

            if (! preg_match('/^(.+) (\S+) (\d+)$/', trim($sisa), $mm)) continue;

            $hasil[$m[2]] = [
                'kode' => $m[2],
                'nama' => trim($mm[1]),
                'satuan' => mb_strtoupper($mm[2]),
                'saldo' => (int) $mm[3],
            ];
        }

        return array_values($hasil);
    }
}