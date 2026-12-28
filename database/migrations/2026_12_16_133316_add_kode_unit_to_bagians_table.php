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
    Schema::table('bagians', function (Blueprint $table) {
        $table->string('kode', 20)->nullable()->unique();
        $table->string('unit')->nullable();
    });
}

public function down(): void
{
    Schema::table('bagians', function (Blueprint $table) {
        $table->dropColumn(['kode', 'unit']);
    });
}
};
