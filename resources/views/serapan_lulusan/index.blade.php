@extends('layouts.app')
@section('title', 'Serapan Lulusan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold m-0 text-dark">Rekapitulasi Serapan Lulusan</h5>
        <small class="text-muted">{{ $serapan->count() }} alumni bekerja di mitra DUDI</small>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <div class="search-wrap">
            <i class="fa fa-search"></i>
            <input type="text" id="searchInput" class="search-box" placeholder="Cari alumni..." onkeyup="filterTable()">
        </div>
        <a href="{{ route('serapan-lulusan.create') }}" class="btn btn-gradient text-white">
            <i class="fa fa-plus me-2"></i>Tambah Alumni
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon bg-soft-green"><i class="fa-solid fa-user-graduate text-success"></i></div>
                <div>
                    <div class="stats-number">{{ $totalAlumni }}</div>
                    <div class="stats-label">Total Alumni</div>
                </div>
            </div>
            <div class="stats-card-footer">
                <span class="stats-badge"><i class="fa fa-circle"></i> Terserap</span>
                <i class="fa fa-arrow-right stats-arrow"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon" style="background: rgba(17, 153, 142, 0.1);"><i class="fa-solid fa-building" style="color: #11998e;"></i></div>
                <div>
                    <div class="stats-number">{{ $totalMitra }}</div>
                    <div class="stats-label">Mitra Penyerap</div>
                </div>
            </div>
            <div class="stats-card-footer">
                <span class="stats-badge"><i class="fa fa-circle"></i> Perusahaan</span>
                <i class="fa fa-arrow-right stats-arrow"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon" style="background: rgba(59, 130, 246, 0.1);"><i class="fa-solid fa-briefcase" style="color: #3b82f6;"></i></div>
                <div>
                    <div class="stats-number">{{ $serapan->whereNotNull('posisi')->count() }}</div>
                    <div class="stats-label">Dengan Posisi</div>
                </div>
            </div>
            <div class="stats-card-footer">
                <span class="stats-badge"><i class="fa fa-circle"></i> Terdata</span>
                <i class="fa fa-arrow-right stats-arrow"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon" style="background: rgba(251, 191, 36, 0.15);"><i class="fa-solid fa-calendar" style="color: #b8860b;"></i></div>
                <div>
                    @php $tahunTersebar = $serapan->pluck('tahun_lulus')->unique()->filter()->values(); @endphp
                    <div class="stats-number">{{ $tahunTersebar->count() }}</div>
                    <div class="stats-label">Tahun Lulus</div>
                </div>
            </div>
            <div class="stats-card-footer">
                <span class="stats-badge"><i class="fa fa-circle"></i> Angkatan</span>
                <i class="fa fa-arrow-right stats-arrow"></i>
            </div>
        </div>
    </div>
</div>

<div class="w-full bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mt-4">
    <div class="w-full overflow-x-auto">
        <table class="data-table" id="serapanTable">
            <thead>
                <tr>
                    <th class="text-center" style="width:50px;">#</th>
                    <th style="min-width:140px;">Nama Alumni</th>
                    <th>Jurusan</th>
                    <th style="width:90px;">Tahun Lulus</th>
                    <th style="min-width:140px;">Mitra DUDI</th>
                    <th>Posisi</th>
                    <th style="width:110px;">Tanggal Masuk</th>
                    <th class="text-center" style="width:130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($serapan as $item)
                <tr>
                    <td class="text-center text-muted fw-bold">{{ $loop->iteration }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-soft-green d-flex align-items-center justify-content-center me-2" style="width:36px;height:36px;">
                                <i class="fa-solid fa-user-graduate text-success"></i>
                            </div>
                            <span class="fw-bold text-dark">{{ $item->nama_alumni }}</span>
                        </div>
                    </td>
                    <td><span class="text-dark">{{ $item->jurusan ?? '-' }}</span></td>
                    <td><span class="fw-semibold">{{ $item->tahun_lulus ?? '-' }}</span></td>
                    <td><span class="fw-semibold text-dark">{{ $item->dudi->nama ?? '-' }}</span></td>
                    <td><span class="text-dark">{{ $item->posisi ?? '-' }}</span></td>
                    <td><small class="text-muted">{{ $item->tanggal_masuk ? \Carbon\Carbon::parse($item->tanggal_masuk)->format('d/m/Y') : '-' }}</small></td>
                    <td class="text-center">
                        <div class="action-group">
                            <a href="{{ route('serapan-lulusan.show', $item) }}" class="btn-icon-action btn-icon-view" title="Detail">
                                <i class="fa fa-eye"></i>
                            </a>
                            <a href="{{ route('serapan-lulusan.edit', $item) }}" class="btn-icon-action btn-icon-edit" title="Edit">
                                <i class="fa fa-edit"></i>
                            </a>
                            <form action="{{ route('serapan-lulusan.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin hapus data {{ $item->nama_alumni }}?')">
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
                        <i class="fa fa-user-graduate fa-3x text-muted mb-3" style="opacity:0.3;"></i>
                        <p class="text-muted mb-0">Belum ada data serapan lulusan.</p>
                        <a href="{{ route('serapan-lulusan.create') }}" class="btn btn-sm btn-success mt-2">Tambah Data</a>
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
        const rows = document.querySelectorAll('#serapanTable tbody tr');
        rows.forEach(row => {
            if (row.querySelector('td[colspan]')) return;
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    }
</script>
@endpush
