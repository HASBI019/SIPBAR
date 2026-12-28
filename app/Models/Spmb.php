<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}
