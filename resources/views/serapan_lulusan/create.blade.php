@extends('layouts.app')
@section('title', 'Tambah Serapan Lulusan')

@section('content')
<div class="create-page">
    <div class="hero-banner d-flex align-items-center gap-4">
        <div class="hero-icon">
            <i class="fa-solid fa-user-graduate"></i>
        </div>
        <div class="flex-grow-1">
            <h2>Tambah Serapan Lulusan</h2>
            <p>Catat alumni yang bekerja di mitra DUDI</p>
            <div class="hero-badge">
                <i class="fa-solid fa-check-circle"></i> Data alumni yang terserap di industri mitra
            </div>
        </div>
    </div>

    <div class="container-fluid px-0">
    <form action="{{ route('serapan-lulusan.store') }}" method="POST">
        @csrf

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">1</div>
                <div>
                    <h6>Data Alumni</h6>
                    <small>Informasi lengkap alumni yang terserap</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib diisi</span>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-user"></i> Nama Lengkap Alumni</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-user input-icon"></i>
                        <input type="text" name="nama_alumni" class="form-control @error('nama_alumni') is-invalid @enderror" placeholder="Nama alumni" value="{{ old('nama_alumni') }}" required>
                    </div>
                    @error('nama_alumni')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-book"></i> Jurusan</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-book input-icon"></i>
                        <input type="text" name="jurusan" class="form-control @error('jurusan') is-invalid @enderror" placeholder="Contoh: TKJ, Farmasi, AKL" value="{{ old('jurusan') }}">
                    </div>
                    @error('jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-calendar-alt"></i> Tahun Lulus</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-calendar-alt input-icon"></i>
                        <input type="text" name="tahun_lulus" class="form-control @error('tahun_lulus') is-invalid @enderror" placeholder="Contoh: 2026" value="{{ old('tahun_lulus') }}">
                    </div>
                    @error('tahun_lulus')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-briefcase"></i> Posisi / Jabatan</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-briefcase input-icon"></i>
                        <input type="text" name="posisi" class="form-control @error('posisi') is-invalid @enderror" placeholder="Contoh: Staff IT, Admin" value="{{ old('posisi') }}">
                    </div>
                    @error('posisi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-calendar-day"></i> Tanggal Masuk Kerja</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-calendar-day input-icon"></i>
                        <input type="date" name="tanggal_masuk" class="form-control @error('tanggal_masuk') is-invalid @enderror" value="{{ old('tanggal_masuk') }}">
                    </div>
                    @error('tanggal_masuk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-building"></i> Mitra DUDI</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-building input-icon"></i>
                        <select name="dudi_id" class="form-select @error('dudi_id') is-invalid @enderror" required>
                            <option value="">Pilih Mitra</option>
                            @foreach($dudi as $d)
                                <option value="{{ $d->id }}" {{ old('dudi_id') == $d->id ? 'selected' : '' }}>{{ $d->nama }} ({{ $d->bidang_usaha ?? '-' }})</option>
                            @endforeach
                        </select>
                    </div>
                    @error('dudi_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-file-signature"></i> MoU Terkait (opsional)</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-file-signature input-icon"></i>
                        <select name="mou_id" class="form-select @error('mou_id') is-invalid @enderror">
                            <option value="">Pilih MoU (opsional)</option>
                            @foreach($mou as $m)
                                <option value="{{ $m->id }}" {{ old('mou_id') == $m->id ? 'selected' : '' }}>
                                    {{ $m->dudi->nama ?? '-' }} — {{ $m->nomor_mou }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('mou_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label"><i class="fa fa-align-left"></i> Keterangan (opsional)</label>
                        <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="2" placeholder="Catatan tambahan...">{{ old('keterangan') }}</textarea>
                    @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="info-tip">
                <i class="fa fa-lightbulb"></i>
                <div class="info-tip-text">Pastikan data alumni sesuai dengan data ijazah dan <strong>mitra DUDI</strong> tempat alumni bekerja sudah terdaftar di sistem.</div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn-save">
                <i class="fa fa-save"></i> Simpan Data
            </button>
            <a href="{{ route('serapan-lulusan.index') }}" class="btn btn-cancel">
                <i class="fa fa-times"></i> Batal
            </a>
        </div>
    </form>
    </div>
</div>
@endsection
