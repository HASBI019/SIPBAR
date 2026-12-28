<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spmbs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permintaan_id')->unique()->constrained('permintaans')->cascadeOnDelete();
            $table->foreignId('bagian_id')->constrained('bagians')->restrictOnDelete();
            $table->string('nomor_spmb');
            $table->integer('nomor_urut');
            $table->integer('tahun');
            $table->date('tanggal_diterima');
            $table->date('tanggal_dikeluarkan');
            $table->date('tanggal_surat');

            // Snapshot Kepala Seksi Pemohon
            $table->string('kasie_nama')->nullable();
            $table->string('kasie_jabatan')->nullable();
            $table->string('kasie_nip')->nullable();

            // Snapshot Petugas Pengelola Barang (Admin)
            $table->string('pengelola_nama')->nullable();
            $table->string('pengelola_jabatan')->nullable();
            $table->string('pengelola_nip')->nullable();

            // Snapshot Kuasa Pengguna Barang
            $table->string('kpb_nama')->nullable();
            $table->string('kpb_jabatan')->nullable();
            $table->string('kpb_nip')->nullable();

            $table->timestamps();

            $table->unique(['tahun', 'nomor_urut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spmbs');
    }
};
