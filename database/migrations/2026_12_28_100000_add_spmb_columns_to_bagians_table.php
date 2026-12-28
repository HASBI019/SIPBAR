<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bagians', function (Blueprint $table) {
            $table->string('format_nomor_spmb_dok')->nullable()->after('format_nomor_spb');
            $table->integer('nomor_mulai_spmb')->nullable()->after('format_nomor_spmb_dok');
        });
    }

    public function down(): void
    {
        Schema::table('bagians', function (Blueprint $table) {
            $table->dropColumn(['format_nomor_spmb_dok', 'nomor_mulai_spmb']);
        });
    }
};
