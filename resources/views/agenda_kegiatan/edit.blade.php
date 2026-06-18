@extends('layouts.app')
@section('title', 'Edit Kegiatan')

@section('content')
<div class="create-page">
    <div class="hero-banner d-flex align-items-center gap-4">
        <div class="hero-icon">
            <i class="fa-solid fa-calendar-plus"></i>
        </div>
        <div class="flex-grow-1">
            <h2>Edit Kegiatan</h2>
            <p>Perbarui informasi agenda kegiatan</p>
            <div class="hero-badge">
                <i class="fa-solid fa-check-circle"></i> Perbarui data yang diperlukan
            </div>
        </div>
    </div>

    <div class="container-fluid px-0">
    <form action="{{ route('agenda-kegiatan.update', $agendaKegiatan) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">1</div>
                <div>
                    <h6>Data Kegiatan</h6>
                    <small>Informasi pokok agenda kegiatan</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib</span>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-file-signature"></i> MoU Terkait</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-file-signature input-icon"></i>
                        <select name="mou_id" class="form-select @error('mou_id') is-invalid @enderror" required>
                            <option value="">Pilih MoU</option>
                            @foreach($mou as $m)
                                <option value="{{ $m->id }}" {{ old('mou_id', $agendaKegiatan->mou_id) == $m->id ? 'selected' : '' }}>
                                    {{ $m->dudi->nama ?? '-' }} — {{ $m->nomor_mou }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('mou_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-tag"></i> Jenis Kegiatan</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-tag input-icon"></i>
                        <input type="text" name="jenis_kegiatan" class="form-control @error('jenis_kegiatan') is-invalid @enderror" placeholder="Guru Tamu, Penyelarasan Kurikulum, dll" value="{{ old('jenis_kegiatan', $agendaKegiatan->jenis_kegiatan) }}" required>
                    </div>
                    @error('jenis_kegiatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-calendar-day"></i> Tanggal</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-calendar-day input-icon"></i>
                        <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', \Carbon\Carbon::parse($agendaKegiatan->tanggal)->format('Y-m-d')) }}" required>
                    </div>
                    @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-toggle-on"></i> Status</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-toggle-on input-icon"></i>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="rencana" {{ old('status', $agendaKegiatan->status) == 'rencana' ? 'selected' : '' }}>Rencana</option>
                            <option value="terlaksana" {{ old('status', $agendaKegiatan->status) == 'terlaksana' ? 'selected' : '' }}>Terlaksana</option>
                        </select>
                    </div>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label"><i class="fa fa-align-left"></i> Deskripsi</label>
                    <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="3">{{ old('deskripsi', $agendaKegiatan->deskripsi) }}</textarea>
                    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">2</div>
                <div>
                    <h6>Bukti Kegiatan</h6>
                    <small>Dokumentasi kegiatan yang telah dilaksanakan</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-info-circle"></i> Opsional</span>
            </div>
            <div class="row g-4">
                <div class="col-12">
                    <label class="form-label"><i class="fa fa-file"></i> Bukti Kegiatan (biarkan kosong jika tidak ingin ganti)</label>
                    <div class="upload-box" id="uploadWrap">
                        <input type="file" name="bukti_kegiatan" accept=".jpg,.png,.jpeg,.pdf" id="buktiFile">
                        <div class="upload-icon"><i class="fa fa-cloud-upload-alt"></i></div>
                        <div class="upload-text">Seret atau <strong>pilih file</strong> bukti kegiatan</div>
                        <div class="file-hint">Format: JPG, PNG, PDF — Maks: 2MB</div>
                        <div class="file-name" id="fileName">
                            @if($agendaKegiatan->bukti_kegiatan)
                                File saat ini: {{ $agendaKegiatan->bukti_kegiatan }}
                            @endif
                        </div>
                    </div>
                    @error('bukti_kegiatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn-save">
                <i class="fa fa-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('agenda-kegiatan.index') }}" class="btn btn-cancel">
                <i class="fa fa-times"></i> Batal
            </a>
        </div>
    </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('buktiFile')?.addEventListener('change', function(e) {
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
