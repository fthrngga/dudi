@extends('layouts.app')
@section('title', $kategoriKerjasama->nama)

@section('content')
<div class="profile-card">
    <div class="profile-header">
        <div class="d-flex align-items-center gap-4 position-relative" style="z-index: 1;">
            <div class="profile-avatar-icon"><i class="fa-solid fa-tags"></i></div>
            <div class="text-white">
                <h3 class="fw-bold mb-1">{{ $kategoriKerjasama->nama }}</h3>
                <div class="d-flex flex-wrap gap-3 align-items-center">
                    <span class="badge bg-white bg-opacity-25 text-white px-3 py-2 rounded-pill">
                        <i class="fa fa-tag me-1"></i>Kategori
                    </span>
                    <span class="badge bg-white bg-opacity-25 text-white px-3 py-2 rounded-pill">
                        <i class="fa-regular fa-calendar me-1"></i>{{ $kategoriKerjasama->created_at->format('d M Y') }}
                    </span>
                    <span class="badge bg-white bg-opacity-25 text-white px-3 py-2 rounded-pill">
                        <i class="fa-regular fa-clock me-1"></i>{{ $kategoriKerjasama->updated_at->diffForHumans() }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="p-4">
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card-stat text-center">
                    <div class="d-flex justify-content-center mb-2">
                        <div class="icon-box" style="width: 44px; height: 44px; background: rgba(17,153,142,0.1); color: #11998e; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fa fa-file-contract"></i>
                        </div>
                    </div>
                    <div style="font-size: 1.8rem; font-weight: 800; color: #11998e; line-height: 1.2;">{{ $kategoriKerjasama->mous_count }}</div>
                    <div class="info-label justify-content-center">MoU Terkait</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-stat text-center">
                    <div class="d-flex justify-content-center mb-2">
                        <div class="icon-box" style="width: 44px; height: 44px; background: rgba(56,239,125,0.12); color: #0e8278; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fa fa-book"></i>
                        </div>
                    </div>
                    <div style="font-size: 1.8rem; font-weight: 800; color: #11998e; line-height: 1.2;">{{ $kategoriKerjasama->kurikulums_count }}</div>
                    <div class="info-label justify-content-center">Kurikulum Terkait</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-stat text-center">
                    <div class="d-flex justify-content-center mb-2">
                        <div class="icon-box" style="width: 44px; height: 44px; background: rgba(102,126,234,0.1); color: #667eea; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fa fa-chalkboard"></i>
                        </div>
                    </div>
                    <div style="font-size: 1.8rem; font-weight: 800; color: #11998e; line-height: 1.2;">{{ $kategoriKerjasama->pembelajarans_count }}</div>
                    <div class="info-label justify-content-center">Pembelajaran Terkait</div>
                </div>
            </div>
        </div>

        <div class="card-stat mb-4">
            <h6 class="fw-bold mb-2" style="color: #11998e;"><i class="fa fa-align-left me-2"></i>Deskripsi</h6>
            <p class="text-muted mb-0" style="font-size: 0.92rem; line-height: 1.7;">{{ $kategoriKerjasama->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
        </div>

        <div class="d-flex gap-2 mt-3">
            <a href="{{ route('kategori-kerjasama.edit', $kategoriKerjasama) }}" class="btn btn-gradient text-white">
                <i class="fa fa-edit me-2"></i> Edit Kategori
            </a>
            <a href="{{ route('kategori-kerjasama.index') }}" class="btn btn-outline-secondary">
                <i class="fa fa-arrow-left me-2"></i> Kembali
            </a>
        </div>
    </div>
</div>
@endsection
