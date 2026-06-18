@extends('layouts.app')
@section('title', $dudi->nama)

@push('styles')
<style>
    /* === HEADER === */
    .profile-header {
        background: linear-gradient(135deg, #11998e, #38ef7d);
        padding: 32px 36px;
        position: relative;
        overflow: hidden;
    }
    .profile-header::after {
        content: '';
        position: absolute;
        inset: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.06'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    .profile-avatar {
        width: 80px; height: 80px;
        border-radius: 16px;
        object-fit: cover;
        border: 3px solid rgba(255,255,255,0.35);
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: #11998e;
        box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        flex-shrink: 0;
    }
    .profile-header .company-name {
        font-size: 1.25rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin-bottom: 8px;
    }
    .badge-header {
        background: rgba(255,255,255,0.18);
        color: #fff;
        padding: 4px 13px;
        border-radius: 30px;
        font-size: 0.72rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
        backdrop-filter: blur(4px);
        border: 1px solid rgba(255,255,255,0.08);
    }
    .badge-header i { font-size: 0.6rem; width: 12px; text-align: center; }

    /* === CARD === */
    .detail-card {
        background: var(--card-bg);
        border: none;
        border-radius: 20px;
        box-shadow: 0 6px 20px var(--card-shadow);
        border: 1px solid var(--card-border);
        overflow: hidden;
    }
    .detail-card .card-body { padding: 28px 32px; }

    /* === INFO CARD === */
    .info-card {
        background: var(--light-bg);
        border-radius: 14px;
        padding: 20px 22px;
        border: 1px solid var(--card-border);
        height: 100%;
        transition: box-shadow 0.25s;
    }
    .info-card:hover {
        box-shadow: 0 4px 16px var(--card-hover-shadow);
    }
    .info-card .card-title {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #11998e;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 7px;
    }
    .info-card .card-title i {
        font-size: 0.75rem;
        width: 16px;
        text-align: center;
        flex-shrink: 0;
    }
    .info-row {
        display: flex;
        flex-direction: column;
        gap: 1px;
    }
    .info-row + .info-row {
        margin-top: 14px;
    }
    .info-label {
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #94a3b8;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .info-label i {
        font-size: 0.6rem;
        width: 16px;
        text-align: center;
        flex-shrink: 0;
    }
    .info-value {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-primary);
        padding-left: 22px;
        word-break: break-word;
    }

    /* === STAT CARDS (Kuota) === */
    .stat-kuota {
        background: var(--light-bg);
        border-radius: 14px;
        padding: 22px 14px;
        text-align: center;
        border: 1px solid var(--card-border);
        height: 100%;
        transition: transform 0.25s;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .stat-kuota:hover { transform: translateY(-2px); }
    .stat-kuota .num {
        font-size: 2.2rem;
        font-weight: 800;
        line-height: 1.1;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .stat-kuota .lbl {
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #94a3b8;
        font-weight: 700;
        margin-top: 4px;
        display: block;
    }
    .stat-kuota .sub {
        font-size: 0.68rem;
        color: #94a3b8;
        margin-top: 2px;
    }

    /* === UNIFORM TAGS === */
    .tag-uniform {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 13px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.72rem;
        background: rgba(17,153,142,0.07);
        color: #0e8278;
        border: 1px solid rgba(17,153,142,0.1);
    }
    .tag-uniform i {
        font-size: 0.6rem;
        width: 12px;
        text-align: center;
    }

    /* === BUTTONS === */
    .btn-action {
        border-radius: 11px;
        padding: 10px 24px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: all 0.3s;
        text-decoration: none;
        border: none;
    }
    .btn-pdf {
        background: #dc2626;
        color: #fff;
        box-shadow: 0 3px 12px rgba(220,38,38,0.15);
    }
    .btn-pdf:hover { background: #b91c1c; color: #fff; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(220,38,38,0.2); }
    .btn-edit {
        background: #f59e0b;
        color: #fff;
        box-shadow: 0 3px 12px rgba(245,158,11,0.15);
    }
    .btn-edit:hover { background: #d97706; color: #fff; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(245,158,11,0.2); }
    .btn-wa {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 9px 16px;
        border-radius: 10px;
        background: #25D366;
        color: #fff;
        font-weight: 600;
        font-size: 0.82rem;
        text-decoration: none;
        transition: all 0.3s;
        border: none;
        margin-top: 10px;
        width: 100%;
    }
    .btn-wa:hover { background: #1ebe5c; color: #fff; transform: translateY(-1px); box-shadow: 0 4px 14px rgba(37,211,102,0.25); }
    .btn-wa i { font-size: 0.9rem; }
    .btn-back {
        border: 1.5px solid #e2e8f0;
        border-radius: 11px;
        padding: 9px 22px;
        font-weight: 600;
        font-size: 0.85rem;
        color: #64748b;
        transition: all 0.2s;
        background: transparent;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-back:hover { border-color: #11998e; color: #11998e; background: rgba(17,153,142,0.04); }

    /* === BUTTONS ROW (Left Column) === */
    .buttons-row {
        display: flex;
        gap: 10px;
        margin-top: 18px;
    }
    .buttons-row .btn-action {
        flex: 1;
        justify-content: center;
    }

    /* === TABLE === */
    .table-wrap {
        background: var(--card-bg);
        border: 1px solid var(--card-border);
        border-radius: 20px;
        box-shadow: 0 6px 20px var(--card-shadow);
        overflow: hidden;
        padding: 24px 28px;
    }
    .table-wrap .section-title {
        font-size: 0.85rem;
        font-weight: 700;
        color: #11998e;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .table-wrap .section-title i { font-size: 0.8rem; width: 16px; text-align: center; }

    /* === RESPONSIVE === */
    @media (max-width: 768px) {
        .profile-header { padding: 22px 18px; }
        .profile-avatar { width: 60px; height: 60px; font-size: 1.4rem; }
        .detail-card .card-body { padding: 18px; }
        .table-wrap { padding: 16px; }
        .stat-kuota .num { font-size: 1.4rem; }
        .stat-kuota { padding: 14px 10px; }
        .buttons-row { flex-direction: column; }
        .info-card { padding: 16px; }
    }
</style>
@endpush

@section('content')

{{-- ===== HEADER =====}}
<div class="profile-card mb-4">
    <div class="profile-header">
        <div class="d-flex align-items-center gap-3 position-relative" style="z-index:1;">
            <div class="profile-avatar"><i class="fa fa-building"></i></div>
            <div class="text-white" style="min-width:0;">
                <h4 class="company-name">{{ $dudi->nama }}</h4>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge-header">
                        <i class="fa fa-tag"></i>{{ $dudi->jenis ?? '-' }}
                    </span>
                    <span class="badge-header">
                        <i class="fa fa-briefcase"></i>{{ $dudi->bidang_usaha ?? '-' }}
                    </span>
                    <span class="badge-header status-{{ $dudi->status }}">
                        <i class="fa fa-circle"></i>{{ ucfirst($dudi->status) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="p-4">
        <div class="row g-4">

            {{-- ===== KOLOM KIRI: Kontak Person + Tombol =====}}
            <div class="col-lg-4 d-flex flex-column">
                <div class="info-card flex-grow-1">
                    <div class="card-title"><i class="fa fa-address-card"></i>Kontak Person</div>
                    <div>
                        @if($dudi->nama_pic)
                        <div class="info-row">
                            <div class="info-label"><i class="fa fa-user"></i>PIC</div>
                            <div class="info-value">{{ $dudi->nama_pic }}</div>
                        </div>
                        @endif
                        @if($dudi->whatsapp_pic)
                        <div class="info-row">
                            <div class="info-label"><i class="fab fa-whatsapp"></i>WhatsApp</div>
                            <div class="info-value">{{ $dudi->whatsapp_pic }}</div>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $dudi->whatsapp_pic) }}" target="_blank" class="btn-wa">
                                <i class="fab fa-whatsapp"></i> Chat via WhatsApp
                            </a>
                        </div>
                        @endif
                        <div class="info-row">
                            <div class="info-label"><i class="fa fa-phone"></i>Telepon</div>
                            <div class="info-value">{{ $dudi->telepon ?? '-' }}</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label"><i class="fa fa-envelope"></i>Email</div>
                            <div class="info-value">{{ $dudi->email ?? '-' }}</div>
                        </div>
                        @if($dudi->website)
                        <div class="info-row">
                            <div class="info-label"><i class="fa fa-globe"></i>Website</div>
                            <div class="info-value">
                                <a href="{{ $dudi->website }}" target="_blank" style="color:#11998e;text-decoration:none;font-weight:600;">{{ $dudi->website }}</a>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="buttons-row flex gap-2">
                    <a href="{{ route('dudi.exportPdf', $dudi->id) }}" class="btn-pdf">
                        <i class="fa-solid fa-file-pdf"></i> Cetak PDF
                    </a>
                    <a href="{{ route('dudi.edit', $dudi) }}" class="btn btn-gradient">
                        <i class="fa fa-edit"></i> Edit Data
                    </a>
                </div>
            </div>

            {{-- ===== KOLOM KANAN: Statistik + Info =====}}
            <div class="col-lg-8">
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <div class="stat-kuota">
                            <div class="num" style="color:#11998e;">{{ $dudi->kuota_pkl }}</div>
                            <span class="lbl">Kuota PKL</span>
                            <div class="sub">Siswa</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-kuota">
                            <div class="num" style="color:#f59e0b;">{{ $totalPkl }}</div>
                            <span class="lbl">Sudah Terpakai</span>
                            <div class="sub">Siswa</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-kuota">
                            <div class="num" style="color:{{ $sisaKuota > 0 ? '#11998e' : '#dc2626' }};">{{ max($sisaKuota, 0) }}</div>
                            <span class="lbl">Sisa Kuota</span>
                            <div class="sub">Siswa</div>
                        </div>
                    </div>
                </div>

                @if($dudi->deskripsi)
                <div class="info-card mb-3">
                    <div class="card-title"><i class="fa fa-info-circle"></i>Tentang Perusahaan</div>
                    <div class="info-row">
                        <div class="info-value">{{ $dudi->deskripsi }}</div>
                    </div>
                </div>
                @endif

                @if($dudi->keahlian_dibutuhkan)
                <div class="info-card mb-3">
                    <div class="card-title"><i class="fa fa-star"></i>Keahlian yang Dibutuhkan</div>
                    <div class="d-flex flex-wrap gap-2" style="padding-left:22px;">
                        @foreach(explode(',', $dudi->keahlian_dibutuhkan) as $skill)
                            <span class="tag-uniform"><i class="fa fa-check-circle"></i>{{ trim($skill) }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- ===== AKUN TERHUBUNG =====}}
                <div class="info-card">
                    <div class="card-title"><i class="fa fa-link"></i>Akun Pengguna Terhubung</div>
                    @if($dudi->users->count() > 0)
                        @foreach($dudi->users as $linkedUser)
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2 p-2 rounded" style="background: rgba(17,153,142,0.05); border: 1px solid rgba(17,153,142,0.1);">
                            <div class="d-flex align-items-center gap-2" style="flex:1;min-width:0;">
                                <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px; font-size: 0.75rem; flex-shrink: 0;">
                                    {{ substr($linkedUser->name, 0, 1) }}
                                </div>
                                <div style="min-width:0;">
                                    <small class="fw-bold text-dark d-block" style="font-size: 0.78rem;">{{ $linkedUser->name }}</small>
                                    <small class="text-muted d-block text-truncate" style="font-size: 0.65rem;">{{ $linkedUser->email }}</small>
                                </div>
                            </div>
                            <form action="{{ route('dudi.unlinkUser', [$dudi, $linkedUser]) }}" method="POST" onsubmit="return confirm('Putuskan akses akun {{ $linkedUser->email }} dari perusahaan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger border-0" style="font-size: 0.7rem; font-weight: 600;" title="Putuskan">
                                    <i class="fa fa-unlink"></i>
                                </button>
                            </form>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center text-muted py-2">
                            <small><i class="fa fa-user-slash me-1"></i>Belum ada akun terhubung</small>
                        </div>
                    @endif
                    <button type="button" class="btn btn-sm btn-gradient text-white w-100 mt-2" style="font-size: 0.75rem; padding: 6px 12px;" data-bs-toggle="modal" data-bs-target="#linkUserModal">
                        <i class="fa fa-link me-1"></i> Hubungkan Akun
                    </button>
                </div>

                <div class="info-card">
                    <div class="card-title"><i class="fa fa-map-pin"></i>Alamat &amp; Lokasi</div>
                    <div class="info-row">
                        <div class="info-value">{{ $dudi->alamat ?? '-' }}</div>
                    </div>
                    <div class="d-flex flex-wrap gap-2" style="padding-left:22px;margin-top:8px;">
                        @if($dudi->kota)
                        <span class="tag-uniform"><i class="fa fa-city"></i>{{ $dudi->kota }}</span>
                        @endif
                        @if($dudi->provinsi)
                        <span class="tag-uniform"><i class="fa fa-map"></i>{{ $dudi->provinsi }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===== HISTORI PKL =====}}
<div class="card shadow-sm border-0 rounded-4 p-4 mt-4">
    <h6 class="fw-bold mb-3" style="color:#11998e;"><i class="fa fa-history me-2"></i>Histori Penempatan PKL</h6>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width:40px;">#</th>
                    <th>Nama Siswa</th>
                    <th style="width:100px;">NIS</th>
                    <th style="width:120px;">Jurusan</th>
                    <th>Periode</th>
                    <th style="width:100px;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dudi->pkls as $pkl)
                <tr>
                    <td class="text-muted fw-bold">{{ $loop->iteration }}</td>
                    <td><span class="fw-semibold text-dark">{{ $pkl->nama_siswa }}</span></td>
                    <td>{{ $pkl->nis ?? '-' }}</td>
                    <td>{{ $pkl->jurusan ?? '-' }}</td>
                    <td>
                        <small class="text-muted">
                            {{ \Carbon\Carbon::parse($pkl->tanggal_mulai)->format('d M Y') }}
                            &mdash;
                            {{ \Carbon\Carbon::parse($pkl->tanggal_selesai)->format('d M Y') }}
                        </small>
                    </td>
                    <td>
                        <span class="badge-status {{ $pkl->status }}">
                            <i class="fa fa-circle"></i> {{ ucfirst($pkl->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4">
                        <i class="fa fa-users fa-2x text-muted mb-2" style="opacity:0.3;"></i>
                        <p class="text-muted mb-0">Belum ada siswa PKL di mitra ini.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        <a href="{{ route('dudi.index') }}" class="btn-back">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

{{-- ===== SERAPAN LULUSAN =====}}
<div class="card shadow-sm border-0 rounded-4 p-4 mt-4">
    <h6 class="fw-bold mb-3" style="color:#11998e;"><i class="fa-solid fa-user-graduate me-2"></i>Serapan Lulusan</h6>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width:40px;">#</th>
                    <th>Nama Alumni</th>
                    <th style="width:110px;">Jurusan</th>
                    <th style="width:90px;">Tahun Lulus</th>
                    <th style="width:130px;">Posisi</th>
                    <th style="width:110px;">Tgl Masuk</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dudi->serapanLulusans as $s)
                <tr>
                    <td class="text-muted fw-bold">{{ $loop->iteration }}</td>
                    <td><span class="fw-semibold text-dark">{{ $s->nama_alumni }}</span></td>
                    <td>{{ $s->jurusan ?? '-' }}</td>
                    <td><span class="fw-semibold">{{ $s->tahun_lulus ?? '-' }}</span></td>
                    <td>{{ $s->posisi ?? '-' }}</td>
                    <td><small class="text-muted">{{ $s->tanggal_masuk ? \Carbon\Carbon::parse($s->tanggal_masuk)->format('d M Y') : '-' }}</small></td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4">
                        <i class="fa-solid fa-user-graduate fa-2x text-muted mb-2" style="opacity:0.3;"></i>
                        <p class="text-muted mb-0">Belum ada alumni yang bekerja di mitra ini.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ===== MODAL HUBUNGKAN AKUN =====}}
<div class="modal fade" id="linkUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="{{ route('dudi.linkUser', $dudi) }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0" style="padding: 24px 28px 0;">
                    <h6 class="fw-bold m-0 text-dark" style="font-size: 1rem;">
                        <i class="fa fa-link text-success me-2"></i>Hubungkan Akun Perusahaan
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="padding: 20px 28px;">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark" style="font-size: 0.8rem;">
                            <i class="fa-regular fa-envelope me-1 text-success"></i> Pilih Akun User
                        </label>
                        <select name="user_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" required style="padding: 10px 14px; border-radius: 10px; font-size: 0.85rem;">
                            <option value="">Pilih Akun</option>
                            @foreach($availableUsers as $u)
                            <option value="{{ $u->id }}">
                                {{ $u->name }} ({{ $u->email }})
                            </option>
                            @endforeach
                        </select>
                        <small class="text-muted" style="font-size: 0.7rem;">
                            <i class="fa fa-info-circle me-1"></i>Hanya akun dengan role Perusahaan yang ditampilkan.
                        </small>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0" style="padding: 0 28px 20px;">
                    <button type="button" class="btn btn-light fw-semibold px-4" data-bs-dismiss="modal" style="border-radius: 10px; font-size: 0.85rem;">Batal</button>
                    <button type="submit" class="btn btn-gradient text-white fw-semibold px-4" style="border-radius: 10px; font-size: 0.85rem;">
                        <i class="fa fa-link me-1"></i> Hubungkan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ===== RIWAYAT BEASISWA =====}}
<div class="card shadow-sm border-0 rounded-4 p-4 mt-4">
    <h6 class="fw-bold mb-3" style="color:#11998e;"><i class="fa-solid fa-graduation-cap me-2"></i>Riwayat Beasiswa</h6>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width:40px;">#</th>
                    <th>Nama Siswa</th>
                    <th style="width:120px;">NISN</th>
                    <th style="width:140px;">Nominal</th>
                    <th>Periode</th>
                    <th style="width:100px;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dudi->beasiswas as $b)
                <tr>
                    <td class="text-muted fw-bold">{{ $loop->iteration }}</td>
                    <td><span class="fw-semibold text-dark">{{ $b->nama_siswa }}</span></td>
                    <td>{{ $b->nisn ?? '-' }}</td>
                    <td><span class="fw-bold text-success">Rp{{ number_format($b->nominal, 0, ',', '.') }}</span></td>
                    <td>
                        <small class="text-muted">
                            {{ $b->tanggal_mulai ? \Carbon\Carbon::parse($b->tanggal_mulai)->format('d M Y') : '-' }}
                            &mdash;
                            {{ $b->tanggal_selesai ? \Carbon\Carbon::parse($b->tanggal_selesai)->format('d M Y') : '-' }}
                        </small>
                    </td>
                    <td>
                        <span class="badge-status {{ $b->status_beasiswa }}">
                            <i class="fa fa-circle"></i> {{ ucfirst($b->status_beasiswa) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4">
                        <i class="fa-solid fa-graduation-cap fa-2x text-muted mb-2" style="opacity:0.3;"></i>
                        <p class="text-muted mb-0">Belum ada beasiswa dari mitra ini.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('styles')
<style>
    .badge-status {
        padding: 3px 11px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.68rem;
        letter-spacing: 0.3px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .badge-status i { font-size: 0.38rem; }
    .badge-status.aktif { background: rgba(56,239,125,0.12); color: #0e8278; }
    .badge-status.nonaktif { background: rgba(239,68,68,0.08); color: #dc2626; }
    .badge-status.selesai { background: rgba(56,239,125,0.12); color: #0e8278; }
    .badge-status.berlangsung { background: rgba(59,130,246,0.1); color: #2563eb; }
    .badge-status.dibatalkan { background: rgba(239,68,68,0.08); color: #dc2626; }

    .table thead th {
        background: #11998e;
        color: #fff;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        padding: 13px 12px;
        font-weight: 600;
    }
    .table tbody td {
        padding: 12px 12px;
        vertical-align: middle;
        font-size: 0.85rem;
        border-color: rgba(17,153,142,0.08);
        word-break: break-word;
    }
    .table.table-bordered { border-color: rgba(17,153,142,0.18); }
    .table.table-bordered thead th,
    .table.table-bordered tbody td { border-color: rgba(17,153,142,0.08); }
    .table-hover tbody tr:hover {
        background: rgba(17,153,142,0.07) !important;
        transform: scale(1.002);
    }
    .table tbody tr:nth-child(even) {
        background: rgba(17,153,142,0.04);
    }
</style>
@endpush


