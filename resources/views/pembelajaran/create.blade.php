@extends('layouts.app')
@section('title', 'Tambah Pembelajaran')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@section('content')
<div class="create-page">
    <div class="hero-banner d-flex align-items-center gap-4">
        <div class="hero-icon">
            <i class="fa-solid fa-chalkboard-teacher"></i>
        </div>
        <div class="flex-grow-1">
            <h2>Tambah Pelaksanaan Pembelajaran</h2>
            <p>Catat kegiatan pembelajaran dari instruktur mitra DUDI</p>
            <div class="hero-badge">
                <i class="fa-solid fa-check-circle"></i> Lengkapi materi dan alokasi jam pembelajaran
            </div>
        </div>
    </div>

    <div class="form-steps">
        <span class="form-step active"><i class="fa fa-circle"></i> Mitra</span>
        <span class="form-step-line"></span>
        <span class="form-step"><i class="fa fa-circle"></i> Kategori</span>
        <span class="form-step-line"></span>
        <span class="form-step"><i class="fa fa-circle"></i> Instruktur</span>
    </div>

    <div class="container-fluid px-0">
    <form action="{{ route('pembelajaran.store') }}" method="POST">
        @csrf

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">1</div>
                <div>
                    <h6>Mitra & Materi</h6>
                    <small>Identitas mitra dan kompetensi yang diajarkan</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib</span>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-building"></i> Mitra DUDI / Industri</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-building input-icon"></i>
                        <select name="dudi_id" class="form-select @error('dudi_id') is-invalid @enderror" required>
                            <option value="">Pilih Mitra</option>
                            @foreach($dudi as $d)
                                <option value="{{ $d->id }}" {{ old('dudi_id') == $d->id ? 'selected' : '' }}>{{ $d->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('dudi_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-book"></i> Kompetensi Dasar / Materi</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-book input-icon"></i>
                        <input type="text" name="materi" class="form-control @error('materi') is-invalid @enderror" placeholder="Contoh: Jaringan Komputer Dasar" value="{{ old('materi') }}" required>
                    </div>
                    @error('materi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="info-tip">
                <i class="fa fa-lightbulb"></i>
                <div class="info-tip-text">Pilih <strong>mitra DUDI</strong> yang mengirimkan instruktur dan tuliskan <strong>materi</strong> kompetensi yang akan diajarkan.</div>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">2</div>
                <div>
                    <h6>Kategori Kerja Sama</h6>
                    <small>Pilih kategori yang sesuai dengan materi pembelajaran</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib</span>
            </div>
            <div class="row g-4">
                <div class="col-12">
                    <label class="form-label"><i class="fa fa-tags"></i> Kategori Kerja Sama</label>
                    <select name="kategori_kerjasama[]" class="form-select select2-multi @error('kategori_kerjasama') is-invalid @enderror" multiple required>
                        @foreach($kategoriKerjasama as $k)
                            <option value="{{ $k->id }}" {{ in_array($k->id, old('kategori_kerjasama', [])) ? 'selected' : '' }}>{{ $k->nama }}</option>
                        @endforeach
                    </select>
                    @error('kategori_kerjasama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="info-tip">
                <i class="fa fa-lightbulb"></i>
                <div class="info-tip-text">Pilih <strong>kategori kerja sama</strong> yang relevan dengan materi pembelajaran yang diberikan oleh instruktur mitra.</div>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">3</div>
                <div>
                    <h6>Instruktur & Alokasi Waktu</h6>
                    <small>Data pengajar dari mitra dan durasi pembelajaran</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-info-circle"></i> Opsional</span>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-user-tie"></i> Nama Instruktur (dari DUDI)</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-user-tie input-icon"></i>
                        <input type="text" name="instruktur" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" placeholder="Contoh: Bapak Andi Pratama" value="{{ old('instruktur') }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-clock"></i> Jumlah Jam Pelajaran</label>
                    <div class="input-group">
                        <div class="input-icon-wrap" style="flex:1;">
                            <i class="fa fa-clock input-icon"></i>
                            <input type="number" name="jam_pelajaran" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" placeholder="0" value="{{ old('jam_pelajaran', 0) }}" min="0" style="border-radius:12px 0 0 12px;">
                        </div>
                        <span class="input-group-text" style="background: linear-gradient(135deg, #11998e, #38ef7d); color: #fff; border: none; font-weight: 700; border-radius: 0 12px 12px 0; padding: 0 18px; font-size: 0.85rem;">JP</span>
                    </div>
                </div>
            </div>
            <div class="info-tip">
                <i class="fa fa-lightbulb"></i>
                <div class="info-tip-text">Catat <strong>nama instruktur</strong> dari pihak mitra dan <strong>jumlah jam pelajaran</strong> (1 JP = 45 menit) yang telah dilaksanakan.</div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn-save">
                <i class="fa fa-save"></i> Simpan Pembelajaran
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
