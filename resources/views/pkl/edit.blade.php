@extends('layouts.app')
@section('title', 'Edit Penempatan PKL')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@section('content')
<div class="create-page">
    <div class="hero-banner d-flex align-items-center gap-4">
        <div class="hero-icon">
            <i class="fa-solid fa-user-graduate"></i>
        </div>
        <div class="flex-grow-1">
            <h2>Edit Penempatan PKL</h2>
            <p>Perbarui data PKL {{ $pkl->nama_siswa }}</p>
            <div class="hero-badge">
                <i class="fa-solid fa-check-circle"></i> Perbarui data yang diperlukan
            </div>
        </div>
    </div>

    <div class="container-fluid px-0">
    <form action="{{ route('pkl.update', $pkl) }}" method="POST">
        @csrf @method('PUT')

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">1</div>
                <div>
                    <h6>Data Siswa</h6>
                    <small>Informasi identitas siswa PKL</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib</span>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-user"></i> Nama Lengkap Siswa</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-user input-icon"></i>
                        <select id="siswa_select" name="siswa_id" class="form-select select2-enable @error('siswa_id') is-invalid @enderror w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" required>
                            <option value="">Pilih Siswa</option>
                            @foreach($siswas as $siswa)
                                <option value="{{ $siswa->id }}"
                                    data-nama="{{ $siswa->nama_lengkap }}"
                                    data-nis="{{ $siswa->nis }}"
                                    data-kelas="{{ $siswa->kelas }}"
                                    data-jurusan="{{ $siswa->jurusan }}"
                                    {{ old('siswa_id', $pkl->siswa_id) == $siswa->id ? 'selected' : '' }}>
                                    {{ $siswa->nama_lengkap }} ({{ $siswa->nisn }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('siswa_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <input type="hidden" name="nama_siswa" id="nama_siswa_hidden" value="{{ old('nama_siswa', $pkl->nama_siswa) }}">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-id-card"></i> NIS</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-id-card input-icon"></i>
                        <input type="text" name="nis" id="nis_field" readonly
                               class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl bg-white text-sm text-gray-900 placeholder-gray-400/70 focus:ring-2 focus:ring-[#148A74]"
                               placeholder="Terisi otomatis dari data siswa" value="{{ old('nis', $pkl->nis) }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-layer-group"></i> Kelas</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-layer-group input-icon"></i>
                        <input type="text" name="kelas" id="kelas_field" readonly
                               class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl bg-white text-sm text-gray-900 placeholder-gray-400/70 focus:ring-2 focus:ring-[#148A74]"
                               placeholder="Terisi otomatis dari data siswa" value="{{ old('kelas', $pkl->kelas) }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-book"></i> Jurusan</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-book input-icon"></i>
                        <input type="text" name="jurusan" id="jurusan_field" readonly
                               class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl bg-white text-sm text-gray-900 placeholder-gray-400/70 focus:ring-2 focus:ring-[#148A74]"
                               placeholder="Terisi otomatis dari data siswa" value="{{ old('jurusan', $pkl->jurusan) }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">2</div>
                <div>
                    <h6>Data Penempatan</h6>
                    <small>Informasi penempatan PKL siswa</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib</span>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-building"></i> Mitra DUDI / Industri</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-building input-icon"></i>
                        <select name="dudi_id" class="form-select @error('dudi_id') is-invalid @enderror w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" required>
                            <option value="">Pilih Mitra</option>
                            @foreach($dudi as $d)
                                @php $penuh = $d->kuota_pkl > 0 && $d->terisi_pkl >= $d->kuota_pkl && $pkl->dudi_id != $d->id; @endphp
                                <option value="{{ $d->id }}" {{ $pkl->dudi_id == $d->id ? 'selected' : '' }} {{ $penuh ? 'disabled' : '' }}>
                                    {{ $d->nama }} — Kuota: {{ $d->terisi_pkl }}/{{ $d->kuota_pkl }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('dudi_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="fa fa-calendar-day"></i> Tanggal Mulai</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-calendar-day input-icon"></i>
                        <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror w-full px-4 py-2.5 bg-gray-50 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" value="{{ $pkl->tanggal_mulai }}">
                    </div>
                    @error('tanggal_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="fa fa-calendar-check"></i> Tanggal Selesai</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-calendar-check input-icon"></i>
                        <input type="date" name="tanggal_selesai" class="form-control @error('tanggal_selesai') is-invalid @enderror w-full px-4 py-2.5 bg-gray-50 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" value="{{ $pkl->tanggal_selesai }}">
                    </div>
                    @error('tanggal_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="fa fa-toggle-on"></i> Status</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-toggle-on input-icon"></i>
                        <select name="status" class="form-select @error('status') is-invalid @enderror w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" required>
                            <option value="proses" {{ $pkl->status == 'proses' ? 'selected' : '' }}>Proses</option>
                            <option value="aktif" {{ $pkl->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="selesai" {{ $pkl->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="fa fa-calendar-alt"></i> Tahun Ajaran</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-calendar-alt input-icon"></i>
                        <input type="text" name="tahun_ajaran" class="form-control @error('tahun_ajaran') is-invalid @enderror w-full px-4 py-2.5 bg-gray-50 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" placeholder="Contoh: 2026/2027" value="{{ $pkl->tahun_ajaran }}">
                    </div>
                    @error('tahun_ajaran')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn-save">
                <i class="fa fa-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('pkl.index') }}" class="btn btn-cancel">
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
    function fillSiswaData(opt) {
        if (!opt || !opt.value) {
            document.getElementById('nis_field').value = '';
            document.getElementById('kelas_field').value = '';
            document.getElementById('jurusan_field').value = '';
            document.getElementById('nama_siswa_hidden').value = '';
            return;
        }
        document.getElementById('nis_field').value = opt.getAttribute('data-nis') || '';
        document.getElementById('kelas_field').value = opt.getAttribute('data-kelas') || '';
        document.getElementById('jurusan_field').value = opt.getAttribute('data-jurusan') || '';
        document.getElementById('nama_siswa_hidden').value = opt.getAttribute('data-nama') || '';
    }

    $(document).ready(function() {
        $('#siswa_select').select2({
            placeholder: 'Cari & Pilih Siswa',
            allowClear: true,
            width: '100%'
        });

        $('#siswa_select').on('change', function() {
            var opt = this.options[this.selectedIndex];
            fillSiswaData(opt);
        });

        var initialOpt = document.getElementById('siswa_select').options[document.getElementById('siswa_select').selectedIndex];
        if (initialOpt && initialOpt.value) {
            fillSiswaData(initialOpt);
        }
    });
</script>
@endpush
