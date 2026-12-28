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
        Schema::create('stok_opname_items', function (Blueprint $table) {
    $table->id();
    $table->foreignId('stok_opname_id')->constrained('stok_opnames')->cascadeOnDelete();
    $table->foreignId('barang_id')->constrained('barangs');
    $table->unsignedInteger('saldo_sistem');
    $table->unsignedInteger('hasil_opsik');
    $table->integer('selisih');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_opname_items');
    }
};
