@extends('layouts.app')
@section('title', 'Edit Pembelajaran')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .input-group .form-control { border-radius: 12px 0 0 12px; }
    @media (max-width: 400px) {
        .input-group { flex-wrap: nowrap; }
        .input-group .form-control { min-width: 60px; }
    }
</style>
@endpush

@section('content')
<div class="create-page">
    <div class="hero-banner d-flex align-items-center gap-4">
        <div class="hero-icon">
            <i class="fa-solid fa-chalkboard-teacher"></i>
        </div>
        <div class="flex-grow-1">
            <h2>Edit Pelaksanaan Pembelajaran</h2>
            <p>Perbarui kegiatan pembelajaran {{ $pembelajaran->materi }}</p>
            <div class="hero-badge">
                <i class="fa-solid fa-check-circle"></i> Perbarui data yang diperlukan
            </div>
        </div>
    </div>

    <div class="container-fluid px-0">
    <form action="{{ route('pembelajaran.update', $pembelajaran) }}" method="POST">
        @csrf @method('PUT')

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">1</div>
                <div>
                    <h6>Mitra & Materi</h6>
                    <small>Data mitra dan kompetensi dasar pembelajaran</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib</span>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-building"></i> Mitra DUDI / Industri</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-building input-icon"></i>
                        <select name="dudi_id" class="form-select @error('dudi_id') is-invalid @enderror" required>
                            @foreach($dudi as $d)
                                <option value="{{ $d->id }}" {{ $pembelajaran->dudi_id == $d->id ? 'selected' : '' }}>{{ $d->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('dudi_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-book"></i> Kompetensi Dasar / Materi</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-book input-icon"></i>
                        <input type="text" name="materi" class="form-control @error('materi') is-invalid @enderror" value="{{ $pembelajaran->materi }}" required>
                    </div>
                    @error('materi')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
                    <h6>Instruktur & Alokasi Waktu</h6>
                    <small>Data instruktur dan durasi pembelajaran</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-info-circle"></i> Opsional</span>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-user-tie"></i> Nama Instruktur</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-user-tie input-icon"></i>
                        <input type="text" name="instruktur" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" value="{{ $pembelajaran->instruktur }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-clock"></i> Jumlah Jam Pelajaran</label>
                    <div class="input-group flex-nowrap" style="max-width:100%;">
                        <input type="number" name="jam_pelajaran" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" value="{{ $pembelajaran->jam_pelajaran }}" min="0" style="min-width:0;">
                        <span class="input-group-text" style="background: linear-gradient(135deg, var(--green), var(--green-light)); color: #fff; border: none; font-weight: 600; border-radius: 0 12px 12px 0; white-space:nowrap;">JP</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn-save">
                <i class="fa fa-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('pembelajaran.index') }}" class="btn btn-cancel">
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
