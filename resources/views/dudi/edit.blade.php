@extends('layouts.app')
@section('title', 'Edit Mitra DUDI')

@push('styles')
@endpush

@section('content')
<div class="create-page">
    <div class="hero-banner d-flex align-items-center gap-4">
        <div class="hero-icon">
            <i class="fa-solid fa-building"></i>
        </div>
        <div class="flex-grow-1">
            <h2>Edit Mitra DUDI</h2>
            <p>Perbarui data {{ $dudi->nama }}</p>
            <div class="hero-badge">
                <i class="fa-solid fa-check-circle"></i> Perbarui data yang diperlukan
            </div>
        </div>
    </div>

    <div class="container-fluid px-0">
    <form action="{{ route('dudi.update', $dudi) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">1</div>
                <div>
                    <h6>Informasi Perusahaan</h6>
                    <small>Data dasar identitas mitra DUDI</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib</span>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-building"></i> Nama Perusahaan</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-building input-icon"></i>
                        <input type="text" name="nama" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" value="{{ $dudi->nama }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-tag"></i> Jenis Perusahaan</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-tag input-icon"></i>
                        <select name="jenis" class="form-select w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" required>
                            <option value="" disabled selected>Pilih Jenis Perusahaan</option>
                            <option value="PT Swasta" {{ ($dudi->jenis ?? old('jenis')) == 'PT Swasta' ? 'selected' : '' }}>PT Swasta</option>
                            <option value="BUMN" {{ ($dudi->jenis ?? old('jenis')) == 'BUMN' ? 'selected' : '' }}>BUMN</option>
                            <option value="BUMD" {{ ($dudi->jenis ?? old('jenis')) == 'BUMD' ? 'selected' : '' }}>BUMD</option>
                            <option value="CV / Firma" {{ ($dudi->jenis ?? old('jenis')) == 'CV / Firma' ? 'selected' : '' }}>CV / Firma</option>
                            <option value="Instansi Pemerintah" {{ ($dudi->jenis ?? old('jenis')) == 'Instansi Pemerintah' ? 'selected' : '' }}>Instansi Pemerintah</option>
                            <option value="Yayasan / Sektor Sosial" {{ ($dudi->jenis ?? old('jenis')) == 'Yayasan / Sektor Sosial' ? 'selected' : '' }}>Yayasan / Sektor Sosial</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-briefcase"></i> Bidang Usaha</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-briefcase input-icon"></i>
                        <input type="text" name="bidang_usaha" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" value="{{ $dudi->bidang_usaha }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-globe"></i> Website</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-globe input-icon"></i>
                        <input type="text" name="website" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" value="{{ $dudi->website }}">
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label"><i class="fa fa-map-pin"></i> Alamat</label>
                    <textarea name="alamat" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" rows="2">{{ $dudi->alamat }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-city"></i> Kota / Kabupaten</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-city input-icon"></i>
                        <input type="text" name="kota" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" value="{{ $dudi->kota }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-map"></i> Provinsi</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-map input-icon"></i>
                        <input type="text" name="provinsi" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" value="{{ $dudi->provinsi }}">
                    </div>
                </div>
            </div>
            <div class="info-tip">
                <i class="fa fa-lightbulb"></i>
                <div class="info-tip-text">Pastikan <strong>nama perusahaan</strong> sesuai dengan akta pendirian dan <strong>alamat</strong> lengkap untuk memudahkan koordinasi PKL.</div>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">2</div>
                <div>
                    <h6>Profil Perusahaan</h6>
                    <small>Deskripsi dan gambaran umum mitra</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-info-circle"></i> Opsional</span>
            </div>
            <div class="row g-4">
                <div class="col-12">
                    <label class="form-label"><i class="fa fa-info-circle"></i> Deskripsi Perusahaan</label>
                    <textarea name="deskripsi" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" rows="4">{{ $dudi->deskripsi }}</textarea>
                </div>
            </div>
            <div class="info-tip">
                <i class="fa fa-lightbulb"></i>
                <div class="info-tip-text">Deskripsi yang baik membantu siswa memahami <strong>bidang usaha</strong> dan <strong>peluang karir</strong> di perusahaan mitra.</div>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">3</div>
                <div>
                    <h6>Kontak Person (PIC)</h6>
                    <small>Informasi narahubung dari pihak DUDI</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-check-circle"></i> Wajib</span>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-user-tie"></i> Nama PIC</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-user-tie input-icon"></i>
                        <input type="text" name="nama_pic" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" value="{{ $dudi->nama_pic }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fab fa-whatsapp"></i> No. WhatsApp PIC</label>
                    <div class="input-icon-wrap">
                        <i class="fab fa-whatsapp input-icon" style="color:#25D366;"></i>
                        <input type="text" name="whatsapp_pic" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" value="{{ $dudi->whatsapp_pic }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-phone"></i> Nomor Telepon</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-phone input-icon"></i>
                        <input type="text" name="telepon" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" value="{{ $dudi->telepon }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-envelope"></i> Email</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-envelope input-icon"></i>
                        <input type="email" name="email" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" value="{{ $dudi->email }}">
                    </div>
                </div>
            </div>
            <div class="info-tip">
                <i class="fa fa-lightbulb"></i>
                <div class="info-tip-text">Cantumkan <strong>nomor WhatsApp aktif</strong> PIC agar komunikasi terkait PKL dapat berjalan lancar.</div>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
            <div class="section-header">
                <div class="step-num">4</div>
                <div>
                    <h6>Informasi PKL</h6>
                    <small>Data terkait penempatan PKL siswa</small>
                </div>
                <span class="section-badge ms-auto"><i class="fa fa-info-circle"></i> Opsional</span>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-users"></i> Kuota PKL</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-users input-icon"></i>
                        <input type="number" name="kuota_pkl" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" value="{{ $dudi->kuota_pkl }}" min="0">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-star"></i> Keahlian yang Dibutuhkan</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-star input-icon"></i>
                        <input type="text" name="keahlian_dibutuhkan" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" value="{{ $dudi->keahlian_dibutuhkan }}" placeholder="Pisahkan dengan koma">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-toggle-on"></i> Status</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-toggle-on input-icon"></i>
                        <select name="status" class="form-select w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" required>
                            <option value="aktif" {{ $dudi->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ $dudi->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="info-tip">
                <i class="fa fa-lightbulb"></i>
                <div class="info-tip-text">Sebutkan <strong>keahlian yang dibutuhkan</strong> agar siswa yang mendaftar PKL sesuai dengan kebutuhan perusahaan.</div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn-save">
                <i class="fa fa-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('dudi.index') }}" class="btn btn-cancel">
                <i class="fa fa-times"></i> Batal
            </a>
        </div>
    </form>
    </div>
</div>
@endsection

@push('scripts')
@endpush
