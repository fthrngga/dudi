@extends('layouts.app')
@section('title', 'Penyelarasan Kurikulum')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold m-0 text-dark">Penyelarasan Kurikulum</h5>
        <small class="text-muted">{{ $kurikulum->count() }} kegiatan sinkronisasi kurikulum</small>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <div class="search-wrap">
            <i class="fa fa-search"></i>
            <input type="text" id="searchInput" class="search-box" placeholder="Cari kegiatan..." onkeyup="filterTable()">
        </div>
        <a href="{{ route('kurikulum.create') }}" class="btn btn-gradient text-white">
            <i class="fa fa-plus me-2"></i>Tambah Kegiatan
        </a>
        <a href="{{ route('laporan.index') }}" class="btn btn-pdf" style="padding: 9px 18px;">
            <i class="fa fa-file-pdf me-2"></i> Cetak Laporan
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon bg-soft-green"><i class="fa-solid fa-book-open text-success"></i></div>
                <div>
                    <div class="stats-number">{{ $kurikulum->count() }}</div>
                    <div class="stats-label">Total Kegiatan</div>
                </div>
            </div>
            <div class="stats-card-footer">
                <span class="stats-badge"><i class="fa fa-circle"></i> Sinkronisasi</span>
                <i class="fa fa-arrow-right stats-arrow"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon" style="background: rgba(100, 116, 139, 0.1);"><i class="fa-solid fa-school" style="color: #64748b;"></i></div>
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
</div>

<div class="w-full bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mt-4">
    <div class="w-full overflow-x-auto">
        <table class="data-table" id="kurikulumTable">
            <thead>
                <tr>
                    <th class="text-center" style="width:50px;">#</th>
                    <th style="min-width:150px;">Mitra DUDI</th>
                    <th style="min-width:140px;">Judul Kegiatan</th>
                    <th style="min-width:140px;">Kategori</th>
                    <th>Deskripsi</th>
                    <th style="width:110px;">Tanggal</th>
                    <th class="text-center" style="width:130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kurikulum as $item)
                @php
                    $warna = ['#11998e', '#38ef7d', '#667eea', '#f59e0b', '#dc2626', '#8b5cf6', '#ec4899', '#14b8a6'];
                @endphp
                <tr>
                    <td class="text-center text-muted fw-bold">{{ $loop->iteration }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-soft-green d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px;">
                                <i class="fa-solid fa-school text-success"></i>
                            </div>
                            <span class="fw-bold text-dark">{{ $item->dudi->nama ?? '-' }}</span>
                        </div>
                    </td>
                    <td><span class="text-dark">{{ $item->judul_kegiatan }}</span></td>
                    <td>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach($item->kategoriKerjasama as $i => $k)
                                <span class="badge-kerjasama" style="background: {{ $warna[$i % count($warna)] }}15; color: {{ $warna[$i % count($warna)] }}; border: 1px solid {{ $warna[$i % count($warna)] }}30;">{{ $k->nama }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td>
                        <small class="text-muted">{{ Str::limit($item->deskripsi, 60) }}</small>
                    </td>
                    <td>
                        <span class="d-flex align-items-center gap-1">
                            <span class="timeline-dot selesai"></span>
                            <span class="text-dark">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</span>
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="action-group">
                            <a href="{{ route('kurikulum.show', $item) }}" class="btn-icon-action btn-icon-view" title="Detail">
                                <i class="fa fa-eye"></i>
                            </a>
                            <a href="{{ route('kurikulum.edit', $item) }}" class="btn-icon-action btn-icon-edit" title="Edit">
                                <i class="fa fa-edit"></i>
                            </a>
                            <form action="{{ route('kurikulum.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin hapus kegiatan {{ $item->judul_kegiatan }}?')">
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
                        <i class="fa fa-book-open fa-3x text-muted mb-3" style="opacity: 0.3;"></i>
                        <p class="text-muted mb-0">Belum ada kegiatan penyelarasan kurikulum.</p>
                        <a href="{{ route('kurikulum.create') }}" class="btn btn-sm btn-success mt-2">Tambah Kegiatan</a>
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
        const rows = document.querySelectorAll('#kurikulumTable tbody tr');
        rows.forEach(row => {
            if (row.querySelector('td[colspan]')) return;
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    }
</script>
@endpush
