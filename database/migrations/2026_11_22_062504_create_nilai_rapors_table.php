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
        Schema::create('nilai_rapors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete();
            $table->string('semester'); 
            $table->string('kelompok_usia'); 
            
            // Teks Deskripsi Rapor
            $table->text('deskripsi_agama_capaian')->nullable();
            $table->text('deskripsi_agama_bimbingan')->nullable();
            $table->text('deskripsi_jati_diri_capaian')->nullable();
            $table->text('deskripsi_jati_diri_bimbingan')->nullable();
            $table->text('deskripsi_literasi_capaian')->nullable();
            $table->text('deskripsi_literasi_bimbingan')->nullable();
            $table->text('deskripsi_kokurikuler')->nullable();

            // Pertumbuhan
            $table->string('berat_badan')->nullable(); 
            $table->string('tinggi_badan')->nullable(); 
            $table->string('lingkar_kepala')->nullable(); 

            // Refleksi
            $table->text('refleksi_berkembang')->nullable();
            $table->text('refleksi_perlu_dikembangkan')->nullable();
            $table->text('refleksi_langkah_orangtua')->nullable();

            // Kehadiran (Sesuai format asli, tanpa 'hadir')
            $table->integer('sakit')->default(0);
            $table->integer('izin')->default(0);
            $table->integer('tanpa_keterangan')->default(0);

            // Guru
            $table->string('guru_kelas')->nullable();
            $table->string('guru_pendamping')->nullable();

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai_rapors');
    }
};
