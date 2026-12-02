<?php

namespace App\Http\Controllers;

use App\Models\NilaiRapor;
use App\Models\ProfilSekolah;
use Barryvdh\DomPDF\Facade\Pdf;

class CetakRaporController extends Controller
{
    public function cetak($id)
    {
        // 1. Ambil data rapor siswa
        $rapor = NilaiRapor::with('siswa')->findOrFail($id);
        
        // 2. Ambil data profil sekolah (ambil data pertama/ID 1)
        $sekolah = ProfilSekolah::first(); 

        // 3. Render ke halaman PDF
        $pdf = Pdf::loadView('pdf.rapor-lengkap', compact('rapor', 'sekolah'));
        
        // Atur ukuran kertas (A4)
        $pdf->setPaper('A4', 'portrait');
        
        // Tampilkan di browser (stream) atau langsung download (download)
        return $pdf->stream('Rapor-' . $rapor->siswa->nama_lengkap . '.pdf');
    }
}