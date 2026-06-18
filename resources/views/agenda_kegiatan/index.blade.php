@extends('layouts.app')
@section('title', 'Agenda Kegiatan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold m-0 text-dark">Agenda Kegiatan Kerja Sama</h5>
        <small class="text-muted">{{ $agenda->count() }} kegiatan tercatat</small>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <div class="search-wrap">
            <i class="fa fa-search"></i>
            <input type="text" id="searchInput" class="search-box" placeholder="Cari kegiatan..." onkeyup="filterTable()">
        </div>
        <a href="{{ route('agenda-kegiatan.create') }}" class="btn btn-gradient text-white">
            <i class="fa fa-plus me-2"></i>Tambah Kegiatan
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon bg-soft-green"><i class="fa-solid fa-calendar-check text-success"></i></div>
                <div>
                    <div class="stats-number">{{ $agenda->count() }}</div>
                    <div class="stats-label">Total Kegiatan</div>
                </div>
            </div>
            <div class="stats-card-footer">
                <span class="stats-badge"><i class="fa fa-circle"></i> Semua status</span>
                <i class="fa fa-arrow-right stats-arrow"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon" style="background: rgba(56, 239, 125, 0.15);"><i class="fa-solid fa-check-circle" style="color: #0e8278;"></i></div>
                <div>
                    <div class="stats-number">{{ $totalTerlaksana }}</div>
                    <div class="stats-label">Terlaksana</div>
                </div>
            </div>
            <div class="stats-card-footer">
                <span class="stats-badge"><i class="fa fa-circle"></i> Selesai</span>
                <i class="fa fa-arrow-right stats-arrow"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon" style="background: rgba(251, 191, 36, 0.15);"><i class="fa-solid fa-clock" style="color: #b8860b;"></i></div>
                <div>
                    <div class="stats-number">{{ $totalRencana }}</div>
                    <div class="stats-label">Rencana</div>
                </div>
            </div>
            <div class="stats-card-footer">
                <span class="stats-badge"><i class="fa fa-circle"></i> Akan datang</span>
                <i class="fa fa-arrow-right stats-arrow"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon" style="background: rgba(17, 153, 142, 0.1);"><i class="fa-solid fa-file-signature" style="color: #11998e;"></i></div>
                <div>
                    <div class="stats-number">{{ $totalRencana > 0 ? round(($totalTerlaksana / max($totalRencana + $totalTerlaksana, 1)) * 100) : 0 }}%</div>
                    <div class="stats-label">Realisasi</div>
                </div>
            </div>
            <div class="stats-card-footer">
                <span class="stats-badge"><i class="fa fa-circle"></i> Terlaksana</span>
                <i class="fa fa-arrow-right stats-arrow"></i>
            </div>
        </div>
    </div>
</div>

<div class="w-full bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mt-4">
    <div class="w-full overflow-x-auto">
        <table class="data-table" id="agendaTable">
            <thead>
                <tr>
                    <th class="text-center" style="width:50px;">#</th>
                    <th style="min-width:160px;">Kegiatan</th>
                    <th style="min-width:160px;">Mitra (MoU)</th>
                    <th style="width:110px;">Tanggal</th>
                    <th style="width:120px;">Status</th>
                    <th style="width:80px;">Bukti</th>
                    <th class="text-center" style="width:130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($agenda as $item)
                <tr>
                    <td class="text-center text-muted fw-bold">{{ $loop->iteration }}</td>
                    <td>
                        <span class="fw-bold text-dark">{{ $item->jenis_kegiatan }}</span>
                        @if($item->deskripsi)
                            <br><small class="text-muted">{{ Str::limit($item->deskripsi, 60) }}</small>
                        @endif
                    </td>
                    <td>
                        <span class="fw-semibold text-dark">{{ $item->mou->dudi->nama ?? '-' }}</span>
                        <small class="text-muted" style="font-size:0.7rem;"> | {{ $item->mou->nomor_mou ?? '-' }}</small>
                    </td>
                    <td><small class="text-muted">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</small></td>
                    <td>
                        <span class="badge-status {{ $item->status }}">
                            @if($item->status == 'terlaksana')
                                <i class="fa fa-check-circle"></i> Terlaksana
                            @else
                                <i class="fa fa-clock"></i> Rencana
                            @endif
                        </span>
                    </td>
                    <td>
                        @if($item->bukti_url)
                            <a href="{{ $item->bukti_url }}" target="_blank" class="link-pdf">
                                <i class="fa fa-file"></i> Lihat
                            </a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="action-group">
                            <a href="{{ route('agenda-kegiatan.show', $item) }}" class="btn-icon-action btn-icon-view" title="Detail">
                                <i class="fa fa-eye"></i>
                            </a>
                            <a href="{{ route('agenda-kegiatan.edit', $item) }}" class="btn-icon-action btn-icon-edit" title="Edit">
                                <i class="fa fa-edit"></i>
                            </a>
                            <form action="{{ route('agenda-kegiatan.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin hapus kegiatan {{ $item->jenis_kegiatan }}?')">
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
                        <i class="fa fa-calendar fa-3x text-muted mb-3" style="opacity:0.3;"></i>
                        <p class="text-muted mb-0">Belum ada agenda kegiatan.</p>
                        <a href="{{ route('agenda-kegiatan.create') }}" class="btn btn-sm btn-success mt-2">Tambah Kegiatan</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<style>
    .badge-status.terlaksana { background: rgba(56,239,125,0.15); color: #0e8278; }
    .badge-status.rencana { background: rgba(251,191,36,0.15); color: #92400e; }
</style>
<script>
    function filterTable() {
        const input = document.getElementById('searchInput');
        const filter = input.value.toLowerCase();
        const rows = document.querySelectorAll('#agendaTable tbody tr');
        rows.forEach(row => {
            if (row.querySelector('td[colspan]')) return;
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    }
</script>
@endpush
