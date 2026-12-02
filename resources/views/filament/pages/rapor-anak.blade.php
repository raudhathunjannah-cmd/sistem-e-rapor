<x-filament-panels::page>
    @if(!$this->raporId)
        <div class="p-4 bg-red-100 text-red-700 rounded-lg">
            Data rapor belum tersedia. Silakan hubungi pihak sekolah.
        </div>
    @else
        <div class="grid grid-cols-1 gap-6">
            <!-- Bagian Tampilan Rapor (Hanya Baca) -->
            <div class="bg-white p-6 rounded shadow border">
                <h3 class="text-xl font-bold mb-4">Laporan Perkembangan Anak</h3>
                <!-- Kamu bisa menambahkan teks deskripsi panjang di sini -->
                <p>Nama Siswa: {{ $this->raporId ? \App\Models\NilaiRapor::find($this->raporId)->siswa->nama_lengkap : '' }}</p>
                <p>Semester: {{ $this->raporId ? \App\Models\NilaiRapor::find($this->raporId)->semester : '' }}</p>
            </div>

            <!-- Bagian Form Refleksi -->
            <div class="bg-white p-6 rounded shadow border">
                <h3 class="text-xl font-bold mb-4">Refleksi Orang Tua</h3>
                
                <form wire:submit="simpanRefleksi">
                    {{ $this->form }}

                    <button type="submit" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded">
                        Simpan Refleksi
                    </button>
                </form>
            </div>
        </div>
    @endif
</x-filament-panels::page>