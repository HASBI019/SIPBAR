<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestBarang extends Model
{
    protected $table = 'request_barangs';

    protected $fillable = [
        'bagian_id', 'user_id', 'nama_barang', 'jumlah', 'satuan',
        'keperluan', 'status', 'catatan_admin', 'barang_id',
    ];

    public function bagian()
    {
        return $this->belongsTo(Bagian::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}