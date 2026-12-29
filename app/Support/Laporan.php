<?php

namespace App\Support;

use App\Models\Permintaan;
use Illuminate\Http\Request;

class Laporan
{
    public static function filter(Request $r): array
    {
        $status = $r->query('status', 'disetujui');
        if (! in_array($status, ['disetujui', 'menunggu', 'ditolak', 'semua'], true)) $status = 'disetujui';

        return [
            'status' => $status,
            'dari' => $r->query('dari') ?: now()->startOfMonth()->toDateString(),
            'sampai' => $r->query('sampai') ?: now()->toDateString(),
            'bagian' => $r->query('bagian'),
        ];
    }

    public static function query(array $f)
    {
        $q = Permintaan::with(['bagian', 'user', 'items.barang', 'spmb'])
            ->whereRaw('COALESCE(tanggal_disetujui, DATE(created_at)) BETWEEN ? AND ?', [$f['dari'], $f['sampai']])
            ->orderByRaw('COALESCE(tanggal_disetujui, DATE(created_at)) DESC')
            ->orderByDesc('id');

        if ($f['status'] !== 'semua') $q->where('status', $f['status']);
        if ($f['bagian']) $q->where('bagian_id', $f['bagian']);

        return $q;
    }

    public static function tanggal($tgl): string
    {
        return \Carbon\Carbon::parse($tgl)->locale('id')->translatedFormat('d F Y');
    }
}