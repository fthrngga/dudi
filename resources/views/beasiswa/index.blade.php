@extends('layouts.app')
@section('title', 'Manajemen Beasiswa')

@push('styles')
<style>
.stat-card-dark {
    background: #0e3a2a;
    border-radius: 16px;
    height: 100%;
    position: relative;
    overflow: hidden;
}
.stat-card-inner {
    padding: 20px 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    height: 100%;
}
.stat-card-text { flex: 1; min-width: 0; }
.stat-card-number {
    font-size: 1.8rem;
    font-weight: 800;
    color: #fff;
    line-height: 1.15;
    letter-spacing: -0.03em;
}
.stat-card-title {
    font-size: 0.75rem;
    font-weight: 600;
    color: rgba(255,255,255,0.85);
    text-transform: uppercase;
    letter-spacing: 0.4px;
    margin-top: 1px;
}
.stat-card-footer-text {
    font-size: 0.62rem;
    font-weight: 500;
    color: rgba(255,255,255,0.5);
    margin-top: 6px;
    display: flex;
    align-items: center;
    gap: 4px;
}
.stat-card-footer-text::before {
    content: '';
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: #38ef7d;
    flex-shrink: 0;
}
.stat-card-icon-wrap {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold m-0 text-dark">Manajemen Beasiswa DUDI</h5>
        <small class="text-muted">{{ $beasiswa->count() }} beasiswa terdaftar</small>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <div class="search-wrap">
            <i class="fa fa-search"></i>
            <input type="text" id="searchInput" class="search-box" placeholder="Cari beasiswa..." onkeyup="filterTable()">
        </div>
        <a href="{{ route('beasiswa.create') }}" class="btn btn-gradient text-white">
            <i class="fa fa-plus me-2"></i>Tambah Beasiswa
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4 col-6">
        <div class="stat-card-dark">
            <div class="stat-card-inner">
                <div class="stat-card-text">
                    <div class="stat-card-number">{{ $beasiswa->count() }}</div>
                    <div class="stat-card-title">Total Beasiswa</div>
                    <div class="stat-card-footer-text">Semua Status</div>
                </div>
                <div class="stat-card-icon-wrap" style="background: #d1e7dd;">
                    <i class="fa-solid fa-graduation-cap" style="color: #1a1a2e;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="stat-card-dark">
            <div class="stat-card-inner">
                <div class="stat-card-text">
                    <div class="stat-card-number">{{ $totalAktif }}</div>
                    <div class="stat-card-title">Beasiswa Aktif</div>
                    <div class="stat-card-footer-text">Sedang Berjalan</div>
                </div>
                <div class="stat-card-icon-wrap" style="background: #cfe2ff;">
                    <i class="fa-solid fa-check-circle" style="color: #1a1a2e;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="stat-card-dark">
            <div class="stat-card-inner">
                <div class="stat-card-text">
                    <div class="stat-card-number">{{ $mitraTerlibat }}</div>
                    <div class="stat-card-title">Mitra Terlibat</div>
                    <div class="stat-card-footer-text">Perusahaan DUDI</div>
                </div>
                <div class="stat-card-icon-wrap" style="background: #fff3cd;">
                    <i class="fa-solid fa-building" style="color: #1a1a2e;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="w-full bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mt-4">
    <div class="w-full overflow-x-auto">
        <table class="data-table" id="beasiswaTable">
            <thead>
                <tr>
                    <th class="text-center" style="width:50px;">#</th>
                    <th style="min-width:140px;">Nama Siswa & Identitas</th>
                    <th style="min-width:140px;">Mitra DUDI</th>
                    <th style="width:140px;">Nominal</th>
                    <th style="min-width:180px;">Keterangan</th>
                    <th style="width:110px;">Status</th>
                    <th class="text-center" style="width:130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($beasiswa as $item)
                <tr>
                    <td class="text-center text-muted fw-bold">{{ $loop->iteration }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-soft-green d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; flex-shrink:0;">
                                <i class="fa-solid fa-user-graduate text-success"></i>
                            </div>
                            <div>
                                <span class="fw-bold text-dark d-block">{{ $item->nama_siswa }}</span>
                                <small class="text-muted">NISN: {{ $item->nisn ?? '-' }}</small>
                            </div>
                        </div>
                    </td>
                    <td><span class="fw-semibold text-dark">{{ $item->dudi->nama ?? '-' }}</span></td>
                    <td><span class="fw-bold text-success">Rp{{ number_format($item->nominal, 0, ',', '.') }}</span></td>
                    <td><small class="text-muted">{{ Str::limit($item->deskripsi, 50) ?: '-' }}</small></td>
                    <td>
                        <span class="badge-status {{ $item->status_beasiswa }}">
                            <i class="fa fa-circle"></i> {{ ucfirst($item->status_beasiswa) }}
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="action-group">
                            <a href="{{ route('beasiswa.show', $item) }}" class="btn-icon-action btn-icon-view" title="Detail">
                                <i class="fa fa-eye"></i>
                            </a>
                            <a href="{{ route('beasiswa.edit', $item) }}" class="btn-icon-action btn-icon-edit" title="Edit">
                                <i class="fa fa-edit"></i>
                            </a>
                            <form action="{{ route('beasiswa.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin hapus beasiswa {{ $item->nama_siswa }}?')">
                                @csrf @method('DELETE')
                                <button class="btn-icon-action btn-icon-delete" title="Hapus">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <i class="fa fa-graduation-cap fa-3x text-muted mb-3" style="opacity: 0.3;"></i>
                        <p class="text-muted mb-0">Belum ada data beasiswa.</p>
                        <a href="{{ route('beasiswa.create') }}" class="btn btn-sm btn-success mt-2">Tambah Beasiswa</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function filterTable() {
        const input = document.getElementById('searchInput');
        const filter = input.value.toLowerCase();
        const rows = document.querySelectorAll('#beasiswaTable tbody tr');
        let visibleCount = 0;
        rows.forEach(row => {
            if (row.querySelector('td[colspan]')) return;
            const text = row.textContent.toLowerCase();
            const match = text.includes(filter);
            row.style.display = match ? '' : 'none';
            if (match) visibleCount++;
        });
        const totalCountEl = document.querySelector('.stat-card-dark .stat-card-number');
        const subtitleEl = document.querySelector('.stat-card-dark .stat-card-footer-text');
        if (totalCountEl) totalCountEl.textContent = visibleCount;
        if (subtitleEl) subtitleEl.textContent = filter ? 'Tampil ' + visibleCount + ' dari {{ $beasiswa->count() }}' : 'Semua Status';
    }
</script>
@endpush
