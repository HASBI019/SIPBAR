<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bagians', function (Blueprint $table) {
            $table->string('format_nomor_spb')->nullable();
            $table->integer('nomor_mulai')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('bagians', function (Blueprint $table) {
            $table->dropColumn(['format_nomor_spb', 'nomor_mulai']);
        });
    }
};
