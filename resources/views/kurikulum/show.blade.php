@extends('layouts.app')
@section('title', 'Detail Kurikulum — ' . $kurikulum->judul_kegiatan)

@section('content')
<div class="profile-card mb-4">
    <div class="profile-header">
        <div class="d-flex align-items-center gap-4 position-relative" style="z-index: 1;">
            <div class="profile-avatar-icon"><i class="fa-solid fa-book-open"></i></div>
            <div class="text-white">
                <h3 class="fw-bold mb-1">{{ $kurikulum->judul_kegiatan }}</h3>
                <div class="d-flex flex-wrap gap-3 align-items-center">
                    <span class="badge bg-white bg-opacity-25 text-white px-3 py-2 rounded-pill">
                        <i class="fa fa-building me-1"></i>{{ $kurikulum->dudi->nama ?? '-' }}
                    </span>
                    <span class="badge bg-white bg-opacity-25 text-white px-3 py-2 rounded-pill">
                        <i class="fa-regular fa-calendar me-1"></i>{{ \Carbon\Carbon::parse($kurikulum->tanggal)->format('d M Y') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="p-4">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card-stat h-100">
                    <h6 class="fw-bold mb-3" style="color: #11998e;"><i class="fa-regular fa-building me-2"></i>Informasi Mitra</h6>
                    <div class="d-flex flex-column gap-3">
                        <div>
                            <div class="info-label">Nama Mitra</div>
                            <div class="info-value">{{ $kurikulum->dudi->nama ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="info-label">Bidang Usaha</div>
                            <div class="info-value">{{ $kurikulum->dudi->bidang_usaha ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="info-label">Jenis</div>
                            <div class="info-value">{{ $kurikulum->dudi->jenis ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card-stat mb-4">
                    <h6 class="fw-bold mb-2" style="color: #11998e;"><i class="fa fa-align-left me-2"></i>Deskripsi Kegiatan</h6>
                    <p class="text-muted mb-0" style="font-size: 0.92rem; line-height: 1.7;">{{ $kurikulum->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
                </div>

                <div class="card-stat mb-4">
                    <h6 class="fw-bold mb-3" style="color: #11998e;"><i class="fa fa-tags me-2"></i>Kategori Kerja Sama</h6>
                    @php $warna = ['#11998e','#38ef7d','#667eea','#f59e0b','#dc2626','#8b5cf6','#ec4899','#14b8a6']; @endphp
                    <div>
                        <small class="text-muted fw-semibold">Kategori:</small>
                        <div class="d-flex flex-wrap gap-2 mt-1">
                            @forelse($kurikulum->kategoriKerjasama as $i => $k)
                                <span class="badge-kerjasama-detail" style="background: {{ $warna[$i % count($warna)] }}15; color: {{ $warna[$i % count($warna)] }}; border: 1px solid {{ $warna[$i % count($warna)] }}30;">{{ $k->nama }}</span>
                            @empty
                                <span class="text-muted">-</span>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-3">
                    <a href="{{ route('kurikulum.edit', $kurikulum) }}" class="btn btn-gradient">
                        <i class="fa fa-edit me-2"></i> Edit Data
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4 p-4 mt-4">
    <a href="{{ route('kurikulum.index') }}" class="btn btn-outline-secondary">
        <i class="fa fa-arrow-left me-2"></i> Kembali ke Penyelarasan Kurikulum
    </a>
</div>
@endsection


