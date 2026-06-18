@extends('layouts.app')
@section('title', 'Tambah Beasiswa')

@section('content')
<div class="create-page">
    <div class="hero-banner d-flex align-items-center gap-4">
        <div class="hero-icon">
            <i class="fa-solid fa-graduation-cap"></i>
        </div>
        <div class="flex-grow-1">
            <h2>Tambah Beasiswa DUDI</h2>
            <p>Catat beasiswa baru yang diberikan oleh mitra DUDI</p>
            <div class="hero-badge">
                <i class="fa-solid fa-check-circle"></i> Pastikan data mitra dan nominal sudah benar
            </div>
        </div>
    </div>

    <div class="form-steps">
        <span class="form-step active"><i class="fa fa-circle"></i> Data Beasiswa</span>
        <span class="form-step-line"></span>
        <span class="form-step"><i class="fa fa-circle"></i> Verifikasi</span>
    </div>

    <div class="container-fluid px-0">
    <form action="{{ route('beasiswa.store') }}" method="POST">
        @csrf

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">1</div>
                <div>
                    <h6>Informasi Beasiswa</h6>
                    <small>Data penerima beasiswa dan mitra pemberi</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib diisi</span>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-user"></i> Nama Lengkap Siswa</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-user input-icon"></i>
                        <select name="siswa_id" id="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" required>
                            <option value="">Pilih Siswa</option>
                            @foreach($siswas as $siswa)
                                <option value="{{ $siswa->id }}" data-nisn="{{ $siswa->nisn ?? $siswa->nis }}" {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                    {{ $siswa->nama_lengkap }} ({{ $siswa->nisn ?? $siswa->nis }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('siswa_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-id-card"></i> NISN (opsional)</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-id-card input-icon"></i>
                        <input type="text" name="nisn" id="nisn_input" readonly
                               class="form-control @error('nisn') is-invalid @enderror w-full px-4 py-2.5 border-gray-300 rounded-xl bg-white text-sm text-gray-900 placeholder-gray-400/70 focus:ring-2 focus:ring-[#148A74]"
                               placeholder="Terisi otomatis dari data siswa" value="{{ old('nisn') }}">
                    </div>
                    @error('nisn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-building"></i> Mitra DUDI</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-building input-icon"></i>
                        <select name="dudi_id" class="form-select @error('dudi_id') is-invalid @enderror w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" required>
                            <option value="">Pilih Mitra DUDI</option>
                            @foreach($dudi as $d)
                                <option value="{{ $d->id }}" {{ old('dudi_id') == $d->id ? 'selected' : '' }}>
                                    {{ $d->nama }} ({{ $d->bidang_usaha ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('dudi_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-file-signature"></i> MoU Terkait (opsional)</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-file-signature input-icon"></i>
                        <select name="mou_id" class="form-select @error('mou_id') is-invalid @enderror w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]">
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
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-money-bill-wave"></i> Nominal Beasiswa</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-money-bill-wave input-icon"></i>
                        <input type="number" name="nominal" id="nominal" class="form-control @error('nominal') is-invalid @enderror w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" placeholder="Contoh: 5000000" value="{{ old('nominal') }}" required oninput="syncNominal()">
                    </div>
                    @error('nominal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="mt-2 d-flex align-items-center gap-2" id="totalDanaPreview" style="display: none;">
                        <span style="font-size:0.75rem; font-weight:600; color:#64748b; text-transform:uppercase; letter-spacing:0.3px;">Total Dana</span>
                        <span style="background: linear-gradient(135deg, #11998e, #38ef7d); color:#fff; padding:4px 14px; border-radius:30px; font-weight:700; font-size:0.9rem;">Rp0</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-calendar-day"></i> Tanggal Mulai</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-calendar-day input-icon"></i>
                        <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror w-full px-4 py-2.5 bg-gray-50 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" value="{{ old('tanggal_mulai') }}">
                    </div>
                    @error('tanggal_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-calendar-check"></i> Tanggal Selesai</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-calendar-check input-icon"></i>
                        <input type="date" name="tanggal_selesai" class="form-control @error('tanggal_selesai') is-invalid @enderror w-full px-4 py-2.5 bg-gray-50 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" value="{{ old('tanggal_selesai') }}">
                    </div>
                    @error('tanggal_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-toggle-on"></i> Status Beasiswa</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-toggle-on input-icon"></i>
                        <select name="status_beasiswa" class="form-select @error('status_beasiswa') is-invalid @enderror w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" required>
                            <option value="">Pilih Status</option>
                            <option value="aktif" {{ old('status_beasiswa') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="selesai" {{ old('status_beasiswa') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    @error('status_beasiswa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label"><i class="fa fa-align-left"></i> Deskripsi / Keterangan</label>
                        <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" rows="3" placeholder="Keterangan tambahan tentang beasiswa...">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="info-tip">
                <i class="fa fa-lightbulb"></i>
                <div class="info-tip-text">Masukkan nominal beasiswa dalam angka tanpa titik (contoh: <strong>5000000</strong> untuk Rp5.000.000).</div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn-save">
                <i class="fa fa-save"></i> Simpan Beasiswa
            </button>
            <a href="{{ route('beasiswa.index') }}" class="btn btn-cancel">
                <i class="fa fa-times"></i> Batal
            </a>
        </div>
    </form>
    </div>
</div>

@push('scripts')
<script>
function formatRupiah(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}
function syncNominal() {
    const input = document.getElementById('nominal');
    const preview = document.getElementById('totalDanaPreview');
    const val = input.value.replace(/\D/g, '');
    if (val && parseInt(val) > 0) {
        const formatted = formatRupiah(parseInt(val));
        preview.innerHTML = '<span style="font-size:0.75rem; font-weight:600; color:#64748b; text-transform:uppercase; letter-spacing:0.3px;">Total Dana</span> <span style="background: linear-gradient(135deg, #11998e, #38ef7d); color:#fff; padding:4px 14px; border-radius:30px; font-weight:700; font-size:0.9rem;">Rp' + formatted + '</span>';
        preview.style.display = 'flex';
    } else {
        preview.style.display = 'none';
    }
}
document.addEventListener('DOMContentLoaded', function() {
    syncNominal();

    const siswaSelect = document.getElementById('siswa_id');
    const nisnInput = document.getElementById('nisn_input');

    function updateNisn(optionElement) {
        if (optionElement && optionElement.value !== "") {
            const nisn = optionElement.getAttribute('data-nisn');
            if (nisnInput) nisnInput.value = nisn ? nisn : '-';
        } else {
            if (nisnInput) nisnInput.value = '';
        }
    }

    if (siswaSelect) {
        siswaSelect.addEventListener('change', function() {
            updateNisn(this.options[this.selectedIndex]);
        });

        if (typeof $ !== 'undefined' && $.fn.select2) {
            $(siswaSelect).on('select2:select', function (e) {
                updateNisn(e.params.data.element);
            });
        }
    }
});
</script>
@endpush
@endsection
