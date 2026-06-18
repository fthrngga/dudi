<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $judul }}</title>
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

        .judul { text-align: center; margin: 20px 0 16px; }
        .judul h3 { margin: 0; font-size: 12pt; font-weight: 700; color: #0f172a; text-transform: uppercase; letter-spacing: 0.8px; }
        .judul p { margin: 3px 0 0; font-size: 8pt; color: #64748b; }

        .section { margin-bottom: 20px; }
        .section-title { font-size: 9.5pt; font-weight: 700; color: #0f172a; border-bottom: 1.5px solid #0f172a; padding-bottom: 3px; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px; }

        .stat-grid { width: 100%; border-collapse: collapse; }
        .stat-grid td { text-align: center; border: 1px solid #e2e8f0; padding: 12px 8px; width: 25%; }
        .stat-grid .angka { font-size: 18pt; font-weight: 700; color: #0f172a; }
        .stat-grid .lbl { font-size: 6.5pt; text-transform: uppercase; color: #64748b; letter-spacing: 0.5px; display: block; margin-top: 2px; }

        table.data { width: 100%; border-collapse: collapse; margin-top: 6px; font-size: 8pt; }
        table.data thead { border-top: 1.5px solid #0f172a; border-bottom: 1.5px solid #0f172a; }
        table.data th { padding: 7px 5px; text-align: left; font-size: 7pt; text-transform: uppercase; letter-spacing: 0.5px; color: #0f172a; font-weight: 700; }
        table.data td { padding: 5px; border-bottom: 1px solid #e2e8f0; }
        table.data .pct { text-align: right; font-weight: 600; }

        .ttd { text-align: right; margin-top: 40px; padding-top: 10px; }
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
    <h3>{{ $judul }}</h3>
    <p>Periode: {{ date('Y') }} — {{ $settings['tahun_ajaran'] ?? date('Y') }}/{{ date('Y')+1 }}</p>
</div>

<div class="section">
    <div class="section-title">Statistik Utama</div>
    <table class="stat-grid">
        <tr>
            <td><div class="angka">{{ $totalDudi }}</div><span class="lbl">Total Mitra DUDI</span></td>
            <td><div class="angka">{{ $totalDudiAktif }}</div><span class="lbl">Mitra Aktif</span></td>
            <td><div class="angka">{{ $totalMou }}</div><span class="lbl">Total MoU</span></td>
            <td><div class="angka">{{ $totalSiswa }}</div><span class="lbl">Siswa PKL</span></td>
        </tr>
        <tr>
            <td><div class="angka">{{ $totalPkl }}</div><span class="lbl">Total Penempatan</span></td>
            <td><div class="angka">{{ $totalPklAktif }}</div><span class="lbl">PKL Aktif</span></td>
            <td><div class="angka">{{ $totalDudi - $totalDudiAktif }}</div><span class="lbl">Mitra Nonaktif</span></td>
            <td><div class="angka">{{ $totalPkl - $totalPklAktif }}</div><span class="lbl">PKL Selesai</span></td>
        </tr>
    </table>
</div>

<div class="section">
    <div class="section-title">Sebaran Jurusan Siswa PKL</div>
    @if($jurusanDist->count() > 0)
    <table class="data">
        <thead>
            <tr>
                <th style="width:25px;">No</th>
                <th>Jurusan</th>
                <th style="text-align:center; width:100px;">Jumlah Siswa</th>
                <th style="text-align:center; width:80px;">Persentase</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jurusanDist as $j)
            <tr>
                <td style="text-align:center;">{{ $loop->iteration }}</td>
                <td><strong>{{ $j->jurusan }}</strong></td>
                <td style="text-align:center;">{{ $j->total }}</td>
                @php $pct = $totalSiswa > 0 ? round(($j->total / $totalSiswa) * 100, 1) : 0; @endphp
                <td class="pct">{{ $pct }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p style="color:#94a3b8; font-style:italic;">Belum ada data jurusan.</p>
    @endif
</div>

<div class="section">
    <div class="section-title">Sebaran Jenis Perusahaan Mitra DUDI</div>
    @if($jenisDist->count() > 0)
    <table class="data">
        <thead>
            <tr>
                <th style="width:25px;">No</th>
                <th>Jenis Perusahaan</th>
                <th style="text-align:center; width:100px;">Jumlah</th>
                <th style="text-align:center; width:80px;">Persentase</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jenisDist as $j)
            <tr>
                <td style="text-align:center;">{{ $loop->iteration }}</td>
                <td><strong>{{ $j->jenis }}</strong></td>
                <td style="text-align:center;">{{ $j->total }}</td>
                @php $pct = $totalDudi > 0 ? round(($j->total / $totalDudi) * 100, 1) : 0; @endphp
                <td class="pct">{{ $pct }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p style="color:#94a3b8; font-style:italic;">Belum ada data jenis perusahaan.</p>
    @endif
</div>

<div class="ttd">
    <div>
        <p>{{ $settings['kota_sekolah'] ?? 'Pekanbaru' }}, {{ date('d F Y') }}</p>
        <p>{{ $settings['pimpinan_jabatan'] ?? 'Kepala Sekolah' }},</p>
        <div class="space"></div>
        <p class="nama">{{ $settings['pimpinan_nama'] ?? '(_________________________)' }}</p>
        <p style="font-size:7.5pt;">{{ $settings['pimpinan_nip'] ?? 'NIP. ..........................' }}</p>
    </div>
</div>

<div class="footer">
    <p>Dokumen ini dicetak dari Sistem Informasi Data DUDI &amp; PKL {{ $settings['nama_sekolah'] ?? 'SMK Muhammadiyah 2 Pekanbaru' }} &mdash; Dicetak {{ date('l, d F Y H:i') }} WIB</p>
</div>

<script>
    window.print();
</script>
</body>
</html>