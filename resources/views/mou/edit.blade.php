@extends('layouts.app')
@section('title', 'Edit MoU')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .file-current { display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 8px; background: rgba(239,68,68,0.06); color: #dc2626; font-size: 0.8rem; margin-top: 8px; }
</style>
@endpush

@section('content')
<div class="create-page">
    <div class="hero-banner d-flex align-items-center gap-4">
        <div class="hero-icon">
            <i class="fa-solid fa-file-contract"></i>
        </div>
        <div class="flex-grow-1">
            <h2>Edit MoU</h2>
            <p>Perbarui perjanjian kerjasama {{ $mou->nomor_mou }}</p>
            <div class="hero-badge">
                <i class="fa-solid fa-check-circle"></i> Perbarui data yang diperlukan
            </div>
        </div>
    </div>

    <div class="container-fluid px-0">
    <form action="{{ route('mou.update', $mou) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">1</div>
                <div>
                    <h6>Informasi Perjanjian</h6>
                    <small>Data mitra dan nomor perjanjian MoU</small>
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
                                <option value="{{ $d->id }}" {{ $mou->dudi_id == $d->id ? 'selected' : '' }}>{{ $d->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('dudi_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-hashtag"></i> Nomor MoU</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-hashtag input-icon"></i>
                        <input type="text" name="nomor_mou" class="form-control @error('nomor_mou') is-invalid @enderror" value="{{ $mou->nomor_mou }}" required>
                    </div>
                    @error('nomor_mou')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
                    <h6>Periode Kerjasama</h6>
                    <small>Tanggal mulai dan berakhir perjanjian</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib</span>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-play-circle"></i> Tanggal Mulai</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-play-circle input-icon"></i>
                        <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror" value="{{ old('tanggal_mulai', optional($mou)->tanggal_mulai ? \Carbon\Carbon::parse($mou->tanggal_mulai)->format('Y-m-d') : '') }}" required>
                    </div>
                    @error('tanggal_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-stop-circle"></i> Tanggal Berakhir</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-stop-circle input-icon"></i>
                        <input type="date" name="tanggal_berakhir" class="form-control @error('tanggal_berakhir') is-invalid @enderror" value="{{ old('tanggal_berakhir', optional($mou)->tanggal_berakhir ? \Carbon\Carbon::parse($mou->tanggal_berakhir)->format('Y-m-d') : '') }}" required>
                    </div>
                    @error('tanggal_berakhir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">4</div>
                <div>
                    <h6>Dokumen MoU</h6>
                    <small>Upload file PDF perjanjian</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib</span>
            </div>
            <div class="row g-4">
                <div class="col-12">
                    <label class="form-label"><i class="fa fa-file-pdf"></i> File PDF</label>
                    <div class="upload-box" id="uploadWrap">
                        <input type="file" name="file_pdf" accept=".pdf" id="filePdf">
                        <div class="upload-icon"><i class="fa fa-cloud-upload-alt"></i></div>
                        <div class="upload-text">Seret atau <strong>pilih file</strong> PDF baru (kosongkan jika tidak diubah)</div>
                        <small class="text-muted" id="fileName"></small>
                    </div>
                    @error('file_pdf')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @if($mou->file_pdf)
                        <div class="file-current">
                            <i class="fa fa-file-pdf"></i> {{ $mou->file_pdf }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn-save">
                <i class="fa fa-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('mou.index') }}" class="btn btn-cancel">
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
    document.getElementById('filePdf')?.addEventListener('change', function(e) {
        const wrap = document.getElementById('uploadWrap');
        const name = document.getElementById('fileName');
        if (this.files.length > 0) {
            wrap.classList.add('has-file');
            name.textContent = this.files[0].name;
        } else {
            wrap.classList.remove('has-file');
            name.textContent = '';
        }
    });
</script>
@endpush
