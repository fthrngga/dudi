<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $judul }}</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }

        @page { size: A4 landscape; margin: 15mm; }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9pt;
            color: #1e293b;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }

        .kop { text-align: center; margin-bottom: 0; padding-bottom: 8px; border-bottom: 2px solid #1A365D; }
        .kop table { width: 100%; border-collapse: collapse; }
        .kop .logo { width: 75px; vertical-align: middle; text-align: left; }
        .kop .logo img { width: 65px; height: 65px; }
        .kop .tengah { vertical-align: middle; text-align: center; }
        .kop h1 { margin: 2px 0; font-size: 14pt; font-weight: 700; color: #1A365D; text-transform: uppercase; letter-spacing: 0.5px; }
        .kop h2 { margin: 1px 0; font-size: 9pt; font-weight: 400; color: #475569; }
        .kop p { margin: 0; font-size: 7.5pt; color: #64748b; }

        .judul { text-align: center; margin: 18px 0 14px; }
        .judul h3 { margin: 0; font-size: 12pt; font-weight: 700; color: #1A365D; text-transform: uppercase; letter-spacing: 0.8px; }
        .judul p { margin: 3px 0 0; font-size: 8pt; color: #64748b; }

        .info-filter { text-align: center; font-size: 8pt; color: #64748b; margin-bottom: 14px; font-style: italic; }

        table.data { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 8pt; }
        table.data thead th {
            padding: 8px 6px;
            text-align: left;
            font-size: 7pt;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #fff;
            font-weight: 700;
            background-color: #1A365D;
        }
        table.data td { padding: 6px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        table.data tbody tr:nth-child(even) { background-color: #F7FAFC; }
        table.data tbody tr:hover { background-color: #edf2f7; }

        .rekapitulasi {
            margin-top: 16px;
            padding: 10px 14px;
            background-color: #EDF2F7;
            font-size: 8.5pt;
            color: #1e293b;
            line-height: 1.7;
        }
        .rekapitulasi strong { color: #1A365D; }

        .badge-status {
            display: inline-block;
            padding: 2px 10px;
            font-size: 7pt;
            font-weight: 600;
            border-radius: 4px;
        }
        .badge-aktif { background: #C6F6D5; color: #22543D; }
        .badge-nonaktif { background: #fef2f2; color: #991b1b; border: 1px solid #fca5a5; }

        .ttd { margin-top: 30px; }
        .ttd table { width: 100%; border-collapse: collapse; }
        .ttd table td { vertical-align: bottom; }
        .ttd .space { height: 60px; }
        .ttd .nama { font-weight: 700; margin-top: 4px; font-size: 10pt; color: #1A365D; }
        .ttd p { margin: 2px 0; font-size: 9pt; color: #475569; }
        .ttd .nip { font-size: 7.5pt; color: #718096; }

        .footer { text-align: center; margin-top: 25px; padding-top: 8px; border-top: 1px solid #cbd5e1; font-size: 6.5pt; color: #94a3b8; }

        .page-number { text-align: center; font-size: 7pt; color: #94a3b8; margin-top: 20px; }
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
</div>

<div class="judul">
    <h3>{{ $judul }}</h3>
    <p>Periode: {{ date('Y') }} — {{ $settings['tahun_ajaran'] ?? date('Y') }}/{{ date('Y')+1 }}</p>
</div>

@if($data->count() > 0)
<table class="data">
    <thead>
        <tr>
            <th style="width:25px;">No</th>
            <th>Nama Perusahaan</th>
            <th>Jenis</th>
            <th>Bidang Usaha</th>
            <th>Kota</th>
            <th>PIC</th>
            <th style="text-align:center;">Kuota</th>
            <th style="text-align:center;">Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $d)
        <tr>
            <td style="text-align:center;">{{ $loop->iteration }}</td>
            <td><strong>{{ $d->nama }}</strong></td>
            <td>{{ $d->jenis ?? '-' }}</td>
            <td>{{ $d->bidang_usaha ?? '-' }}</td>
            <td>{{ $d->kota ?? '-' }}</td>
            <td>{{ $d->nama_pic ?? '-' }}</td>
            <td style="text-align:center;">{{ $d->kuota_pkl }}</td>
            <td style="text-align:center;">
                <span class="badge-status badge-{{ $d->status === 'aktif' ? 'aktif' : 'nonaktif' }}">{{ ucfirst($d->status) }}</span>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="rekapitulasi">
    <strong>Rekapitulasi:</strong>
    Total mitra <strong>{{ $data->count() }}</strong> perusahaan
    &nbsp;|&nbsp; Aktif: <strong>{{ $data->where('status', 'aktif')->count() }}</strong>
    &nbsp;|&nbsp; Nonaktif: <strong>{{ $data->where('status', 'nonaktif')->count() }}</strong>
</div>
@else
<p style="text-align:center; color:#94a3b8; font-style:italic; padding:50px 0;">
    Tidak ada data mitra DUDI yang sesuai dengan kriteria yang dipilih.
</p>
@endif

<div class="ttd">
    <table>
        <tr>
            <td style="text-align:left; width:50%;"></td>
            <td style="text-align:center; width:50%;">
                <p>{{ $settings['kota_sekolah'] ?? 'Pekanbaru' }}, {{ date('d F Y') }}</p>
                <p>{{ $settings['pimpinan_jabatan'] ?? 'Kepala Sekolah' }},</p>
                <div class="space"></div>
                <p class="nama">{{ $settings['pimpinan_nama'] ?? '(_________________________)' }}</p>
                <p class="nip">{{ $settings['pimpinan_nip'] ?? 'NIP. ..........................' }}</p>
            </td>
        </tr>
    </table>
</div>

<div class="footer">
    <p>Dokumen ini dicetak dari Sistem Informasi Data DUDI &amp; PKL {{ $settings['nama_sekolah'] ?? 'SMK Muhammadiyah 2 Pekanbaru' }} &mdash; Dicetak {{ date('l, d F Y H:i') }} WIB</p>
</div>

<script>
    window.print();
</script>
</body>
</html>
