<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Pengantar PKL</title>
    <style>
        @page {
            size: A4;
            margin: 12mm 15mm 12mm 20mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            line-height: 1.45;
            color: #000000;
            margin: 0;
            padding: 0;
        }

        .kop-surat {
            border-bottom: 3px double #000000;
            padding-bottom: 6px;
            margin-bottom: 15px;
            text-align: center;
        }

        .kop-surat .logo-img {
            max-width: 65px;
            max-height: 65px;
            margin-bottom: 3px;
        }

        .kop-surat .baris-1 {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            line-height: 1.3;
        }

        .kop-surat .baris-2 {
            font-size: 15pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            line-height: 1.25;
            margin-top: 1px;
        }

        .kop-surat .baris-3 {
            font-size: 9pt;
            font-style: italic;
            line-height: 1.3;
            margin-top: 2px;
        }

        .kop-surat .baris-4 {
            font-size: 8pt;
            font-style: normal;
            line-height: 1.4;
            margin-top: 2px;
        }

        .nomor-surat-container {
            text-align: center;
            margin-bottom: 15px;
        }

        .judul-surat {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
            margin: 0 0 2px 0;
        }

        .pembuka, .penutup {
            text-align: justify;
            text-indent: 40px;
            margin: 0 0 10px 0;
        }

        .tabel-surat {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            margin-left: 20px;
        }

        .tabel-surat td {
            padding: 3px 0;
            vertical-align: top;
            font-size: 11pt;
        }

        .tabel-surat td.label-kolom {
            width: 140px;
            text-align: left;
        }

        .tabel-surat td.titik-dua {
            width: 20px;
            text-align: center;
        }

        .tabel-surat td.isi-kolom {
            text-align: left;
            font-weight: bold;
        }

        .tabel-ttd {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .tabel-ttd td {
            width: 50%;
            vertical-align: top;
        }

        .ttd-space {
            height: 65px;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 6px;
            border-top: 1px solid #999;
            font-size: 6.5pt;
            color: #666;
        }
    </style>
</head>
<body>

@php
    $settings = $settings ?? \App\Models\Setting::allSettings();
    $namaSekolah = $settings['nama_sekolah'] ?? 'SMK Muhammadiyah 2 Pekanbaru';
    $alamatLengkap = $settings['alamat_sekolah'] ?? 'Jalan KH. Ahmad Dahlan No. 90, Sukajadi, Pekanbaru';
    $telepon = $settings['telepon_sekolah'] ?? '(0761) 23456';
    $email = $settings['email_sekolah'] ?? 'smkmuda_pku@yahoo.co.id';
    $website = $settings['website_sekolah'] ?? '';
    $kota = $settings['kota_sekolah'] ?? 'Pekanbaru';
    $pimpinanNama = $settings['pimpinan_nama'] ?? 'Paiman Sanen, S.Pd., M.Pd.I.';
    $pimpinanNip = $settings['pimpinan_nip'] ?? 'NBM. ..........................';
    $pimpinanJabatan = $settings['pimpinan_jabatan'] ?? 'Kepala Sekolah';
@endphp

{{-- KOP SURAT --}}
<div class="kop-surat">
    @if(!empty($settings['logo_sekolah']) && file_exists(public_path('storage/' . $settings['logo_sekolah'])))
        <img src="{{ public_path('storage/' . $settings['logo_sekolah']) }}" class="logo-img" alt="Logo">
    @elseif(file_exists(public_path('images/logo-smk.png')))
        <img src="{{ public_path('images/logo-smk.png') }}" class="logo-img" alt="Logo">
    @endif

    <div class="baris-1">Majelis Pendidikan Dasar Menengah dan Pendidikan Nonformal</div>
    <div class="baris-2">{{ $namaSekolah }}</div>
    <div class="baris-3">Akreditasi A (Unggul) &bull; Kelompok Bisnis Manajemen &amp; Teknologi Informasi</div>
    <div class="baris-4">
        {{ $alamatLengkap }} | Telp: {{ $telepon }} | Email: {{ $email }}
        @if($website) | Website: {{ $website }} @endif
    </div>
</div>

{{-- JUDUL & NOMOR SURAT --}}
<div class="nomor-surat-container">
    <div class="judul-surat">Surat Pengantar Praktik Kerja Lapangan (PKL)</div>
    <p style="margin: 3px 0 0 0; font-size: 10.5pt;">Nomor: {{ $nomor_surat ?? '422/SMK-M2/PKL/' . date('Y') . '/001' }}</p>
</div>

{{-- ISI SURAT --}}
<p class="pembuka">Yang bertanda tangan di bawah ini, {{ $pimpinanJabatan }} {{ $namaSekolah }}, menerangkan bahwa:</p>

<table class="tabel-surat">
    <tr>
        <td class="label-kolom">Nama Siswa</td>
        <td class="titik-dua">:</td>
        <td class="isi-kolom">{{ strtoupper($pkl->siswa->nama_lengkap ?? $pkl->nama_siswa) }}</td>
    </tr>
    <tr>
        <td class="label-kolom">NIS</td>
        <td class="titik-dua">:</td>
        <td class="isi-kolom">{{ $pkl->siswa->nis ?? $pkl->nis ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label-kolom">Kelas / Jurusan</td>
        <td class="titik-dua">:</td>
        <td class="isi-kolom">{{ $pkl->siswa->kelas ?? $pkl->kelas ?? '-' }} / {{ $pkl->siswa->jurusan ?? $pkl->jurusan ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label-kolom">Tahun Ajaran</td>
        <td class="titik-dua">:</td>
        <td class="isi-kolom">{{ $pkl->tahun_ajaran ?? '-' }}</td>
    </tr>
</table>

<p class="pembuka">Akan melaksanakan Praktik Kerja Lapangan (PKL) pada:</p>

<table class="tabel-surat">
    <tr>
        <td class="label-kolom">Nama Mitra DUDI</td>
        <td class="titik-dua">:</td>
        <td class="isi-kolom">{{ $pkl->dudi->nama ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label-kolom">Alamat</td>
        <td class="titik-dua">:</td>
        <td class="isi-kolom">{{ $pkl->dudi->alamat ?? '-' }}</td>
    </tr>
    @if($pkl->dudi->kota ?? $pkl->dudi->provinsi ?? false)
    <tr>
        <td class="label-kolom">Kota / Provinsi</td>
        <td class="titik-dua">:</td>
        <td class="isi-kolom">{{ $pkl->dudi->kota ?? '-' }}@if($pkl->dudi->provinsi ?? false), {{ $pkl->dudi->provinsi }}@endif</td>
    </tr>
    @endif
    <tr>
        <td class="label-kolom">Bidang Usaha</td>
        <td class="titik-dua">:</td>
        <td class="isi-kolom">{{ $pkl->dudi->bidang_usaha ?? '-' }}</td>
    </tr>
    @if($pkl->dudi->nama_pic)
    <tr>
        <td class="label-kolom">PIC</td>
        <td class="titik-dua">:</td>
        <td class="isi-kolom">{{ $pkl->dudi->nama_pic }}@if($pkl->dudi->telepon) ({{ $pkl->dudi->telepon }})@endif</td>
    </tr>
    @endif
    <tr>
        <td class="label-kolom">Periode PKL</td>
        <td class="titik-dua">:</td>
        <td class="isi-kolom">
            {{ $pkl->tanggal_mulai ? \Carbon\Carbon::parse($pkl->tanggal_mulai)->translatedFormat('d F Y') : '-' }}
            s.d.
            {{ $pkl->tanggal_selesai ? \Carbon\Carbon::parse($pkl->tanggal_selesai)->translatedFormat('d F Y') : '-' }}
        </td>
    </tr>
</table>

<p class="penutup">Demikian surat pengantar ini dibuat untuk dipergunakan sebagaimana mestinya. Atas perhatian dan kerja samanya diucapkan terima kasih.</p>

{{-- TANDA TANGAN --}}
<table class="tabel-ttd">
    <tr>
        <td></td>
        <td style="text-align: left; padding-left: 90px;">
            <p style="margin: 0;">{{ $kota }}, {{ $tanggal_surat ?? \Carbon\Carbon::parse($pkl->created_at)->translatedFormat('d F Y') }}</p>
            <p style="margin: 0;">{{ $pimpinanJabatan }},</p>
            <div class="ttd-space"></div>
            <p style="margin: 0; font-weight: bold; text-decoration: underline;">{{ $pimpinanNama }}</p>
            <p style="margin: 2px 0 0 0;">{{ $pimpinanNip }}</p>
        </td>
    </tr>
</table>

<div class="footer">
    Dokumen ini dicetak dari Sistem Informasi Data DUDI &amp; PKL {{ $namaSekolah }} &mdash; Dicetak {{ date('l, d F Y H:i') }} WIB
</div>

<script>
    window.print();
</script>
</body>
</html>
