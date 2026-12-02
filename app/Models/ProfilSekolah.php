<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilSekolah extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_tk', 'npsn', 'nss', 'alamat', 'desa_kelurahan', 
        'kecamatan', 'kabupaten', 'provinsi', 
        'kepala_sekolah', 'nuptk_kepala_sekolah'
    ];
}
