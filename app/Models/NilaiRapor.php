<?php

namespace App\Models;

use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NilaiRapor extends Model
{
    use HasFactory;

    protected $fillable = [
        'siswa_id', 'semester', 'kelompok_usia',
        'deskripsi_agama_capaian', 'deskripsi_agama_bimbingan',
        'deskripsi_jati_diri_capaian', 'deskripsi_jati_diri_bimbingan',
        'deskripsi_literasi_capaian', 'deskripsi_literasi_bimbingan',
        'deskripsi_kokurikuler',
        'berat_badan', 'tinggi_badan', 'lingkar_kepala',
        'refleksi_berkembang', 'refleksi_perlu_dikembangkan', 'refleksi_langkah_orangtua',
        'sakit', 'izin', 'tanpa_keterangan',
        'guru_kelas', 'guru_pendamping',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }
}
