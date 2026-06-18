@extends('layouts.app')
@section('title', 'Tambah Mitra DUDI')

@section('content')
<div class="create-page">
    <div class="hero-banner d-flex align-items-center gap-4">
        <div class="hero-icon">
            <i class="fa-solid fa-building"></i>
        </div>
        <div class="flex-grow-1">
            <h2>Tambah Mitra DUDI Baru</h2>
            <p>Lengkapi profil perusahaan mitra untuk menjalin kerjasama PKL</p>
            <div class="hero-badge">
                <i class="fa-solid fa-check-circle"></i> Informasi lengkap membantu verifikasi data
            </div>
        </div>
    </div>

    <div class="form-steps">
        <span class="form-step active"><i class="fa fa-circle"></i> Identitas</span>
        <span class="form-step-line"></span>
        <span class="form-step"><i class="fa fa-circle"></i> Profil</span>
        <span class="form-step-line"></span>
        <span class="form-step"><i class="fa fa-circle"></i> Kontak</span>
        <span class="form-step-line"></span>
        <span class="form-step"><i class="fa fa-circle"></i> PKL</span>
    </div>

    <div class="container-fluid px-0">
    <form action="{{ route('dudi.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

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
                        <input type="text" name="nama" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" placeholder="Contoh: PT. Telkom Indonesia" value="{{ old('nama') }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-tag"></i> Jenis Perusahaan</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-tag input-icon"></i>
                        <select name="jenis" class="form-select w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" required>
                            <option value="" disabled selected>Pilih Jenis Perusahaan</option>
                            <option value="PT Swasta" {{ old('jenis') == 'PT Swasta' ? 'selected' : '' }}>PT Swasta</option>
                            <option value="BUMN" {{ old('jenis') == 'BUMN' ? 'selected' : '' }}>BUMN</option>
                            <option value="BUMD" {{ old('jenis') == 'BUMD' ? 'selected' : '' }}>BUMD</option>
                            <option value="CV / Firma" {{ old('jenis') == 'CV / Firma' ? 'selected' : '' }}>CV / Firma</option>
                            <option value="Instansi Pemerintah" {{ old('jenis') == 'Instansi Pemerintah' ? 'selected' : '' }}>Instansi Pemerintah</option>
                            <option value="Yayasan / Sektor Sosial" {{ old('jenis') == 'Yayasan / Sektor Sosial' ? 'selected' : '' }}>Yayasan / Sektor Sosial</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-briefcase"></i> Bidang Usaha</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-briefcase input-icon"></i>
                        <input type="text" name="bidang_usaha" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" placeholder="Contoh: Telekomunikasi" value="{{ old('bidang_usaha') }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-globe"></i> Website</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-globe input-icon"></i>
                        <input type="text" name="website" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" placeholder="Contoh: https://telkom.co.id" value="{{ old('website') }}">
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label"><i class="fa fa-map-pin"></i> Alamat</label>
                    <textarea name="alamat" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" rows="2" placeholder="Jl. Sudirman No. 123">{{ old('alamat') }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-city"></i> Kota / Kabupaten</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-city input-icon"></i>
                        <input type="text" name="kota" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" placeholder="Contoh: Pekanbaru" value="{{ old('kota') }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-map"></i> Provinsi</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-map input-icon"></i>
                        <input type="text" name="provinsi" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" placeholder="Contoh: Riau" value="{{ old('provinsi') }}">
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
                    <label class="form-label"><i class="fa fa-align-left"></i> Deskripsi Perusahaan</label>
                    <textarea name="deskripsi" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" rows="4" placeholder="Jelaskan profil, visi misi, dan ruang lingkup perusahaan mitra agar siswa dapat memahami bidang kerjanya">{{ old('deskripsi') }}</textarea>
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
                        <input type="text" name="nama_pic" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" placeholder="Contoh: Bapak Andi Pratama" value="{{ old('nama_pic') }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fab fa-whatsapp"></i> No. WhatsApp PIC</label>
                    <div class="input-icon-wrap">
                        <i class="fab fa-whatsapp input-icon" style="color:#25D366;"></i>
                        <input type="text" name="whatsapp_pic" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" placeholder="Contoh: 0812xxxxxxxx" value="{{ old('whatsapp_pic') }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-phone"></i> Nomor Telepon</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-phone input-icon"></i>
                        <input type="text" name="telepon" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" placeholder="Contoh: 0761-xxxxx" value="{{ old('telepon') }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-envelope"></i> Email</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-envelope input-icon"></i>
                        <input type="email" name="email" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" placeholder="Contoh: info@perusahaan.com" value="{{ old('email') }}">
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
                        <input type="number" name="kuota_pkl" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" placeholder="Jumlah maksimal siswa" value="{{ old('kuota_pkl', 0) }}" min="0">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fa fa-star"></i> Keahlian yang Dibutuhkan</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-star input-icon"></i>
                        <input type="text" name="keahlian_dibutuhkan" class="form-control w-full px-4 py-2.5 border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-[#148A74]" placeholder="Jaringan, Programming, Desain (pisahkan koma)" value="{{ old('keahlian_dibutuhkan') }}">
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
                <i class="fa fa-save"></i> Simpan Data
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
