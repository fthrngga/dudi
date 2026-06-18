@extends('layouts.app')
@section('title', 'Pengaturan Sistem')

@push('styles')
<style>
    .settings-card {
        background: var(--card-bg);
        border: none;
        border-radius: 18px;
        box-shadow: 0 6px 20px var(--card-shadow);
        border: 1px solid var(--card-border);
        overflow: hidden;
    }
    .settings-card .card-header {
        background: linear-gradient(135deg, #0d4f3a, #11998e);
        padding: 18px 28px;
        border-bottom: none;
    }
    .settings-card .card-header h6 {
        color: #fff;
        font-weight: 700;
        font-size: 0.9rem;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .settings-card .card-header h6 i {
        font-size: 1rem;
        opacity: 0.9;
    }
    .settings-card .card-body {
        padding: 28px;
    }



</style>
@endpush

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold m-0 text-dark">Pengaturan Sistem</h5>
        <small class="text-muted">Kelola profil sekolah dan konfigurasi aplikasi</small>
    </div>
</div>

<form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf

    {{-- SECTION 1: Identitas Sekolah --}}
    <div class="settings-card mb-4">
        <div class="card-header">
            <h6><i class="fa-solid fa-school"></i> Identitas Sekolah</h6>
        </div>
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa-solid fa-building"></i> Nama Sekolah</label>
                    <input type="text" name="nama_sekolah" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm"
                           value="{{ old('nama_sekolah', $settings['nama_sekolah'] ?? '') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa-solid fa-map-pin"></i> Kota</label>
                    <input type="text" name="kota_sekolah" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm"
                           value="{{ old('kota_sekolah', $settings['kota_sekolah'] ?? '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa-solid fa-globe"></i> Provinsi</label>
                    <input type="text" name="provinsi_sekolah" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm"
                           value="{{ old('provinsi_sekolah', $settings['provinsi_sekolah'] ?? '') }}">
                </div>
                <div class="col-md-12">
                    <label class="form-label"><i class="fa-solid fa-location-dot"></i> Alamat Lengkap</label>
                    <textarea name="alamat_sekolah" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" rows="2"
                              required>{{ old('alamat_sekolah', $settings['alamat_sekolah'] ?? '') }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label"><i class="fa-solid fa-phone"></i> Telepon</label>
                    <input type="text" name="telepon_sekolah" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm"
                           value="{{ old('telepon_sekolah', $settings['telepon_sekolah'] ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label"><i class="fa-solid fa-envelope"></i> Email</label>
                    <input type="email" name="email_sekolah" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm"
                           value="{{ old('email_sekolah', $settings['email_sekolah'] ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label"><i class="fa-solid fa-link"></i> Website</label>
                    <input type="text" name="website_sekolah" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm"
                           value="{{ old('website_sekolah', $settings['website_sekolah'] ?? '') }}">
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION 2: Branding --}}
    <div class="settings-card mb-4">
        <div class="card-header">
            <h6><i class="fa-solid fa-palette"></i> Branding</h6>
        </div>
        <div class="card-body">
            <div class="row g-4 align-items-start">
                <div class="col-md-4">
                    <label class="form-label"><i class="fa-solid fa-image"></i> Logo Sekolah</label>
                    <div class="logo-card p-4 text-center">
                        <div class="logo-preview-frame" id="logoPreview">
                            @if(!empty($settings['logo_sekolah']) && Storage::disk('public')->exists($settings['logo_sekolah']))
                                <img src="{{ asset('storage/' . $settings['logo_sekolah']) }}" alt="Logo Sekolah">
                            @else
                                <div class="logo-ph">
                                    <i class="fa-solid fa-school"></i>
                                    <span>Belum ada logo</span>
                                </div>
                            @endif
                        </div>
                        <div class="d-flex gap-2 mt-3 justify-content-center">
                            <label class="logo-btn-upload">
                                <i class="fa-solid fa-cloud-arrow-up"></i> Pilih Logo
                                <input type="file" name="logo_sekolah" accept="image/png,image/jpeg,image/jpg,image/webp" onchange="previewLogo(event)">
                            </label>
                            @if(!empty($settings['logo_sekolah']) && Storage::disk('public')->exists($settings['logo_sekolah']))
                                <button type="button" class="logo-btn-remove" onclick="document.getElementById('removeLogoInput').value='1'; this.closest('form').submit();">
                                    <i class="fa-solid fa-trash-can"></i> Hapus
                                </button>
                                <input type="hidden" name="hapus_logo" id="removeLogoInput" value="">
                            @endif
                        </div>
                        <p class="text-muted mt-2 mb-0" style="font-size:0.68rem;"><i class="fa-solid fa-circle-info me-1"></i>Format PNG, JPG, WEBP — Maks. 2MB</p>
                    </div>
                </div>
                <div class="col-md-8">
                    <label class="form-label"><i class="fa-solid fa-file-lines"></i> Pratinjau Kop Surat</label>
                    <div class="logo-letterhead">
                        <div class="lh-label"><i class="fa-regular fa-eye me-1"></i>Pratinjau</div>
                        <div class="lh-row">
                            <div class="lh-icon">
                                @if(!empty($settings['logo_sekolah']) && Storage::disk('public')->exists($settings['logo_sekolah']))
                                    <img src="{{ asset('storage/' . $settings['logo_sekolah']) }}" alt="Logo">
                                @else
                                    <i class="fa-solid fa-image lh-ph"></i>
                                @endif
                            </div>
                            <div>
                                <div class="lh-name">{{ $settings['nama_sekolah'] ?? 'Nama Sekolah' }}</div>
                                <div class="lh-addr"><i class="fa-solid fa-location-dot me-1"></i>{{ $settings['alamat_sekolah'] ?? 'Alamat Sekolah' }}</div>
                            </div>
                        </div>
                        <div style="border-top:1px dashed #dce8e0;margin-top:16px;padding-top:14px;">
                            <div style="display:flex;justify-content:space-between;font-size:0.65rem;color:#94a3b8;">
                                <span><i class="fa-regular fa-building me-1"></i>{{ $settings['kota_sekolah'] ?? 'Kota' }}</span>
                                <span><i class="fa-regular fa-envelope me-1"></i>{{ $settings['email_sekolah'] ?? 'Email' }}</span>
                                <span><i class="fa-regular fa-globe me-1"></i>{{ $settings['website_sekolah'] ?? 'Website' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION 3: Penandatangan --}}
    <div class="settings-card mb-4">
        <div class="card-header">
            <h6><i class="fa-solid fa-signature"></i> Konfigurasi Penandatangan</h6>
        </div>
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-5">
                    <label class="form-label"><i class="fa-solid fa-user-tie"></i> Nama Pimpinan</label>
                    <input type="text" name="pimpinan_nama" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm"
                           value="{{ old('pimpinan_nama', $settings['pimpinan_nama'] ?? '') }}"
                           placeholder="H. Nama Lengkap, gelar">
                </div>
                <div class="col-md-4">
                    <label class="form-label"><i class="fa-solid fa-id-card"></i> NIP</label>
                    <input type="text" name="pimpinan_nip" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm"
                           value="{{ old('pimpinan_nip', $settings['pimpinan_nip'] ?? '') }}"
                           placeholder="19651231 199003 1 015">
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="fa-solid fa-briefcase"></i> Jabatan</label>
                    <input type="text" name="pimpinan_jabatan" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm"
                           value="{{ old('pimpinan_jabatan', $settings['pimpinan_jabatan'] ?? '') }}"
                           placeholder="Kepala Sekolah">
                </div>
            </div>
            <div style="margin-top:16px;padding:14px 18px;background:rgba(17,153,142,0.04);border-radius:12px;border:1px solid rgba(17,153,142,0.08);">
                <div style="display:flex;align-items:center;gap:10px;">
                    <i class="fa-solid fa-circle-info" style="color:#11998e;font-size:0.85rem;"></i>
                    <small style="font-size:0.75rem;color:#64748b;">
                        Data ini akan digunakan di <strong>semua cetakan PDF</strong> surat pengantar dan laporan.
                        Jika pimpinan berganti, cukup ubah di sini dan PDF akan otomatis menyesuaikan.
                    </small>
                </div>
            </div>
        </div>
    </div>

    {{-- TOMBOL SIMPAN --}}
    <div class="d-flex justify-content-end gap-3" style="margin-bottom:30px;">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-soft px-4">Batal</a>
        <button type="submit" class="btn-save px-5">
            <i class="fa-solid fa-floppy-disk"></i> Simpan Pengaturan
        </button>
    </div>

</form>
@endsection

@push('scripts')
<script>
function previewLogo(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('logoPreview');
            preview.innerHTML = '<img src="' + e.target.result + '" alt="Logo Preview">';
            preview.querySelector('img').style.cssText = 'max-width:85%;max-height:85%;object-fit:contain;';
        };
        reader.readAsDataURL(file);
    }
}
</script>
@endpush
