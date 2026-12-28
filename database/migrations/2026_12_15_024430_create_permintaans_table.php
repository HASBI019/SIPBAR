<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('permintaans', function (Blueprint $table) {
    $table->id();
    $table->foreignId('bagian_id')->constrained('bagians');
    $table->foreignId('user_id')->constrained('users');
    $table->string('keperluan')->nullable();
    $table->string('status')->default('menunggu');
    $table->string('alasan_tolak')->nullable();
    $table->unsignedInteger('nomor_urut')->nullable();
    $table->unsignedSmallInteger('tahun')->nullable();
    $table->date('tanggal_disetujui')->nullable();
    $table->timestamps();
    $table->unique(['tahun', 'nomor_urut']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permintaans');
    }
};
