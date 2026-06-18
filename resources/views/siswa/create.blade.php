@extends('layouts.app')
@section('title', 'Tambah Data Siswa')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--single {
        border: 1.5px solid #e2e8f0 !important;
        border-radius: 12px !important;
        padding: 8px 12px !important;
        height: auto !important;
        font-size: 0.88rem;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: 0 !important;
        color: #1e293b !important;
        font-weight: 500;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 10px !important;
        right: 8px !important;
    }
    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #11998e !important;
        box-shadow: 0 0 0 4px rgba(17,153,142,0.1) !important;
    }
    .select2-dropdown {
        border: 1.5px solid #e2e8f0 !important;
        border-radius: 12px !important;
        box-shadow: 0 8px 30px rgba(0,0,0,0.08) !important;
    }
    .select2-results__option--highlighted.select2-results__option--selectable {
        background: #11998e !important;
    }
</style>
@endpush

@section('content')
<div class="create-page">
    <div class="hero-banner d-flex align-items-center gap-4">
        <div class="hero-icon">
            <i class="fa-solid fa-user-graduate"></i>
        </div>
        <div class="flex-grow-1">
            <h2>Tambah Data Siswa</h2>
            <p>Input data siswa baru ke dalam sistem</p>
            <div class="hero-badge">
                <i class="fa-solid fa-check-circle"></i> Pastikan NISN dan NIS tidak duplikat
            </div>
        </div>
    </div>

    <div class="form-steps">
        <span class="form-step active"><i class="fa fa-circle"></i> Data Siswa</span>
        <span class="form-step-line"></span>
        <span class="form-step"><i class="fa fa-circle"></i> Verifikasi</span>
    </div>

    <div class="container-fluid px-0">
    <form action="{{ route('admin.siswa.store') }}" method="POST">
        @csrf

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">1</div>
                <div>
                    <h6>Identitas Siswa</h6>
                    <small>Data identitas lengkap peserta didik</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib diisi</span>
            </div>

            <div class="mb-4 p-3" style="background:linear-gradient(135deg,rgba(17,153,142,0.04),rgba(56,239,125,0.04));border-radius:14px;border-left:3px solid #11998e;">
                <label class="form-label mb-2"><i class="fa fa-search"></i> Cari Data Siswa <small class="text-muted" style="font-weight:400;">(opsional — untuk prefill otomatis)</small></label>
                <select id="siswa_search" class="form-select w-full">
                    <option value="">Ketik nama atau NISN siswa</option>
                    @foreach($siswas ?? [] as $s)
                        <option value="{{ $s->id }}"
                            data-nama="{{ $s->nama_lengkap }}"
                            data-nis="{{ $s->nis }}"
                            data-kelas="{{ $s->kelas }}"
                            data-jurusan="{{ $s->jurusan }}">
                            {{ $s->nama_lengkap }} ({{ $s->nisn }}) — {{ $s->kelas }} {{ $s->jurusan }}
                        </option>
                    @endforeach
                </select>
                <div class="info-tip mt-2 mb-0" style="margin-top:8px !important;">
                    <i class="fa fa-lightbulb"></i>
                    <div class="info-tip-text">Pilih <strong>nama siswa</strong> dari daftar master data. NIS, Kelas, dan Jurusan akan terisi otomatis.</div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-id-card"></i> NISN <small class="text-danger">*</small></label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-id-card input-icon"></i>
                        <input type="text" name="nisn" id="field_nisn" class="form-control @error('nisn') is-invalid @enderror" placeholder="Nomor Induk Siswa Nasional" value="{{ old('nisn') }}" required maxlength="20">
                    </div>
                    @error('nisn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-id-card"></i> NIS</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-id-card input-icon"></i>
                        <input type="text" name="nis" id="field_nis" class="form-control @error('nis') is-invalid @enderror" placeholder="Nomor Induk Siswa (sekolah)" value="{{ old('nis') }}" maxlength="20">
                    </div>
                    @error('nis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-12">
                    <label class="form-label"><i class="fa fa-user"></i> Nama Lengkap <small class="text-danger">*</small></label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-user input-icon"></i>
                        <input type="text" name="nama_lengkap" id="field_nama" class="form-control @error('nama_lengkap') is-invalid @enderror" placeholder="Nama lengkap siswa" value="{{ old('nama_lengkap') }}" required>
                    </div>
                    @error('nama_lengkap')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-layer-group"></i> Kelas <small class="text-danger">*</small></label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-layer-group input-icon"></i>
                        <input type="text" name="kelas" id="field_kelas" class="form-control @error('kelas') is-invalid @enderror" placeholder="Contoh: XI" value="{{ old('kelas') }}" required>
                    </div>
                    @error('kelas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-book"></i> Jurusan <small class="text-danger">*</small></label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-book input-icon"></i>
                        <input type="text" name="jurusan" id="field_jurusan" class="form-control @error('jurusan') is-invalid @enderror" placeholder="Contoh: TKJ, RPL, FARMASI" value="{{ old('jurusan') }}" required>
                    </div>
                    @error('jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <input type="hidden" name="status_pkl" value="belum">
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn-save">
                <i class="fa fa-save"></i> Simpan Data Siswa
            </button>
            <a href="{{ route('admin.siswa.index') }}" class="btn btn-cancel">
                <i class="fa fa-times"></i> Batal
            </a>
        </div>
    </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    function setReadonly(ro) {
        ['nis','nama','kelas','jurusan'].forEach(function(k) {
            var el = document.getElementById('field_' + k);
            if (ro) {
                el.readOnly = true;
                el.classList.add('bg-gray-100', 'cursor-not-allowed');
            } else {
                el.readOnly = false;
                el.classList.remove('bg-gray-100', 'cursor-not-allowed');
            }
        });
    }

    function fillForm(opt) {
        if (!opt || !opt.value) {
            document.getElementById('field_nis').value = '';
            document.getElementById('field_nama').value = '';
            document.getElementById('field_kelas').value = '';
            document.getElementById('field_jurusan').value = '';
            setReadonly(false);
            return;
        }
        document.getElementById('field_nis').value = opt.getAttribute('data-nis') || '';
        document.getElementById('field_nama').value = opt.getAttribute('data-nama') || '';
        document.getElementById('field_kelas').value = opt.getAttribute('data-kelas') || '';
        document.getElementById('field_jurusan').value = opt.getAttribute('data-jurusan') || '';
        setReadonly(true);
    }

    $(document).ready(function() {
        $('#siswa_search').select2({
            placeholder: 'Cari nama atau NISN siswa',
            allowClear: true,
            width: '100%'
        });

        $('#siswa_search').on('change', function() {
            var opt = this.options[this.selectedIndex];
            fillForm(opt);
        });

        @if(old('nama_lengkap'))
            setReadonly(false);
        @endif
    });
</script>
@endpush
