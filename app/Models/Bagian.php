<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bagian extends Model
{
    protected $fillable = ['kode', 'nama', 'unit', 'nama_kepala', 'jabatan', 'nip', 'aktif', 'format_nomor_spb', 'nomor_mulai', 'format_nomor_spmb_dok', 'nomor_mulai_spmb'];

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}