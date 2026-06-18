@extends('layouts.app')
@section('title', 'Data Siswa')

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
.badge-status.belum { background: rgba(148, 163, 184, 0.12); color: #64748b; }
.badge-status i { font-size: 0.4rem; }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold m-0 text-dark">Data Siswa</h5>
        <small class="text-muted">{{ $siswa->count() }} siswa terdaftar</small>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <div class="search-wrap">
            <i class="fa fa-search"></i>
            <input type="text" id="searchInput" class="search-box" placeholder="Cari siswa..." onkeyup="filterTable()">
        </div>
        <a href="{{ route('admin.siswa.create') }}" class="btn btn-gradient text-white">
            <i class="fa fa-plus me-2"></i>Tambah Siswa
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="stat-card-dark">
            <div class="stat-card-inner">
                <div class="stat-card-text">
                    <div class="stat-card-number">{{ $totalSiswa }}</div>
                    <div class="stat-card-title">Total Siswa</div>
                    <div class="stat-card-footer-text">Semua Status</div>
                </div>
                <div class="stat-card-icon-wrap" style="background:#d1e7dd;">
                    <i class="fa-solid fa-users" style="color:#1a1a2e;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card-dark">
            <div class="stat-card-inner">
                <div class="stat-card-text">
                    <div class="stat-card-number">{{ $totalBelum }}</div>
                    <div class="stat-card-title">Belum PKL</div>
                    <div class="stat-card-footer-text">Tersedia</div>
                </div>
                <div class="stat-card-icon-wrap" style="background:#cfe2ff;">
                    <i class="fa-solid fa-clock" style="color:#1a1a2e;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card-dark">
            <div class="stat-card-inner">
                <div class="stat-card-text">
                    <div class="stat-card-number">{{ $totalAktif }}</div>
                    <div class="stat-card-title">Sedang PKL</div>
                    <div class="stat-card-footer-text">Aktif</div>
                </div>
                <div class="stat-card-icon-wrap" style="background:#ffd6a5;">
                    <i class="fa-solid fa-play" style="color:#1a1a2e;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card-dark">
            <div class="stat-card-inner">
                <div class="stat-card-text">
                    <div class="stat-card-number">{{ $totalSelesai }}</div>
                    <div class="stat-card-title">Selesai PKL</div>
                    <div class="stat-card-footer-text">Lulus</div>
                </div>
                <div class="stat-card-icon-wrap" style="background:#fff3cd;">
                    <i class="fa-solid fa-check-double" style="color:#1a1a2e;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="w-full bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mt-4">
    <div class="w-full overflow-x-auto">
        <table class="data-table" id="siswaTable">
            <thead>
                <tr>
                    <th class="text-center" style="width:50px;">#</th>
                    <th style="min-width:60px;">NISN</th>
                    <th style="min-width:60px;">NIS</th>
                    <th style="min-width:160px;">Nama Lengkap</th>
                    <th style="width:90px;">Kelas</th>
                    <th style="min-width:100px;">Jurusan</th>
                    <th style="width:110px;">Status PKL</th>
                    <th class="text-center" style="width:130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($siswa as $item)
                <tr>
                    <td class="text-center text-muted fw-bold">{{ $loop->iteration }}</td>
                    <td><span class="text-dark">{{ $item->nisn }}</span></td>
                    <td><span class="text-dark">{{ $item->nis ?? '-' }}</span></td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-soft-green d-flex align-items-center justify-content-center me-2" style="width:36px;height:36px;">
                                <i class="fa-solid fa-user-graduate text-success"></i>
                            </div>
                            <span class="fw-bold text-dark">{{ $item->nama_lengkap }}</span>
                        </div>
                    </td>
                    <td><span class="fw-semibold text-dark">{{ $item->kelas }}</span></td>
                    <td><span class="text-dark">{{ $item->jurusan }}</span></td>
                    <td>
                        <span class="badge-status {{ $item->status_pkl }}">
                            <i class="fa fa-circle"></i>
                            @switch($item->status_pkl)
                                @case('belum') Belum @break
                                @case('proses') Proses @break
                                @case('aktif') Aktif @break
                                @case('selesai') Selesai @break
                                @default {{ $item->status_pkl }}
                            @endswitch
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="action-group">
                            <a href="{{ route('admin.siswa.show', $item) }}" class="btn-icon-action btn-icon-view" title="Detail">
                                <i class="fa fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.siswa.edit', $item) }}" class="btn-icon-action btn-icon-edit" title="Edit">
                                <i class="fa fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.siswa.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin hapus siswa {{ $item->nama_lengkap }}?')">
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
                    <td colspan="8" class="text-center py-5">
                        <i class="fa fa-users fa-3x text-muted mb-3" style="opacity:0.3;"></i>
                        <p class="text-muted mb-0">Belum ada data siswa.</p>
                        <a href="{{ route('admin.siswa.create') }}" class="btn btn-sm btn-success mt-2">Tambah Siswa</a>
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
        const rows = document.querySelectorAll('#siswaTable tbody tr');
        let visibleCount = 0;
        rows.forEach(row => {
            if (row.querySelector('td[colspan]')) return;
            const text = row.textContent.toLowerCase();
            const match = text.includes(filter);
            row.style.display = match ? '' : 'none';
            if (match) visibleCount++;
        });
        const countEl = document.querySelector('.stat-card-dark:first-child .stat-card-number');
        const subEl = document.querySelector('.stat-card-dark:first-child .stat-card-footer-text');
        if (countEl) countEl.textContent = visibleCount;
        if (subEl) subEl.textContent = filter ? 'Tampil ' + visibleCount + ' dari {{ $siswa->count() }}' : 'Semua Status';
    }
</script>
@endpush
