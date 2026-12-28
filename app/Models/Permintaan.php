<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permintaan extends Model
{
    protected $fillable = [
        'bagian_id',
        'user_id',
        'keperluan',
        'status',
        'alasan_tolak',
        'nomor_urut',
        'tahun',
        'tanggal_disetujui',
        'nomor_spb',
        'diproses_oleh',
        'ttd_path',
    ];

    protected $casts = [
        'tanggal_disetujui' => 'date',
    ];

    public function bagian()
    {
        return $this->belongsTo(Bagian::class, 'bagian_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function diprosesOleh()
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    public function items()
    {
        return $this->hasMany(PermintaanItem::class, 'permintaan_id');
    }

    public function spmb()
    {
        return $this->hasOne(Spmb::class, 'permintaan_id');
    }
}