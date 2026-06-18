@extends('layouts.app')
@section('title', 'Jenis Kerja Sama')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold m-0 text-dark">Jenis Kerja Sama</h5>
        <small class="text-muted">{{ $jenisKerjaSamas->count() }} jenis kerja sama terdaftar</small>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <div class="search-wrap">
            <i class="fa fa-search"></i>
            <input type="text" id="searchInput" class="search-box" placeholder="Cari jenis..." onkeyup="filterTable()">
        </div>
        <a href="{{ route('jenis-kerja-sama.create') }}" class="btn btn-gradient text-white">
            <i class="fa fa-plus me-2"></i>Tambah Jenis
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon bg-soft-green"><i class="fa-solid fa-handshake text-success"></i></div>
                <div>
                    <div class="stats-number">{{ $jenisKerjaSamas->count() }}</div>
                    <div class="stats-label">Total Jenis</div>
                </div>
            </div>
            <div class="stats-card-footer">
                <span class="stats-badge"><i class="fa fa-circle"></i> Kerja sama</span>
                <i class="fa fa-arrow-right stats-arrow"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon" style="background: rgba(56, 239, 125, 0.15);"><i class="fa-solid fa-check-circle" style="color: #0e8278;"></i></div>
                <div>
                    <div class="stats-number">{{ $totalAktif }}</div>
                    <div class="stats-label">Jenis Aktif</div>
                </div>
            </div>
            <div class="stats-card-footer">
                <span class="stats-badge"><i class="fa fa-circle"></i> Status aktif</span>
                <i class="fa fa-arrow-right stats-arrow"></i>
            </div>
        </div>
    </div>
</div>

<div class="w-full bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mt-4">
    <div class="w-full overflow-x-auto">
        <table class="data-table" id="jenisTable">
            <thead>
                <tr>
                    <th class="text-center" style="width:50px;">#</th>
                    <th>Nama Jenis Kerja Sama</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th class="text-center" style="width:130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jenisKerjaSamas as $item)
                <tr>
                    <td class="text-center text-muted fw-bold">{{ $loop->iteration }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-soft-green d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                <i class="fa-solid fa-handshake text-success"></i>
                            </div>
                            <span class="fw-bold text-dark">{{ $item->nama }}</span>
                        </div>
                    </td>
                    <td><small class="text-muted">{{ $item->deskripsi ? Str::limit($item->deskripsi, 60) : '-' }}</small></td>
                    <td>
                        <span class="badge-status {{ $item->status }}">
                            <i class="fa fa-circle" style="font-size: 0.4rem;"></i> {{ ucfirst($item->status) }}
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="action-group">
                            <a href="{{ route('jenis-kerja-sama.edit', $item) }}" class="btn-icon-action btn-icon-edit" title="Edit">
                                <i class="fa fa-edit"></i>
                            </a>
                            <form action="{{ route('jenis-kerja-sama.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin hapus {{ $item->nama }}?')">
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
                    <td colspan="5" class="text-center py-5">
                        <i class="fa fa-handshake fa-3x text-muted mb-3" style="opacity: 0.3;"></i>
                        <p class="text-muted mb-0">Belum ada jenis kerja sama.</p>
                        <a href="{{ route('jenis-kerja-sama.create') }}" class="btn btn-sm btn-success mt-2">Tambah Jenis</a>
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
        const rows = document.querySelectorAll('#jenisTable tbody tr');
        rows.forEach(row => {
            if (row.querySelector('td[colspan]')) return;
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    }
</script>
@endpush
