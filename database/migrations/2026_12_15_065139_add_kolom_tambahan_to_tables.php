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
        Schema::table('barangs', function (Blueprint $table) {
            $table->unsignedInteger('stok_minimum')->default(5);
        });

        Schema::table('permintaans', function (Blueprint $table) {
            $table->string('nomor_spb', 30)->nullable()->unique();
            $table->foreignId('diproses_oleh')->nullable()->constrained('users');
        });

        Schema::table('permintaan_items', function (Blueprint $table) {
            $table->unsignedInteger('jumlah_disetujui')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permintaan_items', function (Blueprint $table) {
            $table->dropColumn('jumlah_disetujui');
        });

        Schema::table('permintaans', function (Blueprint $table) {
            $table->dropForeign(['diproses_oleh']);
            $table->dropColumn(['nomor_spb', 'diproses_oleh']);
        });

        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn('stok_minimum');
        });
    }
};