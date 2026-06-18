@extends('layouts.app')
@section('title', 'Detail Pembelajaran — ' . $pembelajaran->materi)

@push('styles')
<style>
    .badge-jp { padding: 8px 20px; border-radius: 50px; font-weight: 700; font-size: 1rem; background: rgba(17, 153, 142, 0.1); color: #0e8278; }
</style>
@endpush

@section('content')
<div class="profile-card mb-4">
    <div class="profile-header">
        <div class="d-flex align-items-center gap-4 position-relative" style="z-index: 1;">
            <div class="profile-avatar-icon"><i class="fa-solid fa-chalkboard-user"></i></div>
            <div class="text-white">
                <h3 class="fw-bold mb-1">{{ $pembelajaran->materi }}</h3>
                <div class="d-flex flex-wrap gap-3 align-items-center">
                    <span class="badge bg-white bg-opacity-25 text-white px-3 py-2 rounded-pill">
                        <i class="fa fa-building me-1"></i>{{ $pembelajaran->dudi->nama ?? '-' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="p-4">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card-stat h-100">
                    <h6 class="fw-bold mb-3" style="color: #11998e;"><i class="fa-regular fa-address-card me-2"></i>Detail Pembelajaran</h6>
                    <div class="d-flex flex-column gap-3">
                        <div>
                            <div class="info-label">Instruktur</div>
                            <div class="info-value">{{ $pembelajaran->instruktur ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="info-label">Jam Pelajaran</div>
                            <div class="info-value">{{ $pembelajaran->jam_pelajaran ?? '0' }} JP</div>
                        </div>
                        <div>
                            <div class="info-label">Mitra Industri</div>
                            <div class="info-value">{{ $pembelajaran->dudi->nama ?? '-' }}</div>
                            <small class="text-muted">{{ $pembelajaran->dudi->bidang_usaha ?? '' }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="card-stat text-center">
                            <div class="info-label mb-1">Total Jam Pelajaran</div>
                            <span class="badge-jp"><i class="fa fa-clock me-1"></i>{{ $pembelajaran->jam_pelajaran ?? 0 }} JP</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card-stat text-center">
                            <div class="info-label mb-1">Instruktur Tamu</div>
                            <div class="fw-bold" style="font-size: 1.1rem; color: #0f172a;">{{ $pembelajaran->instruktur ?? '-' }}</div>
                            <small class="text-muted">Dari industri mitra</small>
                        </div>
                    </div>
                </div>

                <div class="card-stat mb-4">
                    <h6 class="fw-bold mb-3" style="color: #11998e;"><i class="fa fa-tags me-2"></i>Kategori Kerja Sama</h6>
                    @php $warna = ['#11998e','#38ef7d','#667eea','#f59e0b','#dc2626','#8b5cf6','#ec4899','#14b8a6']; @endphp
                    <div>
                        <small class="text-muted fw-semibold">Kategori:</small>
                        <div class="d-flex flex-wrap gap-2 mt-1">
                            @forelse($pembelajaran->kategoriKerjasama as $i => $k)
                                <span class="badge-kerjasama-detail" style="background: {{ $warna[$i % count($warna)] }}15; color: {{ $warna[$i % count($warna)] }}; border: 1px solid {{ $warna[$i % count($warna)] }}30;">{{ $k->nama }}</span>
                            @empty
                                <span class="text-muted">-</span>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-3">
                    <a href="{{ route('pembelajaran.edit', $pembelajaran) }}" class="btn btn-gradient">
                        <i class="fa fa-edit me-2"></i> Edit Data
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4 p-4 mt-4">
    <a href="{{ route('pembelajaran.index') }}" class="btn btn-outline-secondary">
        <i class="fa fa-arrow-left me-2"></i> Kembali ke Pelaksanaan Pembelajaran
    </a>
</div>
@endsection


