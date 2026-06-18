@extends('layouts.app')
@section('title', 'Data Mitra DUDI')

@push('styles')
<style>
.dash-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid rgba(0,0,0,0.04);
    box-shadow: 0 2px 12px rgba(0,0,0,0.03);
    padding: 20px 20px 18px;
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
    position: relative;
    overflow: hidden;
}
.dash-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(17,153,142,0.08);
}
.dash-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #11998e, #38ef7d);
    z-index: 1;
}
.dash-card-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 10px;
}
.dash-card-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
    flex-shrink: 0;
}
.dash-card-body {
    flex: 1;
}
.dash-card-number {
    font-size: 1.65rem;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.1;
    letter-spacing: -0.03em;
}
.dash-card-label {
    font-size: 0.68rem;
    color: #64748b;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    margin-top: 2px;
}
.dash-card-footer {
    margin-top: 12px;
    padding-top: 10px;
    border-top: 1px solid rgba(0,0,0,0.04);
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.dash-card-link {
    font-size: 0.65rem;
    font-weight: 600;
    color: #11998e;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: all 0.2s;
}
.dash-card-link:hover {
    color: #0d7a6e;
    gap: 6px;
}
.dash-card-badge {
    font-size: 0.5rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    padding: 2px 10px;
    border-radius: 20px;
    background: rgba(17,153,142,0.06);
    color: #11998e;
    border: 1px solid rgba(17,153,142,0.1);
}

.stat-card-green {
    background: linear-gradient(135deg, #0d7a6e 0%, #11998e 50%, #38ef7d 100%);
    border-radius: 18px;
    padding: 24px 26px;
    position: relative;
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
    box-shadow: 0 4px 20px rgba(17,153,142,0.2);
}
.stat-card-green::before {
    content: '';
    position: absolute;
    top: -40px;
    right: -40px;
    width: 160px;
    height: 160px;
    background: rgba(255,255,255,0.06);
    border-radius: 50%;
}
.stat-card-green::after {
    content: '';
    position: absolute;
    bottom: -60px;
    left: 10%;
    width: 200px;
    height: 200px;
    background: rgba(255,255,255,0.03);
    border-radius: 50%;
}
.stat-card-green-body {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    position: relative;
    z-index: 1;
}
.stat-card-green-number {
    font-size: 2.2rem;
    font-weight: 800;
    color: #fff;
    line-height: 1.1;
    letter-spacing: -0.03em;
}
.stat-card-green-label {
    font-size: 0.72rem;
    color: rgba(255,255,255,0.8);
    font-weight: 600;
    margin-top: 4px;
    letter-spacing: 0.2px;
}
.stat-card-green-icon {
    width: 50px;
    height: 50px;
    background: rgba(255,255,255,0.15);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    color: #fff;
    backdrop-filter: blur(4px);
    border: 1px solid rgba(255,255,255,0.1);
    flex-shrink: 0;
}
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h5 class="fw-bold m-0 text-dark">Data Mitra DUDI</h5>
        <small class="text-muted">Kelola seluruh data mitra Dunia Usaha dan Dunia Industri</small>
    </div>
    <div class="d-flex align-items-center gap-3">
        <span class="text-muted small"><i class="fa-regular fa-calendar me-1"></i>{{ now()->format('d M Y') }} — {{ now()->format('H:i') }}</span>
        <span class="badge bg-soft-green text-success px-3 py-2 d-flex align-items-center gap-1">
            <i class="fa-solid fa-shield-halved"></i> Admin DUDI
        </span>
    </div>
</div>

<div class="row g-3 mb-4">
    @foreach([
        ['num' => $dudi->count(), 'label' => 'Total Mitra', 'icon' => 'fa-building'],
        ['num' => $totalAktif, 'label' => 'Aktif', 'icon' => 'fa-circle-check'],
        ['num' => $totalMoU, 'label' => 'Total MoU', 'icon' => 'fa-file-signature'],
    ] as $stat)
    <div class="col-lg-4 col-md-6">
        <div class="stat-card-green">
            <div class="stat-card-green-body">
                <div>
                    <div class="stat-card-green-number">{{ $stat['num'] }}</div>
                    <div class="stat-card-green-label">{{ $stat['label'] }}</div>
                </div>
                <div class="stat-card-green-icon">
                    <i class="fa-solid {{ $stat['icon'] }}"></i>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    @foreach([
        ['icon' => 'fa-building', 'color' => '#11998e', 'bg' => 'rgba(17,153,142,0.08)', 'badge' => "$totalAktif aktif", 'num' => $dudi->count(), 'label' => 'Mitra DUDI Terdaftar', 'route' => 'dudi.create', 'linkText' => 'Tambah Mitra', 'linkIcon' => 'fa-plus-circle', 'footer' => '<i class="fa fa-map-pin"></i> '.$dudi->unique('kota')->count().' kota'],
        ['icon' => 'fa-file-signature', 'color' => '#2563eb', 'bg' => 'rgba(59,130,246,0.08)', 'badge' => "$mouAktif berlaku", 'num' => $totalMoU, 'label' => 'Data MoU', 'route' => 'mou.index', 'linkText' => 'Kelola MoU', 'linkIcon' => 'fa-arrow-right', 'footer' => '<i class="fa fa-tags"></i> '.$totalKategori.' kategori'],
        ['icon' => 'fa-book', 'color' => '#7c3aed', 'bg' => 'rgba(139,92,246,0.08)', 'badge' => 'Kurikulum', 'num' => $totalKurikulum, 'label' => 'Penyelarasan Kurikulum', 'route' => 'kurikulum.index', 'linkText' => 'Kelola Kurikulum', 'linkIcon' => 'fa-arrow-right', 'footer' => 'kegiatan penyelarasan'],
        ['icon' => 'fa-chalkboard-user', 'color' => '#d97706', 'bg' => 'rgba(245,158,11,0.08)', 'badge' => 'Pembelajaran', 'num' => $totalPembelajaran, 'label' => 'Pelaksanaan Pembelajaran', 'route' => 'pembelajaran.index', 'linkText' => 'Kelola Pembelajaran', 'linkIcon' => 'fa-arrow-right', 'footer' => 'materi & instruktur'],
        ['icon' => 'fa-user-graduate', 'color' => '#db2777', 'bg' => 'rgba(236,72,153,0.08)', 'badge' => "$pklBerlangsung berlangsung", 'num' => $totalPkl, 'label' => 'Penempatan PKL', 'route' => 'pkl.index', 'linkText' => 'Kelola PKL', 'linkIcon' => 'fa-arrow-right', 'footer' => 'siswa terdaftar'],
        ['icon' => 'fa-chart-line', 'color' => '#dc2626', 'bg' => 'rgba(239,68,68,0.08)', 'badge' => 'Laporan', 'num' => 4, 'label' => 'Cetak Laporan', 'route' => 'laporan.index', 'linkText' => 'Buka Laporan', 'linkIcon' => 'fa-arrow-right', 'footer' => 'PDF & statistik'],
    ] as $card)
    <div class="col-lg-4 col-md-6">
        <div class="dash-card">
            <div class="dash-card-top">
                <div class="dash-card-icon" style="background:{{ $card['bg'] }}; color:{{ $card['color'] }};">
                    <i class="fa-solid {{ $card['icon'] }}"></i>
                </div>
                <span class="dash-card-badge">{{ $card['badge'] }}</span>
            </div>
            <div class="dash-card-body">
                <div class="dash-card-number">{{ $card['num'] }}</div>
                <div class="dash-card-label">{{ $card['label'] }}</div>
            </div>
            <div class="dash-card-footer">
                <a href="{{ route($card['route']) }}" class="dash-card-link">
                    <i class="fa {{ $card['linkIcon'] }}"></i> {{ $card['linkText'] }}
                </a>
                <small class="text-muted" style="font-size:0.6rem;">{!! $card['footer'] !!}</small>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold m-0 text-dark">Daftar Mitra DUDI</h5>
        <small class="text-muted">{{ $dudi->count() }} mitra terdaftar</small>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <div class="search-wrap">
            <i class="fa fa-search"></i>
            <input type="text" id="searchInput" class="search-box" placeholder="Cari mitra..." onkeyup="filterTable()">
        </div>
        <a href="{{ route('dudi.create') }}" class="btn btn-gradient text-white">
            <i class="fa fa-plus me-2"></i>Tambah Mitra Baru
        </a>
    </div>
</div>

<div class="w-full bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mt-4">
    <div class="w-full overflow-x-auto">
        <table class="data-table" id="dudiTable">
            <thead>
                <tr>
                    <th class="text-center" style="width:50px;">No</th>
                    <th>Nama Perusahaan</th>
                    <th>Nama Penanggung Jawab</th>
                    <th>Kontak</th>
                    <th>Alamat</th>
                    <th>Kota</th>
                    <th class="text-center">Status</th>
                    <th class="text-center" style="width:130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dudi as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>
                        <div class="d-flex flex-column">
                            <span class="fw-bold">{{ $item->nama }}</span>
                            @if($item->website)
                                <a href="{{ $item->website }}" target="_blank" class="text-success small text-decoration-none">{{ $item->website }}</a>
                            @else
                                <small class="text-muted">Tidak ada website</small>
                            @endif
                        </div>
                    </td>
                    <td>
                        <span class="fw-semibold">{{ $item->nama_pic ?? 'Belum Diisi' }}</span>
                    </td>
                    <td>
                        <div class="d-flex flex-column">
                            <small class="text-muted">📞 {{ $item->telepon ?? '-' }}</small>
                            <small class="text-muted">✉️ {{ $item->email ?? '-' }}</small>
                        </div>
                    </td>
                    <td>
                        <span class="text-muted small" style="max-width:180px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; display:inline-block;" title="{{ $item->alamat }}">{{ $item->alamat ?? '-' }}</span>
                    </td>
                    <td>
                        <span class="fw-medium text-dark">{{ $item->kota }}</span>
                    </td>
                    <td class="text-center">
                        <span class="badge-status aktif">
                            <i class="fa fa-circle"></i> {{ $item->status ?? 'Aktif' }}
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="action-group">
                            <a href="{{ route('dudi.show', $item) }}" class="btn-icon-action btn-icon-view" title="Detail">
                                <i class="fa fa-eye"></i>
                            </a>
                            <a href="{{ route('dudi.edit', $item) }}" class="btn-icon-action btn-icon-edit" title="Edit">
                                <i class="fa fa-edit"></i>
                            </a>
                            <form action="{{ route('dudi.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin hapus {{ $item->nama }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-icon-action btn-icon-delete" title="Hapus">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5">
                        <i class="fa-solid fa-building fa-3x text-muted mb-3" style="opacity:0.3;"></i>
                        <p class="text-muted mb-0">Belum ada data mitra DUDI.</p>
                        <a href="{{ route('dudi.create') }}" class="btn btn-sm btn-success mt-2">Tambah Mitra</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
    function filterTable() {
        const input = document.getElementById('searchInput');
        const filter = input.value.toLowerCase();
        const rows = document.querySelectorAll('#dudiTable tbody tr');
        rows.forEach(row => {
            if (row.querySelector('td[colspan]')) return;
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    }
</script>
@endpush
@endsection