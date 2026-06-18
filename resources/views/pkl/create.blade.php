@extends('layouts.app')
@section('title', 'Tambah Penempatan PKL')

@section('content')
<div class="create-page">
    <div class="hero-banner d-flex align-items-center gap-4">
        <div class="hero-icon">
            <i class="fa-solid fa-user-graduate"></i>
        </div>
        <div class="flex-grow-1">
            <h2>Tambah Penempatan PKL</h2>
            <p>Daftarkan siswa untuk PKL di mitra DUDI</p>
            <div class="hero-badge">
                <i class="fa-solid fa-check-circle"></i> Pastikan data siswa dan mitra tujuan sudah benar
            </div>
        </div>
    </div>

    <div class="form-steps">
        <span class="form-step active"><i class="fa fa-circle"></i> Data Siswa</span>
        <span class="form-step-line"></span>
        <span class="form-step"><i class="fa fa-circle"></i> Penempatan</span>
    </div>

    <div class="container-fluid px-0">
    <form action="{{ route('pkl.store') }}" method="POST">
        @csrf

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">1</div>
                <div>
                    <h6>Data Siswa</h6>
                    <small>Informasi lengkap peserta PKL</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib diisi</span>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-user"></i> Nama Lengkap Siswa</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-user input-icon"></i>
                        <select name="siswa_id" id="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" required>
                            <option value="">Pilih Nama Siswa</option>
                            @foreach($siswas as $siswa)
                                <option value="{{ $siswa->id }}"
                                        data-nis="{{ $siswa->nis }}"
                                        data-kelas="{{ $siswa->kelas }}"
                                        data-jurusan="{{ $siswa->jurusan }}"
                                    {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                    {{ $siswa->nama_lengkap }} ({{ $siswa->nis }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('siswa_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-id-card"></i> NIS</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-id-card input-icon"></i>
                        <input type="text" id="nis_input" name="nis" readonly
                               class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl bg-white text-sm text-gray-900 placeholder-gray-400/70 focus:ring-2 focus:ring-[#148A74]"
                               placeholder="Terisi otomatis dari data siswa">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-layer-group"></i> Kelas</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-layer-group input-icon"></i>
                        <input type="text" id="kelas_input" name="kelas" readonly
                               class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl bg-white text-sm text-gray-900 placeholder-gray-400/70 focus:ring-2 focus:ring-[#148A74]"
                               placeholder="Terisi otomatis dari data siswa">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-book"></i> Jurusan</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-book input-icon"></i>
                        <input type="text" id="jurusan_input" name="jurusan" readonly
                               class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl bg-white text-sm text-gray-900 placeholder-gray-400/70 focus:ring-2 focus:ring-[#148A74]"
                               placeholder="Terisi otomatis dari data siswa">
                    </div>
                </div>
            </div>
            <div class="info-tip">
                <i class="fa fa-lightbulb"></i>
                <div class="info-tip-text">Pilih <strong>nama siswa</strong> dari daftar master data. NIS, Kelas, dan Jurusan akan terisi otomatis.</div>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">2</div>
                <div>
                    <h6>Data Penempatan</h6>
                    <small>Mitra tujuan dan jadwal pelaksanaan PKL</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib diisi</span>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-building"></i> Mitra DUDI / Industri</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-building input-icon"></i>
                        <select name="dudi_id" class="form-select @error('dudi_id') is-invalid @enderror w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" required>
                            <option value="">Pilih Mitra</option>
                            @foreach($dudi as $d)
                                @php $penuh = $d->kuota_pkl > 0 && $d->terisi_pkl >= $d->kuota_pkl; @endphp
                                <option value="{{ $d->id }}" {{ old('dudi_id') == $d->id ? 'selected' : '' }} {{ $penuh ? 'disabled' : '' }}>
                                    {{ $d->nama }} ({{ $d->bidang_usaha ?? '-' }}) — Kuota: {{ $d->terisi_pkl }}/{{ $d->kuota_pkl }}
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
                        <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror w-full px-4 py-2.5 bg-gray-50 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" value="{{ old('tanggal_mulai') }}">
                    </div>
                    @error('tanggal_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="fa fa-calendar-check"></i> Tanggal Selesai</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-calendar-check input-icon"></i>
                        <input type="date" name="tanggal_selesai" class="form-control @error('tanggal_selesai') is-invalid @enderror w-full px-4 py-2.5 bg-gray-50 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" value="{{ old('tanggal_selesai') }}">
                    </div>
                    @error('tanggal_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="fa fa-toggle-on"></i> Status</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-toggle-on input-icon"></i>
                        <select name="status" class="form-select @error('status') is-invalid @enderror w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" required>
                            <option value="proses" {{ old('status') == 'proses' ? 'selected' : '' }}>Proses</option>
                            <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="fa fa-calendar-alt"></i> Tahun Ajaran</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-calendar-alt input-icon"></i>
                        <select name="tahun_ajaran" id="tahun_ajaran" required
                                class="form-select @error('tahun_ajaran') is-invalid @enderror w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]">
                            <option value="">Pilih Tahun Ajaran</option>

                            @php
                                $tahunSekarang = date('Y');
                            @endphp

                            @for ($i = 0; $i <= 5; $i++)
                                @php
                                    $tahunMulai = $tahunSekarang + $i;
                                    $tahunSelesai = $tahunMulai + 1;
                                    $opsiTahun = "$tahunMulai/$tahunSelesai";
                                @endphp
                                <option value="{{ $opsiTahun }}" {{ old('tahun_ajaran') == $opsiTahun ? 'selected' : '' }}>
                                    {{ $opsiTahun }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    @error('tahun_ajaran')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label"><i class="fa fa-align-left"></i> Keterangan</label>
                        <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror w-full px-4 py-2.5 bg-gray-50 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" rows="3" placeholder="Keterangan tambahan tentang penempatan PKL (Kosongkan jika ingin terisi otomatis oleh sistem)...">{{ old('keterangan') }}</textarea>
                    @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="info-tip">
                <i class="fa fa-lightbulb"></i>
                <div class="info-tip-text">Pilih <strong>mitra DUDI</strong> yang relevan dengan jurusan siswa. Pastikan tanggal PKL tidak bentrok dengan jadwal sekolah.</div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn-save">
                <i class="fa fa-save"></i> Simpan Penempatan
            </button>
            <a href="{{ route('pkl.index') }}" class="btn btn-cancel">
                <i class="fa fa-times"></i> Batal
            </a>
        </div>
    </form>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const siswaSelect = document.getElementById('siswa_id');
    const nisInput = document.getElementById('nis_input');
    const kelasInput = document.getElementById('kelas_input');
    const jurusanInput = document.getElementById('jurusan_input');

    function updateSiswaData(optionElement) {
        if (optionElement && optionElement.value !== "") {
            const nis = optionElement.getAttribute('data-nis');
            const kelas = optionElement.getAttribute('data-kelas');
            const jurusan = optionElement.getAttribute('data-jurusan');

            if (nisInput) nisInput.value = nis ? nis : '';
            if (kelasInput) kelasInput.value = kelas ? kelas : '';
            if (jurusanInput) jurusanInput.value = jurusan ? jurusan : '';
        } else {
            // Kembalikan ke kosong agar placeholder muncul kembali
            if (nisInput) nisInput.value = '';
            if (kelasInput) kelasInput.value = '';
            if (jurusanInput) jurusanInput.value = '';
        }
    }

    if (siswaSelect) {
        siswaSelect.addEventListener('change', function() {
            updateSiswaData(this.options[this.selectedIndex]);
        });

        if (typeof $ !== 'undefined' && $.fn.select2) {
            $(siswaSelect).on('select2:select', function (e) {
                updateSiswaData(e.params.data.element);
            });
        }
    }
});
</script>
@endpush
@endsection