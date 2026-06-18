@extends('layouts.app')
@section('title', 'Kategori Kerja Sama')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold m-0 text-dark">Kategori Kerja Sama</h5>
        <small class="text-muted">{{ $kategori->count() }} kategori terdaftar</small>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <div class="search-wrap">
            <i class="fa fa-search"></i>
            <input type="text" id="searchInput" class="search-box" placeholder="Cari kategori..." onkeyup="filterTable()">
        </div>
        <a href="{{ route('kategori-kerjasama.create') }}" class="btn btn-gradient text-white">
            <i class="fa fa-plus me-2"></i>Tambah Kategori
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon bg-soft-green"><i class="fa-solid fa-tags text-success"></i></div>
                <div>
                    <div class="stats-number">{{ $kategori->count() }}</div>
                    <div class="stats-label">Total Kategori</div>
                </div>
            </div>
            <div class="stats-card-footer">
                <span class="stats-badge"><i class="fa fa-circle"></i> Jenis kerja sama</span>
                <i class="fa fa-arrow-right stats-arrow"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon" style="background: rgba(100, 116, 139, 0.1);"><i class="fa-solid fa-file-signature" style="color: #64748b;"></i></div>
                <div>
                    <div class="stats-number">{{ $totalMoU }}</div>
                    <div class="stats-label">MoU Terkait</div>
                </div>
            </div>
            <div class="stats-card-footer">
                <span class="stats-badge"><i class="fa fa-circle"></i> Perjanjian</span>
                <i class="fa fa-arrow-right stats-arrow"></i>
            </div>
        </div>
    </div>
</div>

<div class="w-full bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mt-4">
    <div class="w-full overflow-x-auto">
        <table class="data-table" id="kategoriTable">
            <thead>
                <tr>
                    <th class="text-center" style="width:50px;">#</th>
                    <th>Kategori</th>
                    <th>Deskripsi</th>
                    <th>Penggunaan</th>
                    <th class="text-center" style="width:130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategori as $item)
                <tr>
                    <td class="text-center text-muted fw-bold">{{ $loop->iteration }}</td>
                    <td>
                        <span class="fw-bold text-dark">{{ $item->nama }}</span>
                    </td>
                    <td><small class="text-muted">{{ $item->deskripsi ?? '-' }}</small></td>
                    <td>
                        <span class="badge bg-soft-green text-success px-3 py-1" style="font-size: 0.7rem;">
                            {{ $item->mous_count ?? 0 }} MoU
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="action-group">
                            <a href="{{ route('kategori-kerjasama.show', $item) }}" class="btn-icon-action btn-icon-view" title="Detail">
                                <i class="fa fa-eye"></i>
                            </a>
                            <a href="{{ route('kategori-kerjasama.edit', $item) }}" class="btn-icon-action btn-icon-edit" title="Edit">
                                <i class="fa fa-edit"></i>
                            </a>
                            <form action="{{ route('kategori-kerjasama.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin hapus kategori {{ $item->nama }}?')">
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
                        <i class="fa fa-tags fa-3x text-muted mb-3" style="opacity: 0.3;"></i>
                        <p class="text-muted mb-0">Belum ada kategori kerjasama.</p>
                        <a href="{{ route('kategori-kerjasama.create') }}" class="btn btn-sm btn-success mt-2">Tambah Kategori</a>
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
        const rows = document.querySelectorAll('#kategoriTable tbody tr');
        rows.forEach(row => {
            if (row.querySelector('td[colspan]')) return;
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    }
</script>
@endpush
