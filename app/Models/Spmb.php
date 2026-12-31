<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Spmb extends Model
{
    protected $fillable = [
        'permintaan_id',
        'bagian_id',
        'nomor_spmb',
        'nomor_urut',
        'tahun',
        'tanggal_diterima',
        'tanggal_dikeluarkan',
        'tanggal_surat',
        'kasie_nama',
        'kasie_jabatan',
        'kasie_nip',
        'pengelola_nama',
        'pengelola_jabatan',
        'pengelola_nip',
        'kpb_nama',
        'kpb_jabatan',
        'kpb_nip',
    ];

    protected $casts = [
        'tanggal_diterima' => 'date',
        'tanggal_dikeluarkan' => 'date',
        'tanggal_surat' => 'date',
    ];

    public function permintaan(): BelongsTo
    {
        return $this->belongsTo(Permintaan::class, 'permintaan_id');
    }

    public function bagian(): BelongsTo
    {
        return $this->belongsTo(Bagian::class, 'bagian_id');
    }

    public static function terbitkan(Permintaan $p, $pengelola, $tglKeluar = null, $tglSurat = null): self
    {
        $tanggal = $p->tanggal_disetujui ?? $p->created_at ?? now();
        $tahun = (int) $tanggal->format('Y');
        $bulan = (int) $tanggal->format('m');
        $tgl = (int) $tanggal->format('d');

        $bagian = $p->bagian ?? Bagian::find($p->bagian_id);
        $seksi = $bagian?->nama ?? '';

        $nomorUrut = (int) (DB::table('spmbs')->where('tahun', $tahun)->lockForUpdate()->max('nomor_urut') ?? 0) + 1;
        if ($bagian && $bagian->nomor_mulai_spmb && $bagian->nomor_mulai_spmb > $nomorUrut) {
            $nomorUrut = (int) $bagian->nomor_mulai_spmb;
        }

        $format = $bagian?->format_nomor_spmb_dok;
        $nomorSpmb = empty($format)
            ? sprintf('SPMB-%02d/%s', $nomorUrut, $tanggal->format('Ymd'))
            : str_replace(
                ['{urut}', '{tahun}', '{bulan}', '{tanggal}', '{seksi}'],
                [str_pad((string) $nomorUrut, 2, '0', STR_PAD_LEFT), (string) $tahun, str_pad((string) $bulan, 2, '0', STR_PAD_LEFT), str_pad((string) $tgl, 2, '0', STR_PAD_LEFT), $seksi],
                $format
            );

        $kasie = $p->user;
        $kasieNip = $kasie?->nip ?? null;
        $kasieJabatan = $kasie?->jabatan ?? null;

        $pengelolaNip = $pengelola?->nip ?? null;
        $pengelolaJabatan = $pengelola?->jabatan ?? null;

        $kpbNama = Setting::ambil('kpb_nama', 'Dani Ramdani');
        $kpbJabatan = Setting::ambil('kpb_jabatan', 'Kuasa Pengguna Barang');
        $kpbNip = Setting::ambil('kpb_nip', '197011271993011001');

        return self::create([
            'permintaan_id' => $p->id,
            'bagian_id' => $bagian?->id,
            'nomor_spmb' => $nomorSpmb,
            'nomor_urut' => $nomorUrut,
            'tahun' => $tahun,
            'tanggal_diterima' => $tanggal->toDateString(),
            'tanggal_dikeluarkan' => $tglKeluar ?: now()->toDateString(),
            'tanggal_surat' => $tglSurat ?: now()->toDateString(),
            'kasie_nama' => $kasie?->name ?? null,
            'kasie_jabatan' => $kasieJabatan,
            'kasie_nip' => $kasieNip,
            'pengelola_nama' => $pengelola?->name ?? null,
            'pengelola_jabatan' => $pengelolaJabatan,
            'pengelola_nip' => $pengelolaNip,
            'kpb_nama' => $kpbNama,
            'kpb_jabatan' => $kpbJabatan,
            'kpb_nip' => $kpbNip,
        ]);
    }
}
