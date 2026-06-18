@extends('layouts.app')
@section('title', 'Edit Penyelarasan Kurikulum')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@section('content')
<div class="create-page">
    <div class="hero-banner d-flex align-items-center gap-4">
        <div class="hero-icon">
            <i class="fa-solid fa-book"></i>
        </div>
        <div class="flex-grow-1">
            <h2>Edit Penyelarasan Kurikulum</h2>
            <p>Perbarui kegiatan {{ $kurikulum->judul_kegiatan }}</p>
            <div class="hero-badge">
                <i class="fa-solid fa-check-circle"></i> Perbarui data yang diperlukan
            </div>
        </div>
    </div>

    <div class="container-fluid px-0">
    <form action="{{ route('kurikulum.update', $kurikulum) }}" method="POST">
        @csrf @method('PUT')

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">1</div>
                <div>
                    <h6>Mitra & Kegiatan</h6>
                    <small>Data mitra dan judul kegiatan penyelarasan</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib</span>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-building"></i> Mitra DUDI</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-building input-icon"></i>
                        <select name="dudi_id" class="form-select @error('dudi_id') is-invalid @enderror" required>
                            @foreach($dudi as $d)
                                <option value="{{ $d->id }}" {{ $kurikulum->dudi_id == $d->id ? 'selected' : '' }}>{{ $d->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('dudi_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-graduation-cap"></i> Judul Kegiatan</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-graduation-cap input-icon"></i>
                        <input type="text" name="judul_kegiatan" class="form-control @error('judul_kegiatan') is-invalid @enderror" value="{{ $kurikulum->judul_kegiatan }}" required>
                    </div>
                    @error('judul_kegiatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">2</div>
                <div>
                    <h6>Kategori Kerja Sama</h6>
                    <small>Pilih kategori kerjasama yang sesuai</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib</span>
            </div>
            <div class="row g-4">
                <div class="col-12">
                    <label class="form-label"><i class="fa fa-tags"></i> Kategori Kerja Sama</label>
                    <select name="kategori_kerjasama[]" class="form-select select2-multi @error('kategori_kerjasama') is-invalid @enderror" multiple required>
                        @foreach($kategoriKerjasama as $k)
                            <option value="{{ $k->id }}" {{ in_array($k->id, $selectedIds) ? 'selected' : '' }}>{{ $k->nama }}</option>
                        @endforeach
                    </select>
                    @error('kategori_kerjasama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">3</div>
                <div>
                    <h6>Waktu Pelaksanaan</h6>
                    <small>Tanggal pelaksanaan kegiatan penyelarasan</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib</span>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-calendar-day"></i> Tanggal Pelaksanaan</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-calendar-day input-icon"></i>
                        <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ $kurikulum->tanggal }}" required>
                    </div>
                    @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">4</div>
                <div>
                    <h6>Detail Penyelarasan</h6>
                    <small>Deskripsi perubahan kurikulum yang dilakukan</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib</span>
            </div>
            <div class="row g-4">
                <div class="col-12">
                    <label class="form-label"><i class="fa fa-align-left"></i> Deskripsi Perubahan</label>
                    <textarea name="deskripsi" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" rows="4">{{ $kurikulum->deskripsi }}</textarea>
                </div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn-save">
                <i class="fa fa-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('kurikulum.index') }}" class="btn btn-cancel">
                <i class="fa fa-times"></i> Batal
            </a>
        </div>
    </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2-multi').select2({
            placeholder: 'Pilih kategori kerjasama...',
            allowClear: true,
            width: '100%',
            language: { noResults: function() { return 'Kategori tidak ditemukan'; } }
        });
    });
</script>
@endpush
