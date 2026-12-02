<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nilai_rapors', function (Blueprint $table) {
            $table->string('foto_agama')->nullable();
            $table->string('foto_jati_diri')->nullable();
            $table->string('foto_literasi')->nullable();
            $table->string('foto_kokurikuler')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('nilai_rapors', function (Blueprint $table) {
            $table->dropColumn(['foto_agama', 'foto_jati_diri', 'foto_literasi', 'foto_kokurikuler']);
        });
    }
};