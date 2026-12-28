<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermintaanItem extends Model
{
    protected $fillable = [
        'permintaan_id',
        'barang_id',
        'nama_barang_baru',
        'satuan',
        'jumlah',
        'jumlah_disetujui',
    ];

    public function permintaan()
    {
        return $this->belongsTo(Permintaan::class, 'permintaan_id');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}