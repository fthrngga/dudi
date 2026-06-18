@extends('layouts.app')
@section('title', 'Tambah Kategori Kerja Sama')

@section('content')
<div class="create-page">
    <div class="hero-banner d-flex align-items-center gap-4">
        <div class="hero-icon">
            <i class="fa-solid fa-tags"></i>
        </div>
        <div class="flex-grow-1">
            <h2>Tambah Kategori Kerja Sama</h2>
            <p>Buat kategori baru untuk klasifikasi kerjasama mitra DUDI</p>
            <div class="hero-badge">
                <i class="fa-solid fa-check-circle"></i> Kategori digunakan untuk mengelompokkan MoU dan kegiatan
            </div>
        </div>
    </div>

    <div class="container-fluid px-0">
    <form action="{{ route('kategori-kerjasama.store') }}" method="POST">
        @csrf

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">1</div>
                <div>
                    <h6>Informasi Kategori</h6>
                    <small>Data identitas kategori kerjasama</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib diisi</span>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-tag"></i> Nama Kategori</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-tag input-icon"></i>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" placeholder="Contoh: PKL, Magang, Research" value="{{ old('nama') }}" required>
                    </div>
                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label"><i class="fa fa-align-left"></i> Deskripsi (opsional)</label>
                        <textarea name="deskripsi" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" rows="3" placeholder="Jelaskan kategori ini secara singkat">{{ old('deskripsi') }}</textarea>
                </div>
            </div>
            <div class="info-tip">
                <i class="fa fa-lightbulb"></i>
                <div class="info-tip-text">Buat <strong>nama kategori</strong> yang singkat dan mudah dipahami. Contoh: PKL, Magang, Penelitian, Pengabdian.</div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn-save">
                <i class="fa fa-save"></i> Simpan Kategori
            </button>
            <a href="{{ route('kategori-kerjasama.index') }}" class="btn btn-cancel">
                <i class="fa fa-times"></i> Batal
            </a>
        </div>
    </form>
    </div>
</div>
@endsection
