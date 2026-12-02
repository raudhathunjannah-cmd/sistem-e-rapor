<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lengkap', 'nama_panggilan', 'nomor_induk', 'jenis_kelamin',
        'tempat_lahir', 'tanggal_lahir', 'agama', 'anak_ke',
        'nama_ayah', 'nama_ibu', 'pekerjaan_ayah', 'pekerjaan_ibu', 
        'jalan', 'desa_kelurahan', 'kecamatan', 'kabupaten', 'provinsi',
    ];

    // TAMBAHKAN INI UNTUK FILAMENT V4
    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function nilaiRapors(): HasMany
    {
        return $this->hasMany(NilaiRapor::class);
    }
    public function user(): BelongsTo
    {
    return $this->belongsTo(User::class);
    }
}