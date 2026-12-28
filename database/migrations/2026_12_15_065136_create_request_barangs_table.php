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
       Schema::create('request_barangs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('bagian_id')->constrained('bagians');
    $table->foreignId('user_id')->constrained('users');
    $table->string('nama_barang');
    $table->unsignedInteger('jumlah');
    $table->string('satuan', 20);
    $table->string('keperluan')->nullable();
    $table->string('status', 20)->default('menunggu');
    $table->string('catatan_admin')->nullable();
    $table->foreignId('barang_id')->nullable()->constrained('barangs')->nullOnDelete();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('request_barangs');
    }
};
