@extends('layouts.app')
@section('title', 'Ringkasan Sistem')

@push('styles')
<style>
    .icon-box { width: 52px; height: 52px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }
    .bg-soft-green { background-color: rgba(17, 153, 142, 0.1); color: #11998e; }
    .bg-soft-teal { background-color: rgba(56, 239, 125, 0.15); color: #1a4a3a; }
    .bg-soft-orange { background-color: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    .bg-soft-purple { background-color: rgba(102, 126, 234, 0.1); color: #667eea; }
    .bg-soft-pink { background-color: rgba(240, 147, 251, 0.12); color: #d63384; }
    .bg-soft-blue { background-color: rgba(59, 130, 246, 0.1); color: #3b82f6; }

    .stat-card { transition: all 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94); border: none; border-radius: 18px; box-shadow: 0 6px 20px rgba(0,0,0,0.05); background: linear-gradient(145deg, #11998e, #0d7a6e); }
    .stat-card:hover { transform: translateY(-8px) scale(1.02); box-shadow: 0 16px 35px rgba(17, 153, 142, 0.18); }
    .stat-card .stat-number { font-size: 2.2rem; font-weight: 800 !important; letter-spacing: -0.03em; }
    .stat-card .stat-label { font-size: 0.72rem; font-weight: 700; letter-spacing: 0.5px; }
    .stat-card .stat-desc { font-size: 0.7rem; }

    .timeline-tracker { position: relative; padding-left: 30px; }
    .timeline-tracker::before { content: ''; position: absolute; left: 10px; top: 8px; bottom: 8px; width: 2.5px; background: linear-gradient(180deg, #11998e, #38ef7d); border-radius: 10px; }
    .timeline-item { position: relative; padding-bottom: 24px; }
    .timeline-item:last-child { padding-bottom: 0; }
    .timeline-dot { position: absolute; left: -24px; top: 4px; width: 18px; height: 18px; border-radius: 50%; background: #11998e; border: 3px solid var(--body-bg, #f0f4f3); box-shadow: 0 0 0 3px rgba(17,153,142,0.2); display: flex; align-items: center; justify-content: center; font-size: 0.5rem; color: #fff; }
    .timeline-dot.completed { background: #38ef7d; box-shadow: 0 0 0 3px rgba(56,239,125,0.25); }
    .timeline-dot.pending { background: #e2e8f0; box-shadow: none; background: rgba(0,0,0,0.06); box-shadow: none; }

    .course-card { border: none; border-radius: 16px; transition: all 0.3s ease; }
    .course-card:hover { transform: translateY(-4px); box-shadow: 0 12px 28px rgba(0,0,0,0.06); }

    .quick-action { border: none; border-radius: 16px; padding: 20px 18px; background: rgba(255,255,255,0.8); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.9); transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94); cursor: pointer; text-decoration: none; display: flex; align-items: center; gap: 14px; box-shadow: 0 2px 12px rgba(0,0,0,0.02); }
    .quick-action:hover { transform: translateY(-6px); box-shadow: 0 12px 30px rgba(17,153,142,0.15); background: var(--card-bg, #fff); }
    .quick-action .qa-icon { width: 46px; height: 46px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0; transition: all 0.3s; }
    .quick-action:hover .qa-icon { transform: scale(1.1) rotate(-5deg); }
    .quick-action .qa-text h6 { font-size: 0.85rem; font-weight: 700; margin: 0; color: #0f172a; }
    .quick-action .qa-text small { font-size: 0.7rem; color: #94a3b8; }

    .progress-jurusan { height: 10px; border-radius: 10px; }
    .progress-jurusan .progress-bar { border-radius: 10px; transition: width 1.2s cubic-bezier(0.25, 0.46, 0.45, 0.94); }

    @keyframes countUp { from { opacity: 0.3; } to { opacity: 1; } }
    .stat-number { animation: countUp 0.6s ease-out; }
    .kategori-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 0.85rem; }
    .kategori-card { background: var(--card-bg, #fff); transition: all 0.25s ease; box-shadow: 0 2px 10px var(--card-shadow, rgba(0,0,0,0.02)); }
    .kategori-card:hover { transform: translateY(-3px); box-shadow: 0 8px 22px var(--card-hover-shadow, rgba(0,0,0,0.06)); }
    .action-pill { font-size: 0.7rem; font-weight: 700; padding: 5px 16px; border-radius: 30px; background: rgba(17,153,142,0.08); color: #11998e; border: 1px solid rgba(17,153,142,0.15); transition: all 0.25s ease; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; }
    .action-pill:hover { background: #11998e; color: #fff; border-color: #11998e; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(17,153,142,0.2); }
</style>
@endpush

@section('content')

<div class="scroll-reveal card border-0 mb-4" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); border-radius: 20px; box-shadow: 0 10px 25px rgba(17,153,142,0.15);">
    <div class="card-body p-4 d-flex align-items-center gap-4">
        <i class="fa-solid fa-laptop-code d-none d-md-block" style="font-size: 4.5rem; opacity: 0.2; color: #fff;"></i>
        <div>
            <span class="badge bg-white text-success fw-bold px-3 py-2 mb-2" style="border-radius: 30px;">Tahun Ajaran 2026/2027</span>
            <h3 class="fw-bold m-0 text-white" style="font-weight: 800 !important; letter-spacing: -0.03em;">Grup Kendali Sistem DUDI & PKL</h3>
            <p class="small m-0 mt-1" style="color: rgba(255,255,255,0.7);">{{ $settings['nama_sekolah'] ?? 'SMK Muhammadiyah 2 Pekanbaru' }} — Sistem Informasi Mitra DUDI & PKL.</p>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 1rem; align-items: stretch; width: 100%; margin-bottom: 1.5rem;" class="scroll-reveal">

    <div style="background:#148A74; color:white; padding:1rem; border-radius:16px; display:flex; align-items:center; justify-content:space-between; min-height:120px; box-shadow:0 1px 3px rgba(0,0,0,0.08); border:none;">
        <div style="display:flex; flex-direction:column; justify-content:space-between; height:100%; flex:1; min-width:0;">
            <div>
                <p style="font-size:11px; text-transform:uppercase; opacity:0.8; font-weight:600; letter-spacing:0.5px; margin:0;">TOTAL MITRA DUDI</p>
                <h3 style="font-size:1.5rem; font-weight:800; margin:4px 0 0; line-height:1.2;">{{ $totalDudi }}</h3>
            </div>
            <p style="font-size:10px; opacity:0.9; margin:8px 0 0;"><i class="fa fa-arrow-up" style="font-size:9px;"></i> Kategori Industri</p>
        </div>
        <div style="width:40px; height:40px; background:rgba(255,255,255,0.2); border-radius:50%; display:flex; align-items:center; justify-content:center; color:white; flex-shrink:0; margin-left:8px;"><i class="fa-solid fa-city" style="font-size:16px;"></i></div>
    </div>

    <div style="background:#148A74; color:white; padding:1rem; border-radius:16px; display:flex; align-items:center; justify-content:space-between; min-height:120px; box-shadow:0 1px 3px rgba(0,0,0,0.08); border:none;">
        <div style="display:flex; flex-direction:column; justify-content:space-between; height:100%; flex:1; min-width:0;">
            <div>
                <p style="font-size:11px; text-transform:uppercase; opacity:0.8; font-weight:600; letter-spacing:0.5px; margin:0;">KERJA SAMA / MOU AKTIF</p>
                <h3 style="font-size:1.5rem; font-weight:800; margin:4px 0 0; line-height:1.2;">{{ $totalMou }}</h3>
            </div>
            <p style="font-size:10px; opacity:0.9; margin:8px 0 0;"><i class="fa fa-plus-circle" style="font-size:9px;"></i> Total MoU terdaftar</p>
        </div>
        <div style="width:40px; height:40px; background:rgba(255,255,255,0.2); border-radius:50%; display:flex; align-items:center; justify-content:center; color:white; flex-shrink:0; margin-left:8px;"><i class="fa-solid fa-handshake" style="font-size:16px;"></i></div>
    </div>

    <div style="background:#148A74; color:white; padding:1rem; border-radius:16px; display:flex; align-items:center; justify-content:space-between; min-height:120px; box-shadow:0 1px 3px rgba(0,0,0,0.08); border:none;">
        <div style="display:flex; flex-direction:column; justify-content:space-between; height:100%; flex:1; min-width:0;">
            <div>
                <p style="font-size:11px; text-transform:uppercase; opacity:0.8; font-weight:600; letter-spacing:0.5px; margin:0;">MOU AKAN BERAKHIR</p>
                <h3 style="font-size:1.5rem; font-weight:800; margin:4px 0 0; line-height:1.2;">{{ $mouAkanBerakhir }}</h3>
            </div>
            <p style="font-size:10px; opacity:0.9; margin:8px 0 0;"><i class="fa fa-exclamation-triangle" style="font-size:9px;"></i> &lt; 30 Hari</p>
        </div>
        <div style="width:40px; height:40px; background:rgba(255,255,255,0.2); border-radius:50%; display:flex; align-items:center; justify-content:center; color:white; flex-shrink:0; margin-left:8px;"><i class="fa-solid fa-clock" style="font-size:16px;"></i></div>
    </div>

    <div style="background:#148A74; color:white; padding:1rem; border-radius:16px; display:flex; align-items:center; justify-content:space-between; min-height:120px; box-shadow:0 1px 3px rgba(0,0,0,0.08); border:none;">
        <div style="display:flex; flex-direction:column; justify-content:space-between; height:100%; flex:1; min-width:0;">
            <div>
                <p style="font-size:11px; text-transform:uppercase; opacity:0.8; font-weight:600; letter-spacing:0.5px; margin:0;">SISWA PKL TERTEMPATKAN</p>
                <h3 style="font-size:1.5rem; font-weight:800; margin:4px 0 0; line-height:1.2;">{{ $totalPkl }}</h3>
            </div>
            <p style="font-size:10px; opacity:0.9; margin:8px 0 0;"><i class="fa fa-check-circle" style="font-size:9px;"></i> Semua Jurusan</p>
        </div>
        <div style="width:40px; height:40px; background:rgba(255,255,255,0.2); border-radius:50%; display:flex; align-items:center; justify-content:center; color:white; flex-shrink:0; margin-left:8px;"><i class="fa-solid fa-graduation-cap" style="font-size:16px;"></i></div>
    </div>

    <div style="background:#148A74; color:white; padding:1rem; border-radius:16px; display:flex; align-items:center; justify-content:space-between; min-height:120px; box-shadow:0 1px 3px rgba(0,0,0,0.08); border:none;">
        <div style="display:flex; flex-direction:column; justify-content:space-between; height:100%; flex:1; min-width:0; padding-right:6px;">
            <div>
                <p style="font-size:11px; text-transform:uppercase; opacity:0.8; font-weight:600; letter-spacing:0.5px; margin:0;">DANA BEASISWA</p>
                <h3 style="font-size:1.2rem; font-weight:800; margin:4px 0 0; white-space:nowrap; letter-spacing:-0.02em; line-height:1.2;">Rp{{ number_format($totalDanaBeasiswa, 0, ',', '.') }}</h3>
            </div>
            <p style="font-size:10px; opacity:0.9; margin:8px 0 0;"><i class="fa fa-check-circle" style="font-size:9px;"></i> Dari Mitra DUDI</p>
        </div>
        <div style="width:40px; height:40px; background:rgba(255,255,255,0.2); border-radius:50%; display:flex; align-items:center; justify-content:center; color:white; flex-shrink:0; margin-left:8px;"><i class="fa-solid fa-money-bill-wave" style="font-size:16px;"></i></div>
    </div>

</div>

<div class="row g-4 mb-4 scroll-reveal">
    <div class="col-lg-5">
        <div class="card premium-card p-4 h-100">
            <h6 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-chart-pie me-2 text-success"></i>Distribusi Jenis DUDI</h6>
            <div style="position: relative; height:220px;"><canvas id="dudiPieChart"></canvas></div>
            <div class="mt-3 d-flex flex-wrap justify-content-center gap-2" id="pieLegend"></div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card premium-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold m-0 text-dark"><i class="fa-solid fa-file-signature me-2 text-success"></i>MoU Segera Berakhir</h6>
                <span class="badge bg-danger fw-bold">{{ $mouAkanBerakhir }} Perlu Perpanjangan</span>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle" style="font-size: 0.88rem;">
                    <thead class="table-light">
                        <tr><th class="fw-bold text-white small">Nama Mitra</th><th class="fw-bold text-white small">No. MoU</th><th class="fw-bold text-white small">Tgl Berakhir</th><th class="fw-bold text-white small">Sisa Waktu</th></tr>
                    </thead>
                    <tbody>
                        @forelse($mouSegeraBerakhir as $mou)
                        <tr>
                            <td class="fw-bold text-dark">{{ $mou->dudi->nama ?? '-' }}</td>
                            <td class="text-muted">{{ $mou->nomor_mou }}</td>
                            <td class="text-muted">{{ \Carbon\Carbon::parse($mou->tanggal_berakhir)->format('d-m-Y') }}</td>
                            <td><span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2">-{{ now()->diffInDays($mou->tanggal_berakhir) }} Hari</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 6v6l4 2"/><circle cx="12" cy="12" r="10"/></svg>
                            <div class="mt-2 small">Tidak ada MoU yang akan berakhir.</div>
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4 scroll-reveal">
    <div class="col-12">
        <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-bolt me-2 text-success"></i>Aksi Cepat</h6>
        <div class="row g-3">
            <div class="col-md-3 col-6">
                <a href="{{ route('dudi.create') }}" class="quick-action">
                    <div class="qa-icon bg-soft-green"><i class="fa-solid fa-building text-success"></i></div>
                    <div class="qa-text">
                        <h6>Tambah Mitra</h6>
                        <small>Registrasi DUDI baru</small>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="{{ route('mou.create') }}" class="quick-action">
                    <div class="qa-icon bg-soft-teal"><i class="fa-solid fa-file-contract" style="color:#1a4a3a;"></i></div>
                    <div class="qa-text">
                        <h6>Registrasi MoU</h6>
                        <small>Buat perjanjian baru</small>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="{{ route('pkl.create') }}" class="quick-action">
                    <div class="qa-icon bg-soft-pink"><i class="fa-solid fa-user-plus" style="color:#d63384;"></i></div>
                    <div class="qa-text">
                        <h6>Input Siswa PKL</h6>
                        <small>Penempatan baru</small>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="{{ route('laporan.index') }}" class="quick-action">
                    <div class="qa-icon bg-soft-orange"><i class="fa-solid fa-file-pdf" style="color:#f59e0b;"></i></div>
                    <div class="qa-text">
                        <h6>Export Laporan</h6>
                        <small>Cetak data sistem</small>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4 scroll-reveal">
    <div class="col-lg-5">
        <div class="card premium-card p-4 h-100">
            <div class="d-flex align-items-center mb-3">
                <div class="icon-box bg-soft-blue me-3" style="width: 42px; height: 42px; font-size: 1.1rem;"><i class="fa-solid fa-chart-simple" style="color:#3b82f6;"></i></div>
                <div>
                    <h6 class="fw-bold m-0 text-dark">Progres Penempatan per Jurusan</h6>
                    <small class="text-muted">Distribusi siswa PKL berdasarkan program keahlian</small>
                </div>
            </div>
                @php
                    $jurusanColors = [
                        'TKJ' => '#3b82f6',
                        'Farmasi' => '#11998e',
                        'AKL' => '#f59e0b',
                        'MPLB' => '#8b5cf6',
                        'BDP' => '#ec4899',
                        'RPL' => '#f97316',
                        'Kuliner' => '#ef4444',
                        'DKV' => '#06b6d4',
                    ];
                    $jurusanLabels = [
                        'TKJ' => 'Teknik Komputer & Jaringan',
                        'Farmasi' => 'Farmasi',
                        'AKL' => 'Akuntansi & Keuangan Lembaga',
                        'MPLB' => 'Manajemen Perkantoran dan Layanan Bisnis',
                        'BDP' => 'Bisnis Digital & Pemasaran',
                        'RPL' => 'Rekayasa Perangkat Lunak',
                        'Kuliner' => 'Kuliner',
                        'DKV' => 'Desain Komunikasi Visual',
                    ];
                    $maxVal = max(array_merge(array_values($jurusanData), [1]));
                @endphp
                <div class="mt-2">
                    @foreach($jurusanLabels as $key => $label)
                    @php
                        $count = $jurusanData[$key] ?? 0;
                        $pct = round(($count / $maxVal) * 100);
                    @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small fw-semibold text-dark">{{ $label }}</span>
                            <span class="small fw-bold" style="color: {{ $jurusanColors[$key] }};">{{ $count }} Siswa</span>
                        </div>
                        <div class="progress progress-jurusan" style="background: var(--progress-bg, #f1f5f9);">
                            <div class="progress-bar" style="width: {{ $pct }}%; background: {{ $jurusanColors[$key] }};" role="progressbar" aria-valuenow="{{ $count }}" aria-valuemin="0" aria-valuemax="{{ $maxVal }}"></div>
                        </div>
                    </div>
                    @endforeach
                    @if(array_sum($jurusanData) == 0)
                    <div class="text-center text-muted py-4">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a10 10 0 1 0 10 10"/><path d="M4.93 4.93A10 10 0 0 1 22 12"/><path d="M8 12h.01"/><path d="M16 12h.01"/></svg>
                        <div class="mt-2 small">Belum ada data penempatan PKL.</div>
                    </div>
                    @endif
                </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card premium-card p-4 h-100">
            <div class="d-flex align-items-center mb-3 flex-wrap gap-2">
                <div class="icon-box bg-soft-green me-3" style="width: 42px; height: 42px; font-size: 1.1rem;"><i class="fa-solid fa-building"></i></div>
                <div>
                    <h6 class="fw-bold m-0 text-dark">Mitra DUDI Terbaru</h6>
                    <small class="text-muted">{{ $totalDudi }} perusahaan mitra terdaftar</small>
                </div>
                <div class="ms-auto d-flex gap-2 align-items-center">
                    <select id="kategoriFilter" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" style="width: auto; padding: 5px 28px 5px 12px; font-size: 0.78rem; border-radius: 10px;" onchange="filterKategori()">
                        <option value="">Semua Kategori</option>
                        @foreach($dudiJenisList as $jenis)
                        <option value="{{ $jenis }}">{{ $jenis }}</option>
                        @endforeach
                    </select>
                    <a href="{{ route('dudi.index') }}" class="action-pill"><i class="fa-solid fa-arrow-right"></i> Lihat Semua</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle" style="font-size: 0.85rem;" id="mitraTable">
                    <thead class="table-light">
                        <tr>
                            <th class="fw-bold text-white small">Mitra</th>
                            <th class="fw-bold text-white small">Kontak</th>
                            <th class="fw-bold text-white small">Kategori</th>
                            <th class="fw-bold text-white small">Tgl Ditambahkan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentDudi as $dudi)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 36px; height: 36px; background: linear-gradient(135deg, #11998e, #38ef7d); font-size: 0.75rem; flex-shrink: 0;">{{ substr($dudi->nama, 0, 2) }}</div>
                                    <div>
                                        <span class="fw-bold text-dark d-block" style="font-size: 0.85rem;">{{ $dudi->nama }}</span>
                                        <small class="text-muted">{{ $dudi->bidang_usaha ?? '-' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <small class="d-block text-muted"><i class="fa fa-phone me-1" style="font-size: 0.65rem;"></i>{{ $dudi->telepon ?? '-' }}</small>
                                <small class="d-block text-muted"><i class="fa fa-envelope me-1" style="font-size: 0.65rem;"></i>{{ $dudi->email ?? '-' }}</small>
                            </td>
                            <td>
                                @php
                                    $j = $dudi->jenis ?? '';
                                    $badgeColor = match(true) {
                                        str_contains($j, 'BUMN') => 'success',
                                        str_contains($j, 'Swasta') => 'primary',
                                        str_contains($j, 'Firma') || str_contains($j, 'CV') => 'warning',
                                        str_contains($j, 'Pemerintah') || str_contains($j, 'Negeri') => 'secondary',
                                        default => 'info'
                                    };
                                @endphp
                                <span class="badge bg-{{ $badgeColor }} bg-opacity-10 text-{{ $badgeColor }} px-3 py-2" style="font-size: 0.7rem; font-weight: 600;">{{ $dudi->jenis ?? '-' }}</span>
                            </td>
                            <td><small class="text-muted">{{ $dudi->created_at->format('d-m-Y') }}</small></td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M7 7h10v2H7z"/><path d="M9 13h6"/><path d="M9 17h4"/></svg>
                            <div class="mt-2 small">Belum ada mitra DUDI.</div>
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4 scroll-reveal">
    <div class="col-md-6">
        <div class="card premium-card p-4 h-100">
            <div class="d-flex align-items-center mb-3">
                <div class="icon-box bg-soft-green me-3" style="width: 42px; height: 42px; font-size: 1.1rem;"><i class="fa-solid fa-book"></i></div>
                <div>
                    <h6 class="fw-bold m-0 text-dark">Penyelarasan Kurikulum</h6>
                    <small class="text-muted">Data penyelarasan kurikulum dengan mitra DUDI</small>
                </div>
                <a href="{{ route('kurikulum.index') }}" class="action-pill ms-auto"><i class="fa-solid fa-arrow-right"></i> Lihat</a>
            </div>
            <div class="row g-2 mb-3">
                <div class="col-6">
                    <div class="card course-card bg-light p-3 text-center h-100">
                        <div class="rounded-circle bg-soft-green mx-auto mb-2" style="width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-book-open text-success"></i></div>
                        <h6 class="fw-bold small m-0">Total Kegiatan</h6>
                        <span class="fw-bold" style="font-size: 1.6rem; color: #11998e;">{{ $totalKurikulum }}</span>
                        <small class="text-muted" style="font-size: 0.7rem;">Penyelarasan kurikulum</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card course-card bg-light p-3 text-center h-100">
                        <div class="rounded-circle bg-soft-purple mx-auto mb-2" style="width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-building text-primary"></i></div>
                        <h6 class="fw-bold small m-0">Mitra Terlibat</h6>
                        <span class="fw-bold" style="font-size: 1.6rem; color: #667eea;">{{ $totalMitraKurikulum }}</span>
                        <small class="text-muted" style="font-size: 0.7rem;">Perusahaan mitra</small>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle" style="font-size: 0.82rem;">
                    <thead class="table-light">
                        <tr>
                            <th class="fw-bold text-white small">Mitra</th>
                            <th class="fw-bold text-white small">Kegiatan</th>
                            <th class="fw-bold text-white small">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentKurikulum as $k)
                        <tr>
                            <td><span class="fw-bold small">{{ $k->dudi->nama ?? '-' }}</span></td>
                            <td><small class="text-muted">{{ $k->judul_kegiatan }}</small></td>
                            <td><small class="text-muted">{{ \Carbon\Carbon::parse($k->tanggal)->format('d-m-Y') }}</small></td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a10 10 0 1 0 10 10"/><path d="M4.93 4.93A10 10 0 0 1 22 12"/><path d="M8 12h.01"/><path d="M16 12h.01"/></svg>
                            <div class="mt-1 small">Belum ada data penyelarasan kurikulum.</div>
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card premium-card p-4 h-100">
            <div class="d-flex align-items-center mb-3">
                <div class="icon-box bg-soft-pink me-3" style="width: 42px; height: 42px; font-size: 1.1rem;"><i class="fa-solid fa-chalkboard-user"></i></div>
                <div>
                    <h6 class="fw-bold m-0 text-dark">Pelaksanaan Pembelajaran</h6>
                    <small class="text-muted">Program teaching factory & industri</small>
                </div>
                <a href="{{ route('pembelajaran.index') }}" class="action-pill ms-auto"><i class="fa-solid fa-arrow-right"></i> Lihat</a>
            </div>
            <div class="row g-2">
                <div class="col-6">
                    <div class="card course-card bg-light p-3 text-center h-100">
                        <div class="rounded-circle bg-soft-green mx-auto mb-2" style="width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-book-open text-success"></i></div>
                        <h6 class="fw-bold small m-0">Total Kegiatan</h6>
                        <span class="fw-bold" style="font-size: 1.6rem; color: #11998e;">{{ $totalPembelajaran }}</span>
                        <small class="text-muted" style="font-size: 0.7rem;">Kegiatan pembelajaran</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card course-card bg-light p-3 text-center h-100">
                        <div class="rounded-circle bg-soft-orange mx-auto mb-2" style="width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-clock text-warning"></i></div>
                        <h6 class="fw-bold small m-0">Jam Pelajaran</h6>
                        <span class="fw-bold" style="font-size: 1.6rem; color: #f59e0b;">{{ $totalJamPelajaran }}</span>
                        <small class="text-muted" style="font-size: 0.7rem;">Total JP diajarkan</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card course-card bg-light p-3 text-center h-100">
                        <div class="rounded-circle bg-soft-purple mx-auto mb-2" style="width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-user-tie text-primary"></i></div>
                        <h6 class="fw-bold small m-0">Instruktur</h6>
                        <span class="fw-bold" style="font-size: 1.6rem; color: #667eea;">{{ $totalInstruktur }}</span>
                        <small class="text-muted" style="font-size: 0.7rem;">Dari mitra DUDI</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card course-card bg-light p-3 text-center h-100">
                        <div class="rounded-circle bg-soft-teal mx-auto mb-2" style="width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-building text-info"></i></div>
                        <h6 class="fw-bold small m-0">Mitra Terlibat</h6>
                        <span class="fw-bold" style="font-size: 1.6rem; color: #1a4a3a;">{{ $totalMitraPembelajaran }}</span>
                        <small class="text-muted" style="font-size: 0.7rem;">Perusahaan mitra</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row g-4 mb-4 scroll-reveal">
    <div class="col-12">
        <div class="card premium-card p-4">
            <div class="d-flex align-items-center mb-3">
                <div class="icon-box bg-soft-purple me-3" style="width: 42px; height: 42px; font-size: 1.1rem;"><i class="fa-solid fa-chart-simple"></i></div>
                <div>
                    <h6 class="fw-bold m-0 text-dark">Statistik Kategori Kerja Sama</h6>
                    <small class="text-muted">Distribusi kerjasama berdasarkan kategori</small>
                </div>
                <a href="{{ route('kategori-kerjasama.index') }}" class="action-pill ms-auto"><i class="fa-regular fa-pen-to-square"></i> Kelola</a>
            </div>
            <div class="kategori-grid">
                @foreach($kategoriStats as $k)
                @php
                    $colors = ['#11998e','#38ef7d','#667eea','#f59e0b','#dc2626','#3b82f6'];
                    $bgColors = ['rgba(17,153,142,0.08)','rgba(56,239,125,0.1)','rgba(102,126,234,0.08)','rgba(245,158,11,0.08)','rgba(220,38,38,0.07)','rgba(59,130,246,0.08)'];
                    $bgColor = $colors[$loop->index % count($colors)];
                    $bgTint = $bgColors[$loop->index % count($bgColors)];
                @endphp
                <div class="card kategori-card border-0 p-3" style="background: {{ $bgTint }}; border-left: 4px solid {{ $bgColor }}; border-radius: 12px;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold m-0" style="font-size: 0.8rem; color: {{ $bgColor }};">{{ $k->nama }}</h6>
                        <span class="fw-bold" style="font-size: 1.1rem; color: {{ $bgColor }};">{{ $k->mous_count + $k->kurikulums_count + $k->pembelajarans_count }}</span>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        <span class="badge d-inline-flex align-items-center gap-1 px-2 py-1" style="font-size: 0.65rem; background: {{ $bgColor }}33; color: {{ $bgColor }}; border-radius: 8px;">
                            <i class="fa-regular fa-file-lines" style="font-size: 0.55rem;"></i> MoU {{ $k->mous_count }}
                        </span>
                        <span class="badge d-inline-flex align-items-center gap-1 px-2 py-1" style="font-size: 0.65rem; background: {{ $bgColor }}22; color: {{ $bgColor }}; border-radius: 8px;">
                            <i class="fa-regular fa-bookmark" style="font-size: 0.55rem;"></i> Kurikulum {{ $k->kurikulums_count }}
                        </span>
                        <span class="badge d-inline-flex align-items-center gap-1 px-2 py-1" style="font-size: 0.65rem; background: {{ $bgColor }}44; color: {{ $bgColor }}; border-radius: 8px;">
                            <i class="fa-regular fa-clock" style="font-size: 0.55rem;"></i> Pembelajaran {{ $k->pembelajarans_count }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
<div class="row g-4 mb-4 scroll-reveal">
    <div class="col-12">
        <div class="card premium-card p-4">
            <div class="d-flex align-items-center mb-3">
                <div class="icon-box bg-soft-orange me-3" style="width: 42px; height: 42px; font-size: 1.1rem;"><i class="fa-solid fa-clock-rotate-left"></i></div>
                <div>
                    <h6 class="fw-bold m-0 text-dark">Aktivitas Sistem Terbaru</h6>
                    <small class="text-muted">Log aktivitas pengguna dalam sistem</small>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle" style="font-size: 0.82rem;">
                    <thead class="table-light">
                        <tr>
                            <th class="fw-bold text-white small">Waktu</th>
                            <th class="fw-bold text-white small">Pengguna</th>
                            <th class="fw-bold text-white small">Aksi</th>
                            <th class="fw-bold text-white small">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentActivities as $log)
                        <tr>
                            <td><small class="text-muted">{{ $log->created_at->diffForHumans() }}</small></td>
                            <td><span class="fw-bold small">{{ $log->user->name ?? 'Sistem' }}</span></td>
                            <td>
                                @php
                                    $badgeLog = ['create' => 'success', 'update' => 'primary', 'delete' => 'danger'];
                                    $logColor = $badgeLog[$log->action] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $logColor }} bg-opacity-10 text-{{ $logColor }} px-3 py-1" style="font-size: 0.65rem;">{{ ucfirst($log->action) }}</span>
                            </td>
                            <td><small class="text-muted">{{ $log->description }}</small></td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <div class="mt-2 small">Belum ada aktivitas tercatat.</div>
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const pieLabels = @json(array_keys($dudiPerJenis));
    const pieData = @json(array_values($dudiPerJenis));
    const palette = ['#28a745', '#ffc107', '#17a2b8', '#dc3545', '#6f42c1', '#fd7e14', '#20c997', '#e83e8c', '#007bff', '#6610f2'];
    const pieColors = pieLabels.map((_, i) => palette[i % palette.length]);

    function animateCounter(el) {
        const target = parseInt(el.getAttribute('data-count'));
        if (isNaN(target) || target === 0) { el.textContent = '0'; return; }
        const duration = Math.min(1200, 300 + target * 8);
        const start = performance.now();
        function step(now) {
            const pct = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - pct, 3);
            el.textContent = Math.round(eased * target);
            if (pct < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    }

    document.addEventListener('DOMContentLoaded', function () {
        try {
            Object.keys(localStorage).forEach(function(k) {
                if (k.startsWith('mou_expiry_dismissed_')) {
                    const storedCount = parseInt(k.replace('mou_expiry_dismissed_', ''));
                    if (!isNaN(storedCount) && storedCount !== {{ $mouAkanBerakhir }}) {
                        localStorage.removeItem(k);
                    }
                }
            });
        } catch(e) {}
        const chart = new Chart(document.getElementById('dudiPieChart').getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: pieLabels,
                datasets: [{ data: pieData, backgroundColor: pieColors, borderWidth: 2, borderColor: '#fff' }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: function(ctx) { return ctx.label + ': ' + ctx.parsed + ' mitra'; } } }
                },
                cutout: '65%'
            }
        });

        // Generate custom legend
        const legendEl = document.getElementById('pieLegend');
        pieLabels.forEach((label, i) => {
            const total = pieData.reduce((a, b) => a + b, 0);
            const pct = total > 0 ? ((pieData[i] / total) * 100).toFixed(1) : 0;
            const item = document.createElement('div');
            item.className = 'd-inline-flex align-items-center gap-1 px-2 py-1 rounded small';
            item.style.cssText = 'background:' + pieColors[i] + '18; font-size:0.72rem;';
            item.innerHTML = '<span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:' + pieColors[i] + ';flex-shrink:0;"></span> '
                + '<span class="fw-semibold text-dark">' + label + '</span> '
                + '<span class="fw-bold" style="color:' + pieColors[i] + ';">' + pieData[i] + ' (' + pct + '%)</span>';
            legendEl.appendChild(item);
        });

        document.querySelectorAll('.stat-number[data-count]').forEach(animateCounter);

        @if($mouAkanBerakhir > 0)
        const mouCount = {{ $mouAkanBerakhir }};
        const seenKey = 'mou_expiry_dismissed_' + mouCount;
        if (!localStorage.getItem(seenKey)) {
            setTimeout(function() {
                Swal.fire({
                    html: `
                        <div style="text-align:center;">
                            <div style="width:70px;height:70px;border-radius:50%;background:linear-gradient(135deg,#f59e0b,#dc2626);display:flex;align-items:center;justify-content:center;margin:-8px auto 16px;box-shadow:0 8px 24px rgba(220,38,38,0.25);">
                                <i class="fa-solid fa-bell" style="font-size:1.8rem;color:#fff;"></i>
                            </div>
                            <h5 style="font-weight:800;color:#0f172a;margin:0 0 4px;letter-spacing:-0.02em;">MoU Akan Berakhir! ⏳</h5>
                            <p style="color:#64748b;font-size:0.9rem;margin:0 0 16px;line-height:1.5;">
                                Terdapat <strong style="color:#dc2626;">${mouCount} MoU</strong> yang akan segera berakhir.
                                Segera lakukan perpanjangan agar kerja sama tetap berjalan lancar.
                            </p>
                            <div style="background:#fef2f2;border-radius:12px;padding:10px 14px;margin-bottom:18px;display:flex;align-items:center;gap:10px;justify-content:center;">
                                <i class="fa-regular fa-clock" style="color:#dc2626;"></i>
                                <span style="font-size:0.8rem;color:#7f1d1d;font-weight:500;">Sisa waktu kurang dari 30 hari</span>
                            </div>
                        </div>
                    `,
                    showConfirmButton: true,
                    confirmButtonText: '<i class="fa-regular fa-eye me-1"></i> Lihat MoU',
                    confirmButtonColor: '#11998e',
                    showCancelButton: true,
                    cancelButtonText: '<i class="fa-regular fa-circle-check me-1"></i> Sudah lihat',
                    cancelButtonColor: '#e2e8f0',
                    reverseButtons: true,
                    customClass: {
                        popup: 'rounded-4',
                        confirmButton: 'rounded-pill px-4 fw-bold border-0',
                        cancelButton: 'rounded-pill px-4 fw-bold text-dark border-0',
                    },
                    buttonsStyling: false,
                    background: 'rgba(255,255,255,0.98)',
                    backdrop: 'rgba(0,0,0,0.2)',
                    allowOutsideClick: false,
                    didOpen: () => {
                        const cancelBtn = Swal.getCancelButton();
                        if (cancelBtn) {
                            cancelBtn.style.cssText = 'background:#f1f5f9;color:#334155;font-weight:600;padding:10px 22px;';
                        }
                        const confirmBtn = Swal.getConfirmButton();
                        if (confirmBtn) {
                            confirmBtn.style.cssText = 'background:linear-gradient(135deg,#11998e,#1a4a3a);color:#fff;font-weight:600;padding:10px 22px;';
                        }
                    }
                }).then(function(result) {
                    if (result.isConfirmed) {
                        window.location.href = '{{ route("mou.index") }}';
                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                        localStorage.setItem(seenKey, '1');
                        Swal.fire({
                            icon: 'success',
                            title: 'Dimengerti!',
                            text: 'Peringatan tidak akan muncul lagi. Kami akan kirim pengingat jika ada perubahan.',
                            timer: 2000,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end',
                            background: 'rgba(255,255,255,0.95)',
                            color: '#0f172a',
                            iconColor: '#11998e'
                        });
                    }
                });
            }, 1200);
        }
        @endif
    });

    function filterKategori() {
        const filter = document.getElementById('kategoriFilter').value.toLowerCase();
        const rows = document.querySelectorAll('#mitraTable tbody tr');
        rows.forEach(function(row) {
            const kategori = (row.querySelector('td:nth-child(3) .badge')?.textContent || '').toLowerCase().trim();
            row.style.display = !filter || kategori === filter ? '' : 'none';
        });
    }
</script>
@endpush