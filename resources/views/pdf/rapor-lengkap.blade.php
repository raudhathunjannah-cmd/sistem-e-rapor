<!DOCTYPE html>
<html>
<head>
    <title>Rapor {{ $rapor->siswa->nama_lengkap }}</title>
    <style>
        /* PENGATURAN DASAR */
        @page { margin: 2cm; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 11pt; line-height: 1.5; color: #000; }
        .page-break { page-break-after: always; }
        .text-center { text-align: center; }

        /* PENGATURAN HALAMAN SAMPUL */
        .cover-wrapper { text-align: center; margin-top: 50px; }
        .cover-title { font-size: 20pt; font-weight: bold; margin-bottom: 20px; }
        .cover-subtitle { font-size: 16pt; font-weight: bold; margin-bottom: 60px; }
        .cover-name { font-size: 24pt; font-weight: bold; margin-top: 40px; margin-bottom: 10px; }
        .cover-nis { font-size: 14pt; font-weight: bold; margin-bottom: 80px; }

        /* PENGATURAN TABEL IDENTITAS */
        .table-identitas { width: 100%; border-collapse: collapse; margin-left: 20px; }
        .table-identitas td { padding: 4px; vertical-align: top; }
        
        /* PENGATURAN TABEL TTD */
        .table-ttd { width: 100%; text-align: center; margin-top: 30px; }
        .table-ttd td { vertical-align: bottom; padding-bottom: 10px; }

        /* PENGATURAN TABEL KEHADIRAN */
        .table-kehadiran { width: 80%; margin: 20px auto; border-collapse: collapse; text-align: center; }
        .table-kehadiran th, .table-kehadiran td { border: 1px solid #000; padding: 10px; }
        
        /* LAIN-LAIN */
        h3 { font-size: 14pt; font-weight: bold; margin-bottom: 10px; }
        h4 { font-size: 12pt; font-weight: bold; margin-top: 20px; margin-bottom: 5px; }
    </style>
</head>
<body>

    <!-- ========================================== -->
    <!-- HALAMAN 1: SAMPUL DEPAN -->
    <!-- ========================================== -->
    <div class="cover-wrapper">
        <div class="cover-title">LAPORAN<br>PERKEMBANGAN ANAK DIDIK</div>
        <div class="cover-subtitle">TAMAN KANAK-KANAK KASIH BUNDA<br>KECAMATAN PANGKALAN KURAS</div>
        
        <!-- Logo Sekolah -->
        <!-- <img src="{{ public_path('logo.png') }}" width="120" style="margin-bottom: 30px;"> -->
        
        <div style="margin-top: 80px;">
            <div style="font-size: 12pt;">NAMA ANAK DIDIK</div>
            <div class="cover-name">{{ strtoupper($rapor->siswa->nama_lengkap) }}</div>
            <div class="cover-nis">NO INDUK : {{ $rapor->siswa->nomor_induk }}</div>
        </div>
        
        <div style="margin-top: 100px;">
            <div style="font-size: 12pt; font-weight: bold;">
                DINAS PENDIDIKAN DAN KEBUDAYAAN<br>
                KABUPATEN PELALAWAN<br>
                TAHUN {{ date('Y') }}-{{ date('Y') + 1 }}
            </div>
        </div>
    </div>
    <div class="page-break"></div>

    <!-- ========================================== -->
    <!-- HALAMAN 2: PETUNJUK -->
    <!-- ========================================== -->
    <div>
        <h3 class="text-center">PETUNJUK PENGGUNAAN</h3>
        <br>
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
        <table class="table-identitas">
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
    <!-- HALAMAN 4: KETERANGAN DIRI ANAK -->
    <!-- ========================================== -->
    <div>
        <h3 class="text-center">KETERANGAN DIRI ANAK DIDIK</h3>
        <br>
        <table class="table-identitas">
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

        <table class="table-ttd" style="margin-top: 40px;">
            <tr>
                <td width="60%"></td>
                <td>
                    Kemang, {{ date('d F Y') }}<br>
                    KEPALA TK. KASIH BUNDA<br><br><br><br><br>
                    <b><u>{{ $sekolah->kepala_sekolah ?? 'Nama Kepala Sekolah' }}</u></b><br>
                    Nuptk. {{ $sekolah->nuptk_kepala_sekolah ?? '-' }}
                </td>
            </tr>
        </table>
    </div>
    <div class="page-break"></div>

    <!-- ========================================== -->
    <!-- HALAMAN 5: LAPORAN PERKEMBANGAN (NILAI) -->
    <!-- ========================================== -->
    <div>
        <h3 class="text-center">LAPORAN PERKEMBANGAN ANAK DIDIK</h3>
        <br>
        <table class="table-identitas">
            <tr><td width="25%">Nama Anak</td><td>: {{ $rapor->siswa->nama_lengkap }}</td></tr>
            <tr><td>Kelompok Usia</td><td>: {{ $rapor->kelompok_usia }}</td></tr>
            <tr><td>Nomor Induk</td><td>: {{ $rapor->siswa->nomor_induk }}</td></tr>
            <tr><td>Semester</td><td>: {{ $rapor->semester }}</td></tr>
        </table>
        <br>

        <h4>NILAI AGAMA DAN BUDI PEKERTI</h4>
        <p>Alhamdulillah Luar Biasa, pada semester {{ $rapor->semester }} ini Ananda {{ $rapor->siswa->nama_panggilan }} sudah menunjukkan beberapa perilaku atau kemampuan yang menunjukkan hal-hal yang telah dicapai, diantaranya:</p>
        {!! nl2br(e($rapor->deskripsi_agama_capaian)) !!}
        <p>Pada periode Selanjutnya, guru dan orang tua/wali dapat bersama-sama mengarahkan Ananda untuk lebih meningkatkan kemampuan tersebut.</p>
        <p>Namun demikian, Ananda {{ $rapor->siswa->nama_panggilan }} masih membutuhkan bimbingan dan motivasi dari berbagai pihak, dalam hal:</p>
        {!! nl2br(e($rapor->deskripsi_agama_bimbingan)) !!}
        <p>Dalam upaya membantu Ananda, Orang tua/Wali dirumah juga diharapkan dapat membimbing ananda dengan ragam kegiatan maupun bimbingan yang dapat meningkatkan kemampuan dan perilaku elemen nilai agama dan budi pekerti Ananda {{ $rapor->siswa->nama_panggilan }} menjadi lebih baik lagi.</p>
        
                @if($rapor->foto_agama)
            <div style="text-align: center; margin-top: 10px; margin-bottom: 20px;">
                <img src="{{ public_path('storage/' . $rapor->foto_agama) }}" width="200" style="border: 1px solid #ccc;">
            </div>
        @endif
        
        <br>
        <h4>JATI DIRI</h4>
        <p>Alhamdulillah pada semester {{ $rapor->semester }} ini, Ananda {{ $rapor->siswa->nama_panggilan }} sudah menunjukkan beberapa perilaku/kemampuan yang menunjukkan hal-hal yang telah dicapai, diantaranya:</p>
        {!! nl2br(e($rapor->deskripsi_jati_diri_capaian)) !!}
        <p>Pada periode Selanjutnya, guru dan orang tua/wali dapat bersama-sama mengarahkan Ananda untuk lebih meningkatkan kemampuan tersebut.</p>
        <p>Namun demikian, Ananda {{ $rapor->siswa->nama_panggilan }} masih membutuhkan bimbingan dan motivasi dari berbagai pihak, dalam hal:</p>
        {!! nl2br(e($rapor->deskripsi_jati_diri_bimbingan)) !!}
        <p>Dalam upaya membantu Ananda, Orang tua/Wali dirumah juga diharapkan dapat membimbing ananda dengan ragam kegiatan maupun bimbingan yang dapat meningkatkan kemampuan dan perilaku elemen jati diri, Ananda {{ $rapor->siswa->nama_panggilan }} menjadi lebih baik lagi.</p>
        
        <br>
        <h4>DASAR-DASAR LITERASI DAN STEAM</h4>
        <p>Alhamdulillah pada semester {{ $rapor->semester }} ini, Ananda {{ $rapor->siswa->nama_panggilan }} sudah menunjukkan beberapa perilaku/kemampuan yang menunjukkan hal-hal yang telah dicapai, diantaranya:</p>
        {!! nl2br(e($rapor->deskripsi_literasi_capaian)) !!}
        <p>Pada periode Selanjutnya, guru dan orang tua/wali dapat bersama-sama mengarahkan Ananda untuk lebih meningkatkan kemampuan tersebut.</p>
        <p>Namun demikian, Ananda {{ $rapor->siswa->nama_panggilan }} masih membutuhkan bimbingan dan motivasi dari berbagai pihak, dalam hal:</p>
        {!! nl2br(e($rapor->deskripsi_literasi_bimbingan)) !!}
        <p>Dalam upaya membantu Ananda, Orang tua/Wali dirumah juga diharapkan dapat membimbing ananda dengan ragam kegiatan maupun bimbingan yang dapat meningkatkan kemampuan dan perilaku elemen dasar-dasar literasi, matematika, teknologi, sains, rekayasa, dan seni, Ananda {{ $rapor->siswa->nama_panggilan }} menjadi lebih baik lagi.</p>

        <br>
        <h4>KOKURIKULER</h4>
        <p>Alhamdulillah, Pada semester {{ $rapor->semester }} ini, Ananda {{ $rapor->siswa->nama_panggilan }} telah melakukan proyek yaitu:</p>
        {!! nl2br(e($rapor->deskripsi_kokurikuler)) !!}
    </div>
    <div class="page-break"></div>

    <!-- ========================================== -->
    <!-- HALAMAN 6: PERTUMBUHAN, REFLEKSI & TTD -->
    <!-- ========================================== -->
    <div>
        <h4 class="text-center">LAPORAN PERTUMBUHAN PESERTA DIDIK</h4>
        <p>Aspek pertumbuhan Ananda {{ $rapor->siswa->nama_panggilan }} dapat diketahui sebagaimana data berikut:</p>
        <ul>
            <li>Berat badan: {{ $rapor->berat_badan ?? 'Sesuai tingkat usianya.' }}</li>
            <li>Tinggi badan: {{ $rapor->tinggi_badan ?? 'Sesuai tingkat usianya.' }}</li>
            <li>Lingkar kepala: {{ $rapor->lingkar_kepala ?? 'Sesuai tingkat usianya.' }}</li>
        </ul>
        
        <br><br>
        
        <h4 class="text-center">REFLEKSI ORANG TUA/WALI</h4>
        <p>1. Hal apa yang sudah berkembang pada diri Ananda {{ $rapor->siswa->nama_panggilan }}?</p>
        <p style="margin-left: 20px; font-style: italic;">{{ $rapor->refleksi_berkembang ?? '....................................................................................' }}</p>

        <p>2. Hal apa saja yang masih perlu dikembangkan pada diri Ananda {{ $rapor->siswa->nama_panggilan }}?</p>
        <p style="margin-left: 20px; font-style: italic;">{{ $rapor->refleksi_perlu_dikembangkan ?? '....................................................................................' }}</p>

        <p>3. Langkah-langkah apa saja yang dapat ayah / bunda lakukan untuk membantu Ananda mengembangkan hal tersebut?</p>
        <p style="margin-left: 20px; font-style: italic;">{{ $rapor->refleksi_langkah_orangtua ?? '....................................................................................' }}</p>

        <br>
        <h4 class="text-center">TINGKAT KEHADIRAN</h4>
        <table class="table-kehadiran">
            <tr>
                <td style="width: 33%;"><b>{{ $rapor->sakit }}</b><br>Sakit</td>
                <td style="width: 33%;"><b>{{ $rapor->izin }}</b><br>Izin</td>
                <td style="width: 33%;"><b>{{ $rapor->tanpa_keterangan }}</b><br>Tanpa Keterangan</td>
            </tr>
        </table>

        <br><br>
        <table class="table-ttd">
            <tr>
                <td>
                    Orang Tua/Wali<br><br><br><br><br>
                    ............................................
                </td>
                <td>
                    Pelalawan, {{ date('d F Y') }}<br>
                    Guru Kelas<br><br><br><br>
                    <b><u>{{ $rapor->guru_kelas }}</u></b>
                </td>
                <td>
                    Guru Pendamping<br><br><br><br><br>
                    <b><u>{{ $rapor->guru_pendamping ?? '....................' }}</u></b>
                </td>
            </tr>
        </table>
        <br>
        <div class="text-center" style="margin-top: 20px;">
            Mengetahui,<br>
            Kepala TK KASIH BUNDA<br><br><br><br>
            <b><u>{{ $sekolah->kepala_sekolah ?? 'Nama Kepala Sekolah' }}</u></b><br>
            Nuptk. {{ $sekolah->nuptk_kepala_sekolah ?? '-' }}
        </div>
    </div>

</body>
</html>