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
        Schema::create('permintaan_items', function (Blueprint $table) {
    $table->id();
    $table->foreignId('permintaan_id')->constrained('permintaans')->cascadeOnDelete();
    $table->foreignId('barang_id')->nullable()->constrained('barangs');
    $table->string('nama_barang_baru')->nullable();
    $table->string('satuan', 20);
    $table->unsignedInteger('jumlah');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permintaan_items');
    }
};
