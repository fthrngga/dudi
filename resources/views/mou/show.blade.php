@extends('layouts.app')
@section('title', 'Detail MoU — ' . $mou->nomor_mou)

@section('content')
<div class="profile-card mb-4">
    <div class="profile-header">
        <div class="d-flex align-items-center gap-4 position-relative" style="z-index: 1;">
            <div class="profile-avatar-icon"><i class="fa-regular fa-file-lines"></i></div>
            <div class="text-white">
                <h3 class="fw-bold mb-1">{{ $mou->nomor_mou }}</h3>
                <div class="d-flex flex-wrap gap-3 align-items-center">
                    <span class="badge bg-white bg-opacity-25 text-white px-3 py-2 rounded-pill">
                        <i class="fa fa-building me-1"></i>{{ $mou->dudi->nama ?? '-' }}
                    </span>
                    @php
                        $warnaStatus = $mou->status_mou == 'Aktif' ? '#11998e' : ($mou->status_mou == 'Akan Berakhir' ? '#f59e0b' : '#dc2626');
                    @endphp
                    <span class="badge px-3 py-2 rounded-pill" style="background: {{ $warnaStatus }}; color: #fff;">
                        <i class="fa fa-circle me-1" style="font-size: 0.5rem;"></i>{{ $mou->status_mou }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="p-4">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card-stat h-100">
                    <h6 class="fw-bold mb-3" style="color: #11998e;"><i class="fa-regular fa-calendar me-2"></i>Periode MoU</h6>
                    <div class="d-flex flex-column gap-3">
                        <div>
                            <div class="info-label">Tanggal Mulai</div>
                            <div class="info-value">{{ \Carbon\Carbon::parse($mou->tanggal_mulai)->format('d F Y') }}</div>
                        </div>
                        <div>
                            <div class="info-label">Tanggal Berakhir</div>
                            <div class="info-value">{{ \Carbon\Carbon::parse($mou->tanggal_berakhir)->format('d F Y') }}</div>
                        </div>
                        <div>
                            <div class="info-label">Sisa Waktu</div>
                            @php
                                $sisa = \Carbon\Carbon::now()->diffInDays($mou->tanggal_berakhir, false);
                            @endphp
                            <div class="info-value {{ $sisa > 30 ? 'text-success' : ($sisa > 0 ? 'text-warning' : 'text-danger') }}">
                                {{ $sisa > 0 ? $sisa . ' Hari' : 'Berakhir' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="card-stat text-center">
                            <div class="info-label mb-1">Status MoU</div>
                            <div class="display-6 fw-bold" style="font-size: 1.8rem; color: {{ $mou->status_mou == 'Aktif' ? '#11998e' : ($mou->status_mou == 'Akan Berakhir' ? '#f59e0b' : '#dc2626') }};">
                                <i class="fa fa-circle" style="font-size: 0.5rem; vertical-align: middle;"></i> {{ $mou->status_mou }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card-stat text-center">
                            <div class="info-label mb-1">Mitra DUDI</div>
                            <div class="fw-bold" style="font-size: 1.1rem; color: #0f172a;">{{ $mou->dudi->nama ?? '-' }}</div>
                            <small class="text-muted">{{ $mou->dudi->bidang_usaha ?? '' }}</small>
                        </div>
                    </div>
                </div>

                <div class="card-stat mb-4">
                    <h6 class="fw-bold mb-3" style="color: #11998e;"><i class="fa fa-tags me-2"></i>Kategori Kerja Sama</h6>
                    @php $warna = ['#11998e','#38ef7d','#667eea','#f59e0b','#dc2626','#8b5cf6','#ec4899','#14b8a6']; @endphp
                    <div>
                        <small class="text-muted fw-semibold">Kategori:</small>
                        <div class="d-flex flex-wrap gap-2 mt-1">
                            @forelse($mou->kategoriKerjasama as $i => $k)
                                <span class="badge-kerjasama-detail" style="background: {{ $warna[$i % count($warna)] }}15; color: {{ $warna[$i % count($warna)] }}; border: 1px solid {{ $warna[$i % count($warna)] }}30;">{{ $k->nama }}</span>
                            @empty
                                <span class="text-muted">-</span>
                            @endforelse
                        </div>
                    </div>
                </div>

                @if($mou->file_pdf)
                <div class="card-stat mb-4">
                    <h6 class="fw-bold mb-2" style="color: #11998e;"><i class="fa fa-file-pdf me-2"></i>Dokumen MoU</h6>
                    <div class="mb-3">
                        <iframe src="{{ asset('storage/'.$mou->file_pdf) }}" style="width:100%;height:400px;border:1px solid #e2e8f0;border-radius:12px;"></iframe>
                    </div>
                    <a href="{{ asset('storage/'.$mou->file_pdf) }}" target="_blank" class="btn-pdf">
                        <i class="fa fa-download me-2"></i> Unduh PDF
                    </a>
                </div>
                @endif

                <div class="d-flex gap-2 mt-3 flex-wrap">
                    @if($mou->dudi && $mou->dudi->whatsapp_pic)
                    <a href="https://wa.me/{{ $mou->dudi->whatsapp_pic }}" target="_blank" class="btn btn-gradient">
                        <i class="fa-brands fa-whatsapp me-2"></i> Chat PIC
                    </a>
                    @endif
                    <a href="{{ route('mou.edit', $mou) }}" class="btn btn-gradient">
                        <i class="fa fa-edit me-2"></i> Edit Data
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===== AGENDA KEGIATAN ===== --}}
<div class="card shadow-sm border-0 rounded-4 p-4 mt-4">
    <div class="d-flex align-items-center mb-3">
        <h6 class="fw-bold m-0" style="color:#11998e;"><i class="fa-solid fa-calendar-check me-2"></i>Agenda Kegiatan Terkait</h6>
        <a href="{{ route('agenda-kegiatan.create') }}?mou_id={{ $mou->id }}" class="action-pill ms-auto" style="font-size:0.7rem;font-weight:700;padding:5px 16px;border-radius:30px;background:rgba(17,153,142,0.08);color:#11998e;border:1px solid rgba(17,153,142,0.15);text-decoration:none;">
            <i class="fa fa-plus"></i> Tambah
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle" style="font-size:0.82rem;">
            <thead class="table-light">
                <tr>
                    <th class="fw-bold text-white small">Kegiatan</th>
                    <th class="fw-bold text-white small" style="width:100px;">Tanggal</th>
                    <th class="fw-bold text-white small" style="width:90px;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mou->agendaKegiatans as $a)
                <tr>
                    <td><span class="fw-bold small">{{ $a->jenis_kegiatan }}</span></td>
                    <td><small class="text-muted">{{ \Carbon\Carbon::parse($a->tanggal)->format('d/m/Y') }}</small></td>
                    <td><span class="badge-status {{ $a->status }}" style="font-size:0.6rem;">{{ ucfirst($a->status) }}</span></td>
                </tr>
                @empty
                <tr><td colspan="3" class="text-center text-muted py-3">Belum ada kegiatan untuk MoU ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ===== SERAPAN LULUSAN ===== --}}
<div class="card shadow-sm border-0 rounded-4 p-4 mt-4">
    <div class="d-flex align-items-center mb-3">
        <h6 class="fw-bold m-0" style="color:#11998e;"><i class="fa-solid fa-user-graduate me-2"></i>Serapan Lulusan Terkait</h6>
        <a href="{{ route('serapan-lulusan.create') }}?mou_id={{ $mou->id }}" class="action-pill ms-auto" style="font-size:0.7rem;font-weight:700;padding:5px 16px;border-radius:30px;background:rgba(17,153,142,0.08);color:#11998e;border:1px solid rgba(17,153,142,0.15);text-decoration:none;">
            <i class="fa fa-plus"></i> Tambah
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle" style="font-size:0.82rem;">
            <thead class="table-light">
                <tr>
                    <th class="fw-bold text-white small">Nama Alumni</th>
                    <th class="fw-bold text-white small" style="width:100px;">Jurusan</th>
                    <th class="fw-bold text-white small" style="width:80px;">Lulus</th>
                    <th class="fw-bold text-white small" style="width:120px;">Posisi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mou->serapanLulusans as $s)
                <tr>
                    <td><span class="fw-bold small">{{ $s->nama_alumni }}</span></td>
                    <td><span class="text-muted">{{ $s->jurusan ?? '-' }}</span></td>
                    <td><span class="fw-semibold">{{ $s->tahun_lulus ?? '-' }}</span></td>
                    <td><span class="text-muted">{{ $s->posisi ?? '-' }}</span></td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-3">Belum ada alumni terkait MoU ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ===== BEASISWA ===== --}}
<div class="card shadow-sm border-0 rounded-4 p-4 mt-4">
    <div class="d-flex align-items-center mb-3">
        <h6 class="fw-bold m-0" style="color:#11998e;"><i class="fa-solid fa-graduation-cap me-2"></i>Beasiswa Terkait</h6>
        <a href="{{ route('beasiswa.create') }}?mou_id={{ $mou->id }}" class="action-pill ms-auto" style="font-size:0.7rem;font-weight:700;padding:5px 16px;border-radius:30px;background:rgba(17,153,142,0.08);color:#11998e;border:1px solid rgba(17,153,142,0.15);text-decoration:none;">
            <i class="fa fa-plus"></i> Tambah
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle" style="font-size:0.82rem;">
            <thead class="table-light">
                <tr>
                    <th class="fw-bold text-white small">Nama Siswa</th>
                    <th class="fw-bold text-white small" style="width:130px;">Nominal</th>
                    <th class="fw-bold text-white small" style="width:90px;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mou->beasiswas as $b)
                <tr>
                    <td><span class="fw-bold small">{{ $b->nama_siswa }}</span></td>
                    <td><span class="fw-bold text-success">Rp{{ number_format($b->nominal, 0, ',', '.') }}</span></td>
                    <td><span class="badge-status {{ $b->status_beasiswa }}" style="font-size:0.6rem;">{{ ucfirst($b->status_beasiswa) }}</span></td>
                </tr>
                @empty
                <tr><td colspan="3" class="text-center text-muted py-3">Belum ada beasiswa terkait MoU ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .action-pill:hover { background:#11998e;color:#fff !important;border-color:#11998e; }
    .badge-status.terlaksana { background:rgba(56,239,125,0.15);color:#0e8278; }
    .badge-status.rencana { background:rgba(251,191,36,0.15);color:#92400e; }
    .badge-status.aktif { background:rgba(56,239,125,0.15);color:#0e8278; }
    .badge-status.selesai { background:rgba(59,130,246,0.12);color:#2563eb; }
</style>

<div class="card shadow-sm border-0 rounded-4 p-4 mt-4">
    <h6 class="fw-bold mb-3" style="color: #11998e;"><i class="fa fa-arrow-left me-2"></i>Navigasi</h6>
    <a href="{{ route('mou.index') }}" class="btn btn-outline-secondary">
        <i class="fa fa-arrow-left me-2"></i> Kembali ke Data MoU
    </a>
</div>
@endsection


