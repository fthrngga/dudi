@extends('layouts.app')
@section('title', 'Edit Beasiswa')

@section('content')
<div class="create-page">
    <div class="hero-banner d-flex align-items-center gap-4">
        <div class="hero-icon">
            <i class="fa-solid fa-graduation-cap"></i>
        </div>
        <div class="flex-grow-1">
            <h2>Edit Beasiswa</h2>
            <p>Perbarui informasi beasiswa DUDI</p>
            <div class="hero-badge">
                <i class="fa-solid fa-check-circle"></i> Perbarui data yang diperlukan
            </div>
        </div>
    </div>

    <div class="container-fluid px-0">
    <form action="{{ route('beasiswa.update', $beasiswa) }}" method="POST">
        @csrf @method('PUT')

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">1</div>
                <div>
                    <h6>Informasi Beasiswa</h6>
                    <small>Detail beasiswa dari mitra DUDI</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib</span>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-user"></i> Nama Lengkap Siswa</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-user input-icon"></i>
                        <select name="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" required>
                            <option value="">Pilih Siswa</option>
                            @foreach($siswas as $siswa)
                                <option value="{{ $siswa->id }}" {{ old('siswa_id', $beasiswa->siswa_id) == $siswa->id ? 'selected' : '' }}>
                                    {{ $siswa->nama_lengkap }} ({{ $siswa->nis }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('siswa_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-id-card"></i> NISN</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-id-card input-icon"></i>
                        <input type="text" name="nisn" readonly
                               class="form-control @error('nisn') is-invalid @enderror w-full px-4 py-2.5 border-gray-300 rounded-xl bg-white text-sm text-gray-900 placeholder-gray-400/70 focus:ring-2 focus:ring-[#148A74]"
                               placeholder="Terisi otomatis dari data siswa" value="{{ old('nisn', $beasiswa->nisn) }}">
                    </div>
                    @error('nisn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-building"></i> Mitra DUDI</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-building input-icon"></i>
                        <select name="dudi_id" class="form-select @error('dudi_id') is-invalid @enderror w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" required>
                            <option value="">Pilih Mitra</option>
                            @foreach($dudi as $d)
                                <option value="{{ $d->id }}" {{ old('dudi_id', $beasiswa->dudi_id) == $d->id ? 'selected' : '' }}>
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
                                <option value="{{ $m->id }}" {{ old('mou_id', $beasiswa->mou_id) == $m->id ? 'selected' : '' }}>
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
                        <input type="number" name="nominal" id="nominal" class="form-control @error('nominal') is-invalid @enderror w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" value="{{ old('nominal', $beasiswa->nominal) }}" required oninput="syncNominal()">
                    </div>
                    @error('nominal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="mt-2 d-flex align-items-center gap-2" id="totalDanaPreview">
                        <span style="font-size:0.75rem; font-weight:600; color:#64748b; text-transform:uppercase; letter-spacing:0.3px;">Total Dana</span>
                        <span style="background: linear-gradient(135deg, #11998e, #38ef7d); color:#fff; padding:4px 14px; border-radius:30px; font-weight:700; font-size:0.9rem;">Rp{{ number_format(old('nominal', $beasiswa->nominal), 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-calendar-day"></i> Tanggal Mulai</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-calendar-day input-icon"></i>
                        <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror w-full px-4 py-2.5 bg-gray-50 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" value="{{ old('tanggal_mulai', $beasiswa->tanggal_mulai ? \Carbon\Carbon::parse($beasiswa->tanggal_mulai)->format('Y-m-d') : '') }}">
                    </div>
                    @error('tanggal_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-calendar-check"></i> Tanggal Selesai</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-calendar-check input-icon"></i>
                        <input type="date" name="tanggal_selesai" class="form-control @error('tanggal_selesai') is-invalid @enderror w-full px-4 py-2.5 bg-gray-50 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" value="{{ old('tanggal_selesai', $beasiswa->tanggal_selesai ? \Carbon\Carbon::parse($beasiswa->tanggal_selesai)->format('Y-m-d') : '') }}">
                    </div>
                    @error('tanggal_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-toggle-on"></i> Status</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-toggle-on input-icon"></i>
                        <select name="status_beasiswa" class="form-select @error('status_beasiswa') is-invalid @enderror w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" required>
                            <option value="">Pilih Status</option>
                            <option value="aktif" {{ old('status_beasiswa', $beasiswa->status_beasiswa) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="selesai" {{ old('status_beasiswa', $beasiswa->status_beasiswa) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    @error('status_beasiswa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label"><i class="fa fa-align-left"></i> Deskripsi</label>
                    <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" rows="3">{{ old('deskripsi', $beasiswa->deskripsi) }}</textarea>
                    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn-save">
                <i class="fa fa-save"></i> Simpan Perubahan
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
    }
}
document.addEventListener('DOMContentLoaded', syncNominal);
</script>
@endpush
@endsection
