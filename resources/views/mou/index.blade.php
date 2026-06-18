@extends('layouts.app')
@section('title', 'Data MoU')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold m-0 text-dark">Data MoU</h5>
        <small class="text-muted">{{ $mou->count() }} perjanjian kerjasama terdaftar</small>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <div class="search-wrap">
            <i class="fa fa-search"></i>
            <input type="text" id="searchInput" class="search-box" placeholder="Cari MoU..." onkeyup="filterTable()">
        </div>
        <a href="{{ route('mou.create') }}" class="btn btn-gradient text-white">
            <i class="fa fa-plus me-2"></i>Tambah MoU Baru
        </a>
        <a href="{{ route('mou.cetakPdf') }}" target="_blank" class="btn btn-pdf" style="padding: 9px 18px;">
            <i class="fa fa-file-pdf me-2"></i> Cetak PDF
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon bg-soft-green"><i class="fa-solid fa-file-signature text-success"></i></div>
                <div>
                    <div class="stats-number">{{ $mou->count() }}</div>
                    <div class="stats-label">Total MoU</div>
                </div>
            </div>
            <div class="stats-card-footer">
                <span class="stats-badge"><i class="fa fa-circle"></i> Perjanjian</span>
                <i class="fa fa-arrow-right stats-arrow"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon" style="background: rgba(56, 239, 125, 0.15);"><i class="fa-solid fa-check-circle" style="color: #0e8278;"></i></div>
                <div>
                    <div class="stats-number">{{ $totalAktif }}</div>
                    <div class="stats-label">MoU Aktif</div>
                </div>
            </div>
            <div class="stats-card-footer">
                <span class="stats-badge"><i class="fa fa-circle"></i> Status aktif</span>
                <i class="fa fa-arrow-right stats-arrow"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon" style="background: rgba(251, 191, 36, 0.15);"><i class="fa-solid fa-clock" style="color: #b8860b;"></i></div>
                <div>
                    <div class="stats-number">{{ $totalAkanBerakhir }}</div>
                    <div class="stats-label">Akan Berakhir</div>
                </div>
            </div>
            <div class="stats-card-footer">
                <span class="stats-badge"><i class="fa fa-circle"></i> Perlu perpanjang</span>
                <i class="fa fa-arrow-right stats-arrow"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon" style="background: rgba(100, 116, 139, 0.1);"><i class="fa-solid fa-handshake" style="color: #64748b;"></i></div>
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
        <table class="data-table" id="mouTable">
            <thead>
                <tr>
                    <th class="text-center" style="width:50px;">#</th>
                    <th style="min-width:150px;">Mitra DUDI</th>
                    <th style="min-width:140px;">Nomor MoU</th>
                    <th style="width:150px;">Periode</th>
                    <th style="min-width:140px;">Kategori</th>
                    <th style="width:100px;">Status</th>
                    <th style="width:80px;">Dokumen</th>
                    <th class="text-center" style="width:130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mou as $item)
                @php
                    $sisa = \Carbon\Carbon::parse($item->tanggal_berakhir)->diffInDays(now(), false);
                    $statusClass = $item->status_mou == 'Aktif' ? 'aktif' : ($item->status_mou == 'Akan Berakhir' ? 'akan-berakhir' : 'berakhir');
                    $warna = ['#11998e', '#38ef7d', '#667eea', '#f59e0b', '#dc2626', '#8b5cf6', '#ec4899', '#14b8a6'];
                @endphp
                <tr>
                    <td class="text-center text-muted fw-bold">{{ $loop->iteration }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-soft-green d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px;">
                                <i class="fa-solid fa-handshake text-success"></i>
                            </div>
                            <span class="fw-bold text-dark">{{ $item->dudi->nama ?? '-' }}</span>
                        </div>
                    </td>
                    <td><span class="text-dark fw-semibold" style="font-size: 0.82rem;">{{ $item->nomor_mou }}</span></td>
                    <td style="font-size: 0.8rem; white-space: nowrap;">
                        <span class="text-dark">{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d/m/Y') }}</span>
                        <small class="text-muted"> — {{ \Carbon\Carbon::parse($item->tanggal_berakhir)->format('d/m/Y') }}</small>
                    </td>
                    <td>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach($item->kategoriKerjasama as $i => $k)
                                <span class="badge-kerjasama" style="background: {{ $warna[$i % count($warna)] }}15; color: {{ $warna[$i % count($warna)] }}; border: 1px solid {{ $warna[$i % count($warna)] }}30;">{{ $k->nama }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td>
                        <span class="badge-status {{ $statusClass }}">
                            <i class="fa fa-circle" style="font-size: 0.45rem;"></i> {{ $item->status_mou }}
                        </span>
                    </td>
                    <td>
                        @if($item->file_pdf)
                            <a href="{{ asset('storage/'.$item->file_pdf) }}" target="_blank" class="link-pdf">
                                <i class="fa fa-file-pdf"></i> Lihat PDF
                            </a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="action-group">
                            <a href="{{ route('mou.show', $item) }}" class="btn-icon-action btn-icon-view" title="Detail">
                                <i class="fa fa-eye"></i>
                            </a>
                            <a href="{{ route('mou.edit', $item) }}" class="btn-icon-action btn-icon-edit" title="Edit">
                                <i class="fa fa-edit"></i>
                            </a>
                            <form action="{{ route('mou.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin hapus MoU {{ $item->nomor_mou }}?')">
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
                        <i class="fa fa-file-contract fa-3x text-muted mb-3" style="opacity: 0.3;"></i>
                        <p class="text-muted mb-0">Belum ada data MoU.</p>
                        <a href="{{ route('mou.create') }}" class="btn btn-sm btn-success mt-2">Tambah MoU</a>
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
        const rows = document.querySelectorAll('#mouTable tbody tr');
        rows.forEach(row => {
            if (row.querySelector('td[colspan]')) return;
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    }
</script>
@endpush
