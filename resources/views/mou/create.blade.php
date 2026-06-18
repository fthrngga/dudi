@extends('layouts.app')
@section('title', 'Tambah MoU')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush



@section('content')
<div class="create-page">
    <div class="hero-banner d-flex align-items-center gap-4">
        <div class="hero-icon">
            <i class="fa-solid fa-file-contract"></i>
        </div>
        <div class="flex-grow-1">
            <h2>Tambah MoU Baru</h2>
            <p>Catat perjanjian kerjasama dengan mitra DUDI</p>
            <div class="hero-badge">
                <i class="fa-solid fa-check-circle"></i> Pastikan data periode dan nomor MoU sesuai
            </div>
        </div>
    </div>

    <div class="form-steps">
        <span class="form-step active"><i class="fa fa-circle"></i> Perjanjian</span>
        <span class="form-step-line"></span>
        <span class="form-step"><i class="fa fa-circle"></i> Kategori</span>
        <span class="form-step-line"></span>
        <span class="form-step"><i class="fa fa-circle"></i> Periode</span>
        <span class="form-step-line"></span>
        <span class="form-step"><i class="fa fa-circle"></i> Dokumen</span>
    </div>

    <div class="container-fluid px-0">
    <form action="{{ route('mou.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">1</div>
                <div>
                    <h6>Informasi Perjanjian</h6>
                    <small>Mitra dan identitas dokumen MoU</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib diisi</span>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-building"></i> Mitra DUDI</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-building input-icon"></i>
                        <select name="dudi_id" class="form-select @error('dudi_id') is-invalid @enderror w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" required>
                            <option value="">Pilih Mitra</option>
                            @foreach($dudi as $d)
                                <option value="{{ $d->id }}" {{ old('dudi_id') == $d->id ? 'selected' : '' }}>{{ $d->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('dudi_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-hashtag"></i> Nomor MoU</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-hashtag input-icon"></i>
                        <input type="text" name="nomor_mou" class="form-control @error('nomor_mou') is-invalid @enderror w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" placeholder="Contoh: 001/MOU-SMK2/V/2024" value="{{ old('nomor_mou') }}" required>
                    </div>
                    @error('nomor_mou')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="info-tip">
                <i class="fa fa-lightbulb"></i>
                <div class="info-tip-text">Gunakan format penomoran MoU yang konsisten, misalnya <strong>001/MOU-SMK2/V/2024</strong> untuk memudahkan pencarian.</div>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">2</div>
                <div>
                    <h6>Kategori Kerja Sama</h6>
                    <small>Pilih satu atau lebih kategori kerjasama yang berlaku</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib diisi</span>
            </div>
            <div class="row g-4">
                <div class="col-12">
                    <label class="form-label"><i class="fa fa-tags"></i> Kategori Kerja Sama</label>
                    <select name="kategori_kerjasama[]" class="form-select select2-multi @error('kategori_kerjasama') is-invalid @enderror w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" multiple required>
                        @foreach($kategoriKerjasama as $k)
                            <option value="{{ $k->id }}" {{ in_array($k->id, old('kategori_kerjasama', [])) ? 'selected' : '' }}>{{ $k->nama }}</option>
                        @endforeach
                    </select>
                    @error('kategori_kerjasama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="info-tip">
                <i class="fa fa-lightbulb"></i>
                <div class="info-tip-text">Pilih <strong>kategori kerja sama</strong> yang sesuai dengan ruang lingkup perjanjian.</div>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">3</div>
                <div>
                    <h6>Periode Kerjasama</h6>
                    <small>Rentang waktu berlaku MoU</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib diisi</span>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-play-circle"></i> Tanggal Mulai</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-play-circle input-icon"></i>
                        <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror w-full px-4 py-2.5 bg-gray-50 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" value="{{ old('tanggal_mulai') }}" required>
                    </div>
                    @error('tanggal_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-stop-circle"></i> Tanggal Berakhir</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-stop-circle input-icon"></i>
                        <input type="date" name="tanggal_berakhir" class="form-control @error('tanggal_berakhir') is-invalid @enderror w-full px-4 py-2.5 bg-gray-50 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" value="{{ old('tanggal_berakhir') }}" required>
                    </div>
                    @error('tanggal_berakhir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="info-tip">
                <i class="fa fa-lightbulb"></i>
                <div class="info-tip-text">Pastikan <strong>tanggal berakhir</strong> tidak lebih awal dari tanggal mulai. MoU umumnya berlaku 1-3 tahun.</div>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">4</div>
                <div>
                    <h6>Dokumen MoU</h6>
                    <small>Upload file perjanjian yang telah ditandatangani</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-info-circle"></i> Opsional</span>
            </div>
            <div class="row g-4">
                <div class="col-12">
                    <label class="form-label"><i class="fa fa-file-pdf"></i> File PDF (opsional)</label>
                    <div class="upload-box" id="uploadWrap">
                        <input type="file" name="file_pdf" accept=".pdf" id="filePdf">
                        <div class="upload-icon"><i class="fa fa-cloud-upload-alt"></i></div>
                        <div class="upload-text">Seret atau <strong>pilih file</strong> PDF MoU</div>
                        <div class="file-hint">Format: PDF — Maks: 2MB</div>
                        <div class="file-name" id="fileName"></div>
                    </div>
                    @error('file_pdf')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn-save">
                <i class="fa fa-save"></i> Simpan MoU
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
            name.textContent = 'Terpilih: ' + this.files[0].name;
        } else {
            wrap.classList.remove('has-file');
            name.textContent = '';
        }
    });
</script>
@endpush
