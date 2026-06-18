@extends('layouts.app')
@section('title', 'Edit Kategori Kerja Sama')

@section('content')
<div class="create-page">
    <div class="hero-banner d-flex align-items-center gap-4">
        <div class="hero-icon">
            <i class="fa-solid fa-tags"></i>
        </div>
        <div class="flex-grow-1">
            <h2>Edit Kategori Kerja Sama</h2>
            <p>Perbarui kategori {{ $kategoriKerjasama->nama }}</p>
            <div class="hero-badge">
                <i class="fa-solid fa-check-circle"></i> Perbarui data yang diperlukan
            </div>
        </div>
    </div>

    <div class="container-fluid px-0">
    <form action="{{ route('kategori-kerjasama.update', $kategoriKerjasama) }}" method="POST">
        @csrf @method('PUT')

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">1</div>
                <div>
                    <h6>Informasi Kategori</h6>
                    <small>Data dasar kategori kerja sama</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib</span>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-tag"></i> Nama Kategori</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-tag input-icon"></i>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ $kategoriKerjasama->nama }}" required>
                    </div>
                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label"><i class="fa fa-align-left"></i> Deskripsi</label>
                    <textarea name="deskripsi" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" rows="3">{{ $kategoriKerjasama->deskripsi }}</textarea>
                </div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn-save">
                <i class="fa fa-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('kategori-kerjasama.index') }}" class="btn btn-cancel">
                <i class="fa fa-times"></i> Batal
            </a>
        </div>
    </form>
    </div>
</div>
@endsection
