<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil DUDI - {{ $dudi->nama }}</title>
    <style>
        @page { margin: 30mm 25mm 25mm; }
        body { font-family: 'DejaVu Serif', 'DejaVu Sans', serif; font-size: 10pt; color: #1e293b; line-height: 1.6; }

        .kop { text-align: center; margin-bottom: 0; }
        .kop table { width: 100%; border-collapse: collapse; }
        .kop .logo { width: 75px; vertical-align: middle; text-align: left; }
        .kop .logo img { width: 65px; height: 65px; }
        .kop .tengah { vertical-align: middle; text-align: center; }
        .kop h1 { margin: 2px 0; font-size: 14pt; font-weight: 700; color: #0f172a; text-transform: uppercase; letter-spacing: 0.5px; }
        .kop h2 { margin: 1px 0; font-size: 9pt; font-weight: 400; color: #475569; }
        .kop p { margin: 0; font-size: 7.5pt; color: #64748b; }
        .kop .garis { border: none; border-top: 2.5px solid #0f172a; margin: 6px 0 2px; }
        .kop .garis2 { border: none; border-top: 1px solid #475569; margin: 0 0 16px; }

        .judul { text-align: center; margin: 20px 0 18px; }
        .judul h3 { margin: 0; font-size: 12pt; font-weight: 700; color: #0f172a; text-transform: uppercase; letter-spacing: 0.8px; }
        .judul p { margin: 3px 0 0; font-size: 8pt; color: #64748b; }

        .section { margin-bottom: 16px; }
        .section-title { font-size: 9.5pt; font-weight: 700; color: #0f172a; border-bottom: 1.5px solid #0f172a; padding-bottom: 3px; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }

        .info { width: 100%; border-collapse: collapse; }
        .info td { padding: 3px 5px; font-size: 9pt; vertical-align: top; }
        .info .label { width: 30%; font-weight: 600; color: #475569; }
        .info .sep { width: 2%; text-align: center; color: #94a3b8; }
        .info .value { width: 68%; }

        p.desc { text-align: justify; margin: 0; font-size: 9pt; }

        .skil { display: inline-block; padding: 2px 8px; background: #f8fafc; border: 1px solid #e2e8f0; font-size: 7.5pt; margin: 1px 2px; border-radius: 2px; }

        .stat-table { width: 100%; border-collapse: collapse; margin: 8px 0; }
        .stat-table td { text-align: center; border: 1px solid #e2e8f0; padding: 10px; width: 33%; }
        .stat-table .angka { font-size: 16pt; font-weight: 700; color: #0f172a; }
        .stat-table .lbl { font-size: 6.5pt; text-transform: uppercase; color: #64748b; letter-spacing: 0.3px; display: block; margin-top: 2px; }

        table.pkl { width: 100%; border-collapse: collapse; margin-top: 6px; font-size: 8pt; }
        table.pkl thead { border-top: 1.5px solid #0f172a; border-bottom: 1.5px solid #0f172a; }
        table.pkl th { padding: 6px 5px; text-align: left; font-size: 7pt; text-transform: uppercase; letter-spacing: 0.5px; color: #0f172a; font-weight: 700; }
        table.pkl td { padding: 5px; border-bottom: 1px solid #e2e8f0; }

        .ttd { text-align: right; margin-top: 35px; padding-top: 10px; }
        .ttd div { display: inline-block; text-align: center; width: 280px; }
        .ttd .space { height: 65px; }
        .ttd .nama { font-weight: 700; margin-top: 4px; font-size: 10pt; color: #0f172a; }
        .ttd p { margin: 2px 0; font-size: 9pt; color: #475569; }

        .footer { text-align: center; margin-top: 30px; padding-top: 10px; border-top: 1px solid #cbd5e1; font-size: 6.5pt; color: #94a3b8; }
    </style>
</head>
<body>
@php $settings = $settings ?? \App\Models\Setting::allSettings(); @endphp

<div class="kop">
    <table>
        <tr>
            <td class="logo">
                @if(!empty($settings['logo_sekolah']) && file_exists(public_path('storage/' . $settings['logo_sekolah'])))
                <img src="{{ public_path('storage/' . $settings['logo_sekolah']) }}">
                @elseif(file_exists(public_path('images/logo-smk.png')))
                <img src="{{ public_path('images/logo-smk.png') }}">
                @endif
            </td>
            <td class="tengah">
                <h1>{{ $settings['nama_sekolah'] ?? 'SMK Muhammadiyah 2 Pekanbaru' }}</h1>
                <h2>{{ $settings['sub_judul_kop'] ?? 'TERAKREDITASI A — BAN-S/M' }}</h2>
                <p>{{ $settings['alamat_sekolah'] ?? 'Jalan KH. Ahmad Dahlan No. 10, Pekanbaru, Riau 28156' }}</p>
                <p>Telp: {{ $settings['telepon_sekolah'] ?? '(0761) 12345' }} | Email: {{ $settings['email_sekolah'] ?? 'smkmuh2pbu@sch.id' }}</p>
            </td>
            <td style="width:75px;"></td>
        </tr>
    </table>
    <hr class="garis">
    <hr class="garis2">
</div>

<div class="judul">
    <h3>Profil Mitra DUDI</h3>
    <p>Dicetak {{ date('l, d F Y') }}</p>
</div>

<div class="section">
    <div class="section-title">Informasi Perusahaan</div>
    <table class="info">
        <tr><td class="label">Nama Perusahaan</td><td class="sep">:</td><td class="value"><strong>{{ $dudi->nama }}</strong></td></tr>
        <tr><td class="label">Jenis Perusahaan</td><td class="sep">:</td><td class="value">{{ $dudi->jenis ?? '-' }}</td></tr>
        <tr><td class="label">Bidang Usaha</td><td class="sep">:</td><td class="value">{{ $dudi->bidang_usaha ?? '-' }}</td></tr>
        <tr><td class="label">Website</td><td class="sep">:</td><td class="value">{{ $dudi->website ?? '-' }}</td></tr>
        <tr><td class="label">Status</td><td class="sep">:</td><td class="value">{{ ucfirst($dudi->status) }}</td></tr>
    </table>
</div>

<div class="section">
    <div class="section-title">Alamat</div>
    <table class="info">
        <tr><td class="label">Alamat Lengkap</td><td class="sep">:</td><td class="value">{{ $dudi->alamat ?? '-' }}{{ $dudi->kota ? ', ' . $dudi->kota : '' }}{{ $dudi->provinsi ? ', ' . $dudi->provinsi : '' }}</td></tr>
    </table>
</div>

<div class="section">
    <div class="section-title">Kontak Person (PIC)</div>
    <table class="info">
        <tr><td class="label">Nama PIC</td><td class="sep">:</td><td class="value">{{ $dudi->nama_pic ?? '-' }}</td></tr>
        <tr><td class="label">No. WhatsApp</td><td class="sep">:</td><td class="value">{{ $dudi->whatsapp_pic ?? '-' }}</td></tr>
        <tr><td class="label">Telepon</td><td class="sep">:</td><td class="value">{{ $dudi->telepon ?? '-' }}</td></tr>
        <tr><td class="label">Email</td><td class="sep">:</td><td class="value">{{ $dudi->email ?? '-' }}</td></tr>
    </table>
</div>

@if($dudi->deskripsi)
<div class="section">
    <div class="section-title">Deskripsi Perusahaan</div>
    <p class="desc">{{ $dudi->deskripsi }}</p>
</div>
@endif

@if($dudi->keahlian_dibutuhkan)
<div class="section">
    <div class="section-title">Keahlian yang Dibutuhkan</div>
    <p>@foreach(explode(',', $dudi->keahlian_dibutuhkan) as $skill)<span class="skil">{{ trim($skill) }}</span> @endforeach</p>
</div>
@endif

<div class="section">
    <div class="section-title">Kapasitas PKL</div>
    <table class="stat-table">
        <tr>
            <td><div class="angka">{{ $dudi->kuota_pkl }}</div><span class="lbl">Kuota Tersedia</span></td>
            <td><div class="angka">{{ $totalPkl }}</div><span class="lbl">Sudah Terpakai</span></td>
            <td><div class="angka">{{ max($sisaKuota, 0) }}</div><span class="lbl">Sisa Kuota</span></td>
        </tr>
    </table>
</div>

<div class="section">
    <div class="section-title">Histori Penempatan PKL</div>
    @if($dudi->pkls->count() > 0)
    <table class="pkl">
        <thead>
            <tr>
                <th style="width:25px;">No</th>
                <th>Nama Siswa</th>
                <th>NIS</th>
                <th>Jurusan</th>
                <th>Periode</th>
                <th style="text-align:center;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dudi->pkls as $pkl)
            <tr>
                <td style="text-align:center;">{{ $loop->iteration }}</td>
                <td><strong>{{ $pkl->nama_siswa }}</strong></td>
                <td>{{ $pkl->nis ?? '-' }}</td>
                <td>{{ $pkl->jurusan ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($pkl->tanggal_mulai)->format('d/m/Y') }} – {{ \Carbon\Carbon::parse($pkl->tanggal_selesai)->format('d/m/Y') }}</td>
                <td style="text-align:center;">{{ ucfirst($pkl->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p style="color:#94a3b8; font-style:italic;">Belum ada data penempatan PKL.</p>
    @endif
</div>

<div class="ttd">
    <div>
        <p>{{ $settings['kota_sekolah'] ?? 'Pekanbaru' }}, {{ date('d F Y') }}</p>
        <p>{{ $settings['pimpinan_jabatan'] ?? 'Waka Humas / Kepala Sekolah' }},</p>
        <div class="space"></div>
        <p class="nama">{{ $settings['pimpinan_nama'] ?? '(_________________________)' }}</p>
        <p style="font-size:7.5pt;">{{ $settings['pimpinan_nip'] ?? 'NIP. ..........................' }}</p>
    </div>
</div>

<div class="footer">
    <p>Dokumen ini dicetak dari Sistem Informasi Data DUDI &amp; PKL {{ $settings['nama_sekolah'] ?? 'SMK Muhammadiyah 2 Pekanbaru' }} &mdash; Dicetak {{ date('l, d F Y H:i') }} WIB</p>
</div>

</body>
</html>