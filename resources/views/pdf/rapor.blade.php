<!DOCTYPE html>
<html>
<head>
    <title>Rapor {{ $rapor->siswa->nama_lengkap }}</title>
    <style>
        body { font-family: 'Times New Roman', serif; font-size: 12pt; line-height: 1.5; }
        .page-break { page-break-after: always; }
        .text-center { text-align: center; }
        .text-bold { font-weight: bold; }
        
        /* Style untuk Halaman Sampul */
        .cover-title { font-size: 18pt; margin-top: 100px; }
        .cover-subtitle { font-size: 14pt; margin-bottom: 50px; }
        .cover-name { font-size: 20pt; font-weight: bold; margin-top: 80px; }
        
        /* Style untuk Identitas */
        .identitas-table { width: 100%; margin-left: 20px; }
        .identitas-table td { padding: 3px; vertical-align: top; }
        
        /* Style untuk Tanda Tangan */
        .ttd-container { width: 100%; margin-top: 30px; }
        .ttd-box { float: left; width: 50%; text-align: center; }
        .clear { clear: both; }
    </style>
</head>
<body>

    <!-- ========================================== -->
    <!-- HALAMAN 1: SAMPUL DEPAN -->
    <!-- ========================================== -->
    <div class="text-center">
        <h2 class="cover-title">LAPORAN<br>PERKEMBANGAN ANAK DIDIK</h2>
        <h3 class="cover-subtitle">TAMAN KANAK-KANAK KASIH BUNDA<br>KECAMATAN PANGKALAN KURAS</h3>
        
        <!-- Nanti bisa ditambahkan gambar logo di sini -->
        <!-- <img src="{{ public_path('logo.png') }}" width="150"> -->
        
        <p style="margin-top: 100px;">NAMA ANAK DIDIK</p>
        <h1 class="cover-name">{{ strtoupper($rapor->siswa->nama_lengkap) }}</h1>
        <p class="cover-name" style="font-size: 14pt;">NO INDUK : {{ $rapor->siswa->nomor_induk }}</p>
        
        <h3 style="margin-top: 100px;">DINAS PENDIDIKAN DAN KEBUDAYAAN<br>KABUPATEN PELALAWAN<br>TAHUN {{ date('Y') }}-{{ date('Y') + 1 }}</h3>
    </div>
    <div class="page-break"></div>

    <!-- ========================================== -->
    <!-- HALAMAN 2: PETUNJUK PENULISAN RAPOR -->
    <!-- ========================================== -->
    <div>
        <p>1. Buku lapor penilaian perkembangan anak didik TK ini sesuai dengan permen dikbud 146 tahun 2014 tentang kurikulum Merdeka PAUD.</p>
        <p>2. Buku lapor penilaian perkembangan anak didik TK ini dipergunakan selama anak mengikuti pendidikan TK.</p>
        <p>3. Buku lapor penilaian perkembangan anak didik TK ini diisi oleh guru kelas.</p>
        <p>4. Buku lapor penilaian perkembangan anak didik TK ini dilengkapi dengan pas foto ukuran 3x4 cm.</p>
        <p>5. Penilaian perkembangan anak didik TK tidak diberikan secara kuantitatif (misalnya dengan angka 6,7,8 dan seterusnya), melainkan diberikan penilaian secara deskripsi (uraian) untuk pertumbuhan anak dan pencapaian 3 elemen perkembangan anak: nilai agama dan budi pekerti, jati diri, dasar-dasar literasi dan STEAM.</p>
        <p>6. Penilaian yang diberikan, dilakukan dengan menggunakan teknik-teknik penilaian yang berlaku di TK yaitu penilaian yang autentik secara berkesinambungan selama proses pembelajaran berlangsung.</p>
    </div>
    <div class="page-break"></div>

    <!-- ========================================== -->
    <!-- HALAMAN 3: IDENTITAS TK -->
    <!-- ========================================== -->
    <div>
        <h3 class="text-center">IDENTITAS TK</h3>
        <br>
        <table class="identitas-table">
            <tr><td width="30%">Nama TK</td><td>: {{ $sekolah->nama_tk ?? '-' }}</td></tr>
            <tr><td>NPSN</td><td>: {{ $sekolah->npsn ?? '-' }}</td></tr>
            <tr><td>NSS</td><td>: {{ $sekolah->nss ?? '-' }}</td></tr>
            <tr><td>Alamat</td><td>: {{ $sekolah->alamat ?? '-' }}</td></tr>
            <tr><td>Desa / Kelurahan</td><td>: {{ $sekolah->desa_kelurahan ?? '-' }}</td></tr>
            <tr><td>Kecamatan</td><td>: {{ $sekolah->kecamatan ?? '-' }}</td></tr>
            <tr><td>Kabupaten / Kotamadya</td><td>: {{ $sekolah->kabupaten ?? '-' }}</td></tr>
            <tr><td>Provinsi</td><td>: {{ $sekolah->provinsi ?? '-' }}</td></tr>
        </table>
    </div>
    <div class="page-break"></div>

    <!-- ========================================== -->
    <!-- HALAMAN 4: KETERANGAN DIRI ANAK DIDIK -->
    <!-- ========================================== -->
    <div>
        <h3 class="text-center">KETERANGAN DIRI ANAK DIDIK</h3>
        <br>
        <table class="identitas-table">
            <tr><td width="30%">1. Nama Lengkap Anak Didik</td><td>: {{ $rapor->siswa->nama_lengkap }}</td></tr>
            <tr><td>2. Nama Panggilan</td><td>: {{ $rapor->siswa->nama_panggilan }}</td></tr>
            <tr><td>3. Nomor Induk</td><td>: {{ $rapor->siswa->nomor_induk }}</td></tr>
            <tr><td>4. Jenis Kelamin</td><td>: {{ $rapor->siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
            <tr><td>5. Tempat dan Tanggal Lahir</td><td>: {{ $rapor->siswa->tempat_lahir }}, {{ \Carbon\Carbon::parse($rapor->siswa->tanggal_lahir)->format('d-m-Y') }}</td></tr>
            <tr><td>6. Agama</td><td>: {{ $rapor->siswa->agama }}</td></tr>
            <tr><td>7. Anak Ke</td><td>: {{ $rapor->siswa->anak_ke }}</td></tr>
            <tr><td colspan="2"><b>8. Nama Orang Tua/Wali</b></td></tr>
            <tr><td style="padding-left: 20px;">a. Nama Ayah</td><td>: {{ $rapor->siswa->nama_ayah }}</td></tr>
            <tr><td style="padding-left: 20px;">b. Nama Ibu</td><td>: {{ $rapor->siswa->nama_ibu }}</td></tr>
            <tr><td colspan="2"><b>9. Pekerjaan Orang Tua/Wali</b></td></tr>
            <tr><td style="padding-left: 20px;">a. Ayah</td><td>: {{ $rapor->siswa->pekerjaan_ayah }}</td></tr>
            <tr><td style="padding-left: 20px;">b. Ibu</td><td>: {{ $rapor->siswa->pekerjaan_ibu }}</td></tr>
            <tr><td colspan="2"><b>10. Alamat Orang Tua/Wali</b></td></tr>
            <tr><td style="padding-left: 20px;">a. Jalan</td><td>: {{ $rapor->siswa->jalan ?? '-' }}</td></tr>
            <tr><td style="padding-left: 20px;">b. Desa / Kelurahan</td><td>: {{ $rapor->siswa->desa_kelurahan ?? '-' }}</td></tr>
            <tr><td style="padding-left: 20px;">c. Kecamatan</td><td>: {{ $rapor->siswa->kecamatan ?? '-' }}</td></tr>
            <tr><td style="padding-left: 20px;">d. Kab / Kotamadya</td><td>: {{ $rapor->siswa->kabupaten ?? '-' }}</td></tr>
            <tr><td style="padding-left: 20px;">e. Provinsi</td><td>: {{ $rapor->siswa->provinsi ?? '-' }}</td></tr>
        </table>

        <div class="ttd-container" style="margin-top: 50px;">
            <div class="ttd-box" style="float: right;">
                Kemang, {{ date('d F Y') }}<br>
                KEPALA TK. KASIH BUNDA<br><br><br><br>
                <b><u>{{ $sekolah->kepala_sekolah ?? 'Nama Kepala Sekolah' }}</u></b><br>
                Nuptk. {{ $sekolah->nuptk_kepala_sekolah ?? '-' }}
            </div>
            <div class="clear"></div>
        </div>
    </div>
    <div class="page-break"></div>

    <!-- ========================================== -->
    <!-- HALAMAN 5: LAPORAN PERKEMBANGAN (NILAI) -->
    <!-- ========================================== -->
    <div>
        <h3 class="text-center">LAPORAN PERKEMBANGAN ANAK DIDIK</h3>
        <br>
        <table class="identitas-table">
            <tr><td width="30%">Nama Anak</td><td>: {{ $rapor->siswa->nama_lengkap }}</td></tr>
            <tr><td>Kelompok Usia</td><td>: {{ $rapor->kelompok_usia }}</td></tr>
            <tr><td>Nomor Induk</td><td>: {{ $rapor->siswa->nomor_induk }}</td></tr>
            <tr><td>Semester</td><td>: {{ $rapor->semester }}</td></tr>
        </table>
        <br>

        <p>Alhamdulillah Luar Biasa, pada semester {{ $rapor->semester }} ini Ananda {{ $rapor->siswa->nama_panggilan }} sudah menunjukkan beberapa perilaku atau kemampuan yang menunjukkan hal-hal yang telah dicapai, diantaranya:</p>
        
        <!-- Bagian ini adalah Teks Capaian Agama -->
        {!! nl2br(e($rapor->deskripsi_agama_capaian)) !!}
        
        <p>Pada periode Selanjutnya, guru dan orang tua/wali dapat bersama-sama mengarahkan Ananda untuk lebih meningkatkan kemampuan tersebut.</p>
        
        <p>Namun demikian, Ananda {{ $rapor->siswa->nama_panggilan }} masih membutuhkan bimbingan dan motivasi dari berbagai pihak, dalam hal:</p>
        
        <!-- Bagian ini adalah Teks Bimbingan Agama -->
        {!! nl2br(e($rapor->deskripsi_agama_bimbingan)) !!}

        <p>Dalam upaya membantu Ananda, Orang tua/Wali dirumah juga diharapkan dapat membimbing ananda dengan ragam kegiatan maupun bimbingan yang dapat meningkatkan kemampuan dan perilaku elemen nilai agama dan budi pekerti Ananda {{ $rapor->siswa->nama_panggilan }} menjadi lebih baik lagi.</p>
        
        <br><hr><br>

        <!-- Ulangi format di atas untuk Jati Diri dan Literasi -->
        <p>Alhamdulillah pada semester {{ $rapor->semester }} ini, Ananda {{ $rapor->siswa->nama_panggilan }} sudah menunjukkan beberapa perilaku/kemampuan...</p>
        {!! nl2br(e($rapor->deskripsi_jati_diri_capaian)) !!}
        <p>Namun demikian, Ananda {{ $rapor->siswa->nama_panggilan }} masih membutuhkan bimbingan...</p>
        {!! nl2br(e($rapor->deskripsi_jati_diri_bimbingan)) !!}

        <br><hr><br>

        <p>Alhamdulillah pada semester {{ $rapor->semester }} ini, Ananda {{ $rapor->siswa->nama_panggilan }} sudah menunjukkan beberapa perilaku/kemampuan...</p>
        {!! nl2br(e($rapor->deskripsi_literasi_capaian)) !!}
        <p>Namun demikian, Ananda {{ $rapor->siswa->nama_panggilan }} masih membutuhkan bimbingan...</p>
        {!! nl2br(e($rapor->deskripsi_literasi_bimbingan)) !!}

        <br><hr><br>

        <p>Alhamdulillah, Pada semester {{ $rapor->semester }} ini, Ananda {{ $rapor->siswa->nama_panggilan }} telah melakukan proyek yaitu:</p>
        {!! nl2br(e($rapor->deskripsi_kokurikuler)) !!}
        
        <br><br>
        <p>Aspek pertumbuhan Ananda {{ $rapor->siswa->nama_panggilan }} dapat diketahui sebagaimana data berikut:</p>
        <ul>
            <li>Berat badan: {{ $rapor->berat_badan ?? 'Sesuai tingkat usianya.' }}</li>
            <li>Tinggi badan: {{ $rapor->tinggi_badan ?? 'Sesuai tingkat usianya.' }}</li>
            <li>Lingkar kepala: {{ $rapor->lingkar_kepala ?? 'Sesuai tingkat usianya.' }}</li>
        </ul>
    </div>
    <div class="page-break"></div>

    <!-- ========================================== -->
    <!-- HALAMAN 6: REFLEKSI & TANDA TANGAN -->
    <!-- ========================================== -->
    <div>
        <!-- 3 Soal Refleksi Orang Tua -->
        <p>1. Hal apa yang sudah berkembang pada diri Ananda {{ $rapor->siswa->nama_panggilan }}?</p>
        <p style="margin-left: 20px; font-style: italic;">{{ $rapor->refleksi_berkembang ?? '....................................................................................' }}</p>

        <p>2. Hal apa saja yang masih perlu dikembangkan pada diri Ananda {{ $rapor->siswa->nama_panggilan }}?</p>
        <p style="margin-left: 20px; font-style: italic;">{{ $rapor->refleksi_perlu_dikembangkan ?? '....................................................................................' }}</p>

        <p>3. Langkah-langkah apa saja yang dapat ayah / bunda lakukan untuk membantu Ananda mengembangkan hal tersebut?</p>
        <p style="margin-left: 20px; font-style: italic;">{{ $rapor->refleksi_langkah_orangtua ?? '....................................................................................' }}</p>

        <br><br>
        <!-- Kehadiran -->
        <table width="50%">
            <tr>
                <td class="text-center">{{ $rapor->sakit }}</td>
                <td class="text-center">{{ $rapor->izin }}</td>
                <td class="text-center">{{ $rapor->tanpa_keterangan }}</td>
            </tr>
            <tr>
                <td class="text-center">Sakit</td>
                <td class="text-center">Izin</td>
                <td class="text-center">Tanpa Keterangan</td>
            </tr>
        </table>

        <br><br><br>
        <!-- Tanda Tangan -->
        <div class="ttd-container">
            <div class="ttd-box" style="float: left;">
                Orang Tua/Wali<br><br><br><br><br>
                ............................................
            </div>
            <div class="ttd-box" style="float: right;">
                Pelalawan, {{ date('d F Y') }}<br>
                Guru Kelas<br><br><br><br>
                <b><u>{{ $rapor->guru_kelas }}</u></b>
            </div>
            <div class="clear"></div>
            
            <div class="text-center" style="margin-top: 30px;">
                Mengetahui,<br>
                Kepala TK KASIH BUNDA<br><br><br><br>
                <b><u>{{ $sekolah->kepala_sekolah ?? 'Nama Kepala Sekolah' }}</u></b><br>
                Nuptk. {{ $sekolah->nuptk_kepala_sekolah ?? '-' }}
            </div>
        </div>
    </div>

</body>
</html>