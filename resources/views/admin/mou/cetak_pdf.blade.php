<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Data MoU</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10pt; color: #1e293b; line-height: 1.5; }
        table { width: 100%; border-collapse: collapse; font-size: 8pt; }
        th { background: #0f2e24; color: white; padding: 6px 4px; text-align: left; font-size: 7pt; text-transform: uppercase; }
        td { padding: 5px 4px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        th:first-child, td:first-child { text-align: center; }
        .judul { text-align: center; margin-bottom: 16px; }
        .judul h3 { margin: 0; font-size: 14pt; }
        .footer { text-align: center; margin-top: 20px; font-size: 7pt; color: #94a3b8; }
        .badge { display: inline-block; padding: 2px 6px; font-size: 6.5pt; font-weight: 600; border-radius: 2px; }
        .bg-success { background: #dcfce7; color: #166534; }
        .bg-warning { background: #fef3c7; color: #92400e; }
        .bg-danger { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <div class="judul">
        <h3>Daftar Data MoU</h3>
        <p>Tanggal Cetak: {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:20px;">No</th>
                <th>Nomor MoU</th>
                <th>Mitra DUDI</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Berakhir</th>
                <th style="text-align:center;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataMou as $m)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><strong>{{ $m->nomor_mou }}</strong></td>
                <td>{{ $m->dudi->nama ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($m->tanggal_mulai)->format('d/m/Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($m->tanggal_berakhir)->format('d/m/Y') }}</td>
                <td style="text-align:center;">
                    @php
                        $badge = 'bg-success';
                        if ($m->status_mou == 'Akan Berakhir') $badge = 'bg-warning';
                        if ($m->status_mou == 'Berakhir') $badge = 'bg-danger';
                    @endphp
                    <span class="badge {{ $badge }}">{{ $m->status_mou }}</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center; color:#94a3b8; padding:30px;">Tidak ada data MoU.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak dari Sistem Informasi Data DUDI &amp; PKL &mdash; {{ date('d-m-Y H:i') }}
    </div>
</body>
</html>
