<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Nilai awal Kuasa Pengguna Barang
        DB::table('settings')->insert([
            ['key' => 'kpb_nama', 'value' => 'Dani Ramdani', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'kpb_nip', 'value' => '197011271993011001', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'kpb_jabatan', 'value' => 'Kuasa Pengguna Barang', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
