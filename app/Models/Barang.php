<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Barang extends Model
{
    protected $fillable = ['kode', 'nama', 'satuan', 'saldo', 'stok_minimum'];

    public function hapusPermanen(): void
    {
        foreach (['permintaan_items', 'stok_mutasis', 'barang_masuks', 'stok_opname_items'] as $tabel) {
            DB::table($tabel)->where('barang_id', $this->id)->delete();
        }
        $this->delete();
    }
}