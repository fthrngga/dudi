@extends('layouts.perusahaan')
@section('title', 'Profil Perusahaan')

@push('styles')
<style>
    .profil-wrap {
        max-width: 1100px;
        margin: 0 auto;
    }
    .logo-card {
        background: #fff;
        border-radius: 20px;
        border: 1px solid rgba(0,0,0,0.04);
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        padding: 32px;
        text-align: center;
        height: 100%;
        transition: box-shadow 0.3s;
    }
    .logo-card:hover {
        box-shadow: 0 8px 30px rgba(17,153,142,0.08);
    }
    .logo-preview {
        width: 160px;
        height: 160px;
        border-radius: 50%;
        margin: 0 auto 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
        background: #f8fafc;
        border: 3px dashed #d1d5db;
        transition: all 0.3s;
    }
    .logo-preview.has-logo {
        border-color: #11998e;
        border-style: solid;
    }
    .logo-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
    }
    .logo-preview .initials {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 3.2rem;
        font-weight: 700;
        color: #11998e;
        letter-spacing: -0.03em;
    }
    .logo-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.45);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s;
        border-radius: 50%;
        cursor: pointer;
    }
    .logo-preview:hover .logo-overlay {
        opacity: 1;
    }
    .logo-overlay span {
        color: #fff;
        font-size: 0.75rem;
        font-weight: 700;
        text-align: center;
    }
    .logo-overlay i {
        display: block;
        font-size: 1.4rem;
        margin-bottom: 4px;
    }
    #logoInput {
        display: none;
    }
    .company-name-heading {
        font-size: 1.15rem;
        font-weight: 800;
        color: #0f172a;
        margin: 12px 0 4px;
        letter-spacing: -0.02em;
    }
    .verif-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 14px;
        border-radius: 30px;
        font-size: 0.68rem;
        font-weight: 700;
    }
    .verif-badge.verified {
        background: rgba(17,153,142,0.1);
        color: #11998e;
    }
    .verif-badge.unverified {
        background: rgba(239,68,68,0.08);
        color: #dc2626;
    }
    .form-card {
        background: #fff;
        border-radius: 20px;
        border: 1px solid rgba(0,0,0,0.04);
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        padding: 32px;
        height: 100%;
    }
    .form-card .section-label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #11998e;
        font-weight: 700;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .form-card .form-label {
        font-size: 0.78rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .form-card .form-label i {
        color: #11998e;
        width: 16px;
        text-align: center;
        font-size: 0.75rem;
    }
    .form-card .form-control, .form-card .form-select {
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        padding: 10px 14px;
        font-size: 0.88rem;
        transition: border-color 0.25s, box-shadow 0.25s;
        background: #f8fafc;
    }
    .form-card .form-control:focus, .form-card .form-select:focus {
        border-color: #11998e;
        box-shadow: 0 0 0 4px rgba(17,153,142,0.08);
        background: #fff;
    }
    .form-card textarea.form-control {
        resize: vertical;
        min-height: 90px;
    }
    .btn-save-profil {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 36px;
        border-radius: 14px;
        border: none;
        background: linear-gradient(135deg, #11998e, #38ef7d);
        color: #fff;
        font-weight: 700;
        font-size: 0.9rem;
        letter-spacing: 0.3px;
        transition: all 0.3s;
        box-shadow: 0 6px 20px rgba(17,153,142,0.2);
    }
    .btn-save-profil:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(17,153,142,0.3);
        color: #fff;
    }
    .row-cols-form {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px 18px;
    }
    @media (max-width: 768px) {
        .row-cols-form {
            grid-template-columns: 1fr;
        }
        .logo-preview {
            width: 120px;
            height: 120px;
        }
        .logo-preview .initials { font-size: 2.4rem; }
        .profil-wrap { padding: 0; }
    }
</style>
@endpush

@section('content')
<div class="profil-wrap">
    <div class="d-flex align-items-center gap-3 mb-4">
        <div style="width: 40px; height: 40px; border-radius: 12px; background: rgba(17,153,142,0.1); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i class="fa-solid fa-building text-success" style="font-size: 1rem;"></i>
        </div>
        <div>
            <h5 class="fw-bold m-0 text-dark" style="letter-spacing: -0.02em;">Profil Perusahaan</h5>
            <small class="text-muted" style="font-weight: 500;">Kelola informasi profil perusahaan Anda</small>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="logo-card">
                <form action="{{ route('perusahaan.profil.logo') }}" method="POST" enctype="multipart/form-data" id="logoForm">
                    @csrf
                    <div class="logo-preview {{ !empty($dudi->logo) ? 'has-logo' : '' }}" onclick="document.getElementById('logoInput').click()">
                        @if(!empty($dudi->logo) && file_exists(public_path('storage/' . $dudi->logo)))
                            <img src="{{ asset('storage/' . $dudi->logo) }}" alt="Logo {{ $dudi->nama }}">
                        @else
                            <span class="initials">{{ substr($dudi->nama, 0, 1) }}</span>
                        @endif
                        <div class="logo-overlay">
                            <span>
                                <i class="fa-solid fa-camera"></i>
                                Ganti Logo
                            </span>
                        </div>
                    </div>
                    <input type="file" name="logo" id="logoInput" accept="image/jpeg,image/png,image/webp" onchange="document.getElementById('logoForm').submit()">
                </form>

                <h6 class="company-name-heading">{{ $dudi->nama }}</h6>

                @php
                    $isVerified = $dudi->status === 'aktif';
                @endphp
                <span class="verif-badge {{ $isVerified ? 'verified' : 'unverified' }}">
                    <i class="fa-solid {{ $isVerified ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
                    {{ $isVerified ? 'Terverifikasi' : 'Belum Terverifikasi' }}
                </span>

                <hr class="my-3" style="opacity:0.5;">

                <div class="text-start small">
                    <div class="d-flex align-items-center gap-2 mb-2" style="color: #64748b; font-weight: 600;">
                        <i class="fa-solid fa-calendar" style="color: #11998e; width: 16px;"></i>
                        Bergabung sejak {{ $dudi->created_at ? \Carbon\Carbon::parse($dudi->created_at)->format('d M Y') : '-' }}
                    </div>
                    <div class="d-flex align-items-center gap-2" style="color: #64748b; font-weight: 600;">
                        <i class="fa-solid fa-rotate" style="color: #11998e; width: 16px;"></i>
                        Terakhir diperbarui {{ $dudi->updated_at ? \Carbon\Carbon::parse($dudi->updated_at)->diffForHumans() : '-' }}
                    </div>
                </div>

                <div class="mt-3 p-3 rounded-3" style="background: rgba(17,153,142,0.04); border: 1px solid rgba(17,153,142,0.08);">
                    <small style="font-size: 0.65rem; color: #64748b; line-height: 1.5; display: block;">
                        <i class="fa-solid fa-info-circle text-success me-1"></i>
                        Format logo: JPG, PNG, atau WEBP. Maksimal 2MB. Ukuran ideal 512x512px.
                    </small>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <form action="{{ route('perusahaan.profil.update') }}" method="POST">
                @csrf
                <div class="form-card">
                    <div class="section-label">
                        <i class="fa-solid fa-pen-to-square"></i>
                        Data Umum Perusahaan
                    </div>

                    <div class="row-cols-form">
                        <div class="mb-2" style="grid-column: 1 / -1;">
                            <label class="form-label"><i class="fa-solid fa-building"></i> Nama Perusahaan</label>
                            <input type="text" name="nama" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" value="{{ old('nama', $dudi->nama) }}" required>
                        </div>

                        <div class="mb-2">
                            <label class="form-label"><i class="fa-solid fa-tag"></i> Jenis Perusahaan</label>
                            <input type="text" name="jenis" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" value="{{ old('jenis', $dudi->jenis) }}" placeholder="CV, PT, dll">
                        </div>

                        <div class="mb-2">
                            <label class="form-label"><i class="fa-solid fa-briefcase"></i> Bidang Usaha</label>
                            <input type="text" name="bidang_usaha" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" value="{{ old('bidang_usaha', $dudi->bidang_usaha) }}" placeholder="Teknologi, Manufaktur, dll">
                        </div>

                        <div class="mb-2">
                            <label class="form-label"><i class="fa-solid fa-envelope"></i> Email</label>
                            <input type="email" name="email" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" value="{{ old('email', $dudi->email) }}" placeholder="email@perusahaan.com">
                        </div>

                        <div class="mb-2">
                            <label class="form-label"><i class="fa-solid fa-phone"></i> Telepon</label>
                            <input type="text" name="telepon" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" value="{{ old('telepon', $dudi->telepon) }}" placeholder="(0761) xxx-xxx">
                        </div>

                        <div class="mb-2" style="grid-column: 1 / -1;">
                            <label class="form-label"><i class="fa-solid fa-map-pin"></i> Alamat</label>
                            <input type="text" name="alamat" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" value="{{ old('alamat', $dudi->alamat) }}" placeholder="Jl. Contoh No. 123">
                        </div>

                        <div class="mb-2">
                            <label class="form-label"><i class="fa-solid fa-city"></i> Kota</label>
                            <input type="text" name="kota" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" value="{{ old('kota', $dudi->kota) }}" placeholder="Pekanbaru">
                        </div>

                        <div class="mb-2">
                            <label class="form-label"><i class="fa-solid fa-map"></i> Provinsi</label>
                            <input type="text" name="provinsi" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" value="{{ old('provinsi', $dudi->provinsi) }}" placeholder="Riau">
                        </div>

                        <div class="mb-2">
                            <label class="form-label"><i class="fa-solid fa-globe"></i> Website</label>
                            <input type="url" name="website" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" value="{{ old('website', $dudi->website) }}" placeholder="https://contoh.com">
                        </div>

                        <div class="mb-2">
                            <label class="form-label"><i class="fa-solid fa-user"></i> Nama PIC</label>
                            <input type="text" name="nama_pic" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" value="{{ old('nama_pic', $dudi->nama_pic) }}" placeholder="Nama contact person">
                        </div>

                        <div class="mb-2">
                            <label class="form-label"><i class="fa-brands fa-whatsapp"></i> WhatsApp PIC</label>
                            <input type="text" name="whatsapp_pic" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" value="{{ old('whatsapp_pic', $dudi->whatsapp_pic) }}" placeholder="08xxxxxxx">
                        </div>

                        <div class="mb-2" style="grid-column: 1 / -1;">
                            <label class="form-label"><i class="fa-solid fa-file-lines"></i> Deskripsi Perusahaan</label>
                            <textarea name="deskripsi" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" placeholder="Deskripsikan perusahaan Anda...">{{ old('deskripsi', $dudi->deskripsi) }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3" style="border-top: 1px solid #f1f5f9;">
                        <button type="submit" class="btn-save-profil">
                            <i class="fa-solid fa-floppy-disk"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Akun Login --}}
    <div class="row mt-4 g-4">
        <div class="col-lg-6">
            <div class="form-card">
                <div class="section-label">
                    <i class="fa-solid fa-lock"></i>
                    Ubah Password Login
                </div>
                <p style="font-size:0.8rem;color:#64748b;margin-bottom:20px;">
                    Gunakan kode unik <strong>{{ $dudi->kode_dudi ?? '-' }}</strong> untuk login.
                </p>
                <form action="{{ route('perusahaan.profil.password') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label"><i class="fa-solid fa-key"></i> Password Lama</label>
                        <input type="password" name="password_lama" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" placeholder="Masukkan password saat ini" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="fa-solid fa-key"></i> Password Baru</label>
                        <input type="password" name="password_baru" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" placeholder="Minimal 6 karakter" minlength="6" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="fa-solid fa-check-circle"></i> Konfirmasi Password Baru</label>
                        <input type="password" name="konfirmasi_password" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" placeholder="Ulangi password baru" required>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn-save-profil" style="padding: 10px 28px;">
                            <i class="fa-solid fa-save"></i>
                            Simpan Password Baru
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="form-card">
                <div class="section-label">
                    <i class="fa-solid fa-envelope"></i>
                    Ubah Email Login
                </div>
                <p style="font-size:0.8rem;color:#64748b;margin-bottom:20px;">
                    Email saat ini: <strong>{{ Auth::user()->email }}</strong>
                </p>
                <form action="{{ route('perusahaan.profil.email') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label"><i class="fa-solid fa-envelope"></i> Email Baru</label>
                        <input type="email" name="email_baru" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" placeholder="contoh@email.com" required>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn-save-profil" style="padding: 10px 28px;">
                            <i class="fa-solid fa-save"></i>
                            Simpan Email Baru
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
