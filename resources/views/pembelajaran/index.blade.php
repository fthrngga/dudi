@extends('layouts.app')
@section('title', 'Pelaksanaan Pembelajaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold m-0 text-dark">Pelaksanaan Pembelajaran</h5>
        <small class="text-muted">{{ $pembelajaran->count() }} kegiatan pembelajaran dari mitra DUDI</small>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <div class="search-wrap">
            <i class="fa fa-search"></i>
            <input type="text" id="searchInput" class="search-box" placeholder="Cari pembelajaran..." onkeyup="filterTable()">
        </div>
        <a href="{{ route('pembelajaran.create') }}" class="btn btn-gradient text-white">
            <i class="fa fa-plus me-2"></i>Tambah Pembelajaran
        </a>
        <a href="{{ route('laporan.index') }}" class="btn btn-pdf" style="padding: 9px 18px;">
            <i class="fa fa-file-pdf me-2"></i> Cetak Laporan
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon bg-soft-green"><i class="fa-solid fa-chalkboard text-success"></i></div>
                <div>
                    <div class="stats-number">{{ $pembelajaran->count() }}</div>
                    <div class="stats-label">Total Pembelajaran</div>
                </div>
            </div>
            <div class="stats-card-footer">
                <span class="stats-badge"><i class="fa fa-circle"></i> Pertemuan</span>
                <i class="fa fa-arrow-right stats-arrow"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon" style="background: rgba(100, 116, 139, 0.1);"><i class="fa-solid fa-industry" style="color: #64748b;"></i></div>
                <div>
                    <div class="stats-number">{{ $totalMitra }}</div>
                    <div class="stats-label">Mitra Terlibat</div>
                </div>
            </div>
            <div class="stats-card-footer">
                <span class="stats-badge"><i class="fa fa-circle"></i> Kolaborasi</span>
                <i class="fa fa-arrow-right stats-arrow"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon" style="background: rgba(17, 153, 142, 0.08);"><i class="fa-solid fa-clock" style="color: #11998e;"></i></div>
                <div>
                    <div class="stats-number">{{ $totalJam }}</div>
                    <div class="stats-label">Total Jam Pelajaran</div>
                </div>
            </div>
            <div class="stats-card-footer">
                <span class="stats-badge"><i class="fa fa-circle"></i> JP</span>
                <i class="fa fa-arrow-right stats-arrow"></i>
            </div>
        </div>
    </div>
</div>

<div class="w-full bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mt-4">
    <div class="w-full overflow-x-auto">
        <table class="data-table" id="pembelajaranTable">
            <thead>
                <tr>
                    <th class="text-center" style="width:50px;">#</th>
                    <th>Industri / DUDI</th>
                    <th style="min-width:140px;">Materi / Kompetensi</th>
                    <th>Kategori</th>
                    <th>Instruktur Tamu</th>
                    <th style="width:100px;">Jam Pelajaran</th>
                    <th class="text-center" style="width:130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pembelajaran as $item)
                @php
                    $warna = ['#11998e', '#38ef7d', '#667eea', '#f59e0b', '#dc2626', '#8b5cf6', '#ec4899', '#14b8a6'];
                @endphp
                <tr>
                    <td class="text-center text-muted fw-bold">{{ $loop->iteration }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-soft-green d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px;">
                                <i class="fa-solid fa-chalkboard-teacher text-success"></i>
                            </div>
                            <span class="fw-bold text-dark">{{ $item->dudi->nama ?? '-' }}</span>
                        </div>
                    </td>
                    <td><span class="text-dark">{{ $item->materi }}</span></td>
                    <td>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach($item->kategoriKerjasama as $i => $k)
                                <span class="badge-kerjasama" style="background: {{ $warna[$i % count($warna)] }}15; color: {{ $warna[$i % count($warna)] }}; border: 1px solid {{ $warna[$i % count($warna)] }}30;">{{ $k->nama }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td><span class="text-dark">{{ $item->instruktur ?? '-' }}</span></td>
                    <td>
                        <span class="badge-pill-jp"><i class="fa fa-clock me-1"></i>{{ $item->jam_pelajaran }} JP</span>
                    </td>
                    <td class="text-center">
                        <div class="action-group">
                            <a href="{{ route('pembelajaran.show', $item) }}" class="btn-icon-action btn-icon-view" title="Detail">
                                <i class="fa fa-eye"></i>
                            </a>
                            <a href="{{ route('pembelajaran.edit', $item) }}" class="btn-icon-action btn-icon-edit" title="Edit">
                                <i class="fa fa-edit"></i>
                            </a>
                            <form action="{{ route('pembelajaran.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin hapus pembelajaran {{ $item->materi }}?')">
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
                        <i class="fa fa-chalkboard fa-3x text-muted mb-3" style="opacity: 0.3;"></i>
                        <p class="text-muted mb-0">Belum ada data pelaksanaan pembelajaran.</p>
                        <a href="{{ route('pembelajaran.create') }}" class="btn btn-sm btn-success mt-2">Tambah Pembelajaran</a>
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
        const rows = document.querySelectorAll('#pembelajaranTable tbody tr');
        rows.forEach(row => {
            if (row.querySelector('td[colspan]')) return;
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    }
</script>
@endpush
