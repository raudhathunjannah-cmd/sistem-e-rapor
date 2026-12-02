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
    Schema::create('siswas', function (Blueprint $table) {
        $table->id();
        $table->string('nama_lengkap'); 
        $table->string('nama_panggilan')->nullable(); 
        $table->string('nomor_induk')->unique(); 
        $table->enum('jenis_kelamin', ['L', 'P']); 
        $table->string('tempat_lahir'); 
        $table->date('tanggal_lahir'); 
        $table->enum('agama', ['Islam', 
            'Katolik', 'Protestan', 'Hindu', 
            'Buddha', 'Konghucu']);
        $table->integer('anak_ke');
        
        // Data Orang Tua
        $table->string('nama_ayah'); 
        $table->string('nama_ibu'); 
        $table->string('pekerjaan_ayah');
        $table->string('pekerjaan_ibu'); 
        
        // Alamat 
        $table->text('jalan')->nullable(); 
        $table->string('desa_kelurahan')->nullable(); 
        $table->string('kecamatan')->nullable(); 
        $table->string('kabupaten')->nullable(); 
        $table->string('provinsi')->nullable(); 
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};
