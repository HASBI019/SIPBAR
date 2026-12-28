<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'settings';
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = [];

    public static function ambil(string $kunci, mixed $bawaan = null): mixed
    {
        $baris = static::where('key', $kunci)->value('value');

        return $baris ?? $bawaan;
    }

    public static function simpan(string $kunci, mixed $nilai): void
    {
        Setting::updateOrCreate(['key' => $kunci], ['value' => $nilai]);
    }
}
