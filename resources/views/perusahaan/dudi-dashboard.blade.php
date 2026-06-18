@extends('layouts.perusahaan')
@section('title', 'Dashboard Perusahaan')

@push('styles')
<style>
    .profile-card {
        background: linear-gradient(135deg, #11998e, #38ef7d);
        border-radius: 20px;
        padding: 32px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 12px 40px rgba(17, 153, 142, 0.25), 0 4px 12px rgba(0, 0, 0, 0.06);
        transition: box-shadow 0.4s ease;
    }
    .profile-card:hover {
        box-shadow: 0 18px 50px rgba(17, 153, 142, 0.3), 0 6px 18px rgba(0, 0, 0, 0.08);
    }

    .profile-card::after {
        content: '';
        position: absolute;
        inset: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.06'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        pointer-events: none;
    }

    .profile-avatar {
        width: 80px;
        height: 80px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2rem;
        color: #fff;
        backdrop-filter: blur(4px);
        flex-shrink: 0;
        position: relative;
        overflow: hidden;
    }
    .profile-avatar.has-logo {
        background: rgba(255,255,255,0.95);
        padding: 6px;
    }
    .profile-avatar.no-logo {
        background: rgba(255,255,255,0.2);
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 700;
        letter-spacing: -0.03em;
        text-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .profile-avatar img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        border-radius: 14px;
    }

    .profile-avatar-ring {
        position: absolute;
        inset: -3px;
        border-radius: 23px;
        border: 2.5px solid rgba(255,255,255,0.25);
        pointer-events: none;
    }

    .info-label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #94a3b8;
        font-weight: 600;
    }
    .info-label i {
        width: 16px;
        text-align: center;
        margin-right: 6px;
        font-size: 0.75rem;
    }

    .info-value {
        font-size: 0.92rem;
        font-weight: 600;
        color: #1e293b;
        word-break: break-word;
    }

    .stat-card-detail {
        background: rgba(255,255,255,0.75);
        border-radius: 16px;
        padding: 20px;
        border: 1px solid rgba(255,255,255,0.9);
        transition: all 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        cursor: default;
    }

    .stat-card-detail:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.07);
        background: rgba(255,255,255,0.9);
    }

    .stat-card-detail .stats-number {
        font-size: 1.6rem;
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.03em;
    }
    .stat-card-detail small {
        display: block;
        margin-top: 4px;
    }

    .progress-kuota {
        height: 12px;
        border-radius: 10px;
        background: #f1f5f9;
    }

    .progress-kuota .progress-bar {
        border-radius: 10px;
        transition: width 1.2s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }

    .timeline-mou {
        position: relative;
        padding-left: 30px;
    }

    .timeline-mou::before {
        content: '';
        position: absolute;
        left: 10px;
        top: 8px;
        bottom: 8px;
        width: 2.5px;
        background: linear-gradient(180deg, #11998e, #38ef7d);
        border-radius: 10px;
    }

    .timeline-item {
        position: relative;
        padding-bottom: 24px;
    }

    .timeline-item:last-child {
        padding-bottom: 0;
    }

    .timeline-dot {
        position: absolute;
        left: -24px;
        top: 4px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #11998e;
        border: 3px solid #f0f4f3;
        box-shadow: 0 0 0 3px rgba(17,153,142,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.5rem;
        color: #fff;
    }

    .timeline-dot.active {
        background: #38ef7d;
        box-shadow: 0 0 0 3px rgba(56,239,125,0.25);
    }

    .timeline-dot.expired {
        background: #e2e8f0;
        box-shadow: none;
    }

    .badge-mou-status {
        font-size: 0.6rem;
        border-radius: 30px;
        padding: 4px 12px;
        font-weight: 600;
        letter-spacing: 0.2px;
    }

    .btn-outline-mou {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 18px;
        border-radius: 30px;
        font-size: 0.72rem;
        font-weight: 700;
        color: #11998e;
        background: rgba(17,153,142,0.06);
        border: 1.5px solid rgba(17,153,142,0.15);
        text-decoration: none;
        transition: all 0.25s ease;
        cursor: pointer;
    }
    .btn-outline-mou:hover {
        background: #11998e;
        color: #fff;
        border-color: #11998e;
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(17,153,142,0.2);
    }

    .btn-edit-profil {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 16px;
        border-radius: 30px;
        font-size: 0.7rem;
        font-weight: 700;
        color: #64748b;
        background: rgba(100,116,139,0.06);
        border: 1.5px solid rgba(100,116,139,0.12);
        text-decoration: none;
        transition: all 0.25s ease;
        cursor: pointer;
        margin-top: 10px;
    }
    .btn-edit-profil:hover {
        background: #11998e;
        color: #fff;
        border-color: #11998e;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(17,153,142,0.15);
    }

    .info-table-icon {
        width: 18px;
        text-align: center;
        margin-right: 8px;
        font-size: 0.82rem;
        color: #11998e;
        flex-shrink: 0;
    }
    .info-table-label {
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #94a3b8;
        font-weight: 600;
        white-space: nowrap;
    }
    .info-table-value {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1e293b;
    }

    .dudi-selector {
        background: rgba(255,255,255,0.15);
        border: 1px solid rgba(255,255,255,0.2);
        border-radius: 12px;
        color: #fff;
        padding: 8px 16px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        backdrop-filter: blur(4px);
        min-width: 200px;
    }
    .dudi-selector option {
        color: #1e293b;
        background: #fff;
    }
</style>
@endpush

@section('content')

@if(!$dudi)
<div class="alert alert-warning d-flex align-items-center gap-3 p-4 rounded-4 border-0 shadow-sm" style="background: #fef3c7; color: #92400e;">
    <i class="fa-solid fa-triangle-exclamation fs-3"></i>
    <div>
        <h6 class="fw-bold m-0">Profil Perusahaan Belum Terhubung</h6>
        <small class="m-0">Akun Anda belum terhubung dengan data perusahaan. Silakan hubungi admin sekolah untuk menghubungkan profil perusahaan Anda.</small>
    </div>
</div>
@else

<div class="scroll-reveal profile-card mb-4">
    <div class="d-flex align-items-center gap-4 position-relative flex-wrap" style="z-index: 1;">
        <div class="profile-avatar {{ !empty($dudi->logo) ? 'has-logo' : 'no-logo' }}">
            @if(!empty($dudi->logo) && file_exists(public_path('storage/' . $dudi->logo)))
                <img src="{{ asset('storage/' . $dudi->logo) }}" alt="{{ $dudi->nama }}">
            @else
                <span>{{ substr($dudi->nama, 0, 1) }}</span>
            @endif
            <div class="profile-avatar-ring"></div>
        </div>
        <div class="text-white flex-grow-1">
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <div>
                    <span class="badge bg-white text-success fw-bold px-3 py-2 mb-2" style="border-radius: 30px; font-size: 0.65rem;">
                        <i class="fa-solid fa-building me-1"></i> {{ $dudi->jenis ?? 'Mitra Perusahaan' }}
                    </span>
                    <h3 class="fw-bold m-0 text-white" style="font-weight: 800 !important; letter-spacing: -0.03em;">{{ $dudi->nama }}</h3>
                    <p class="small m-0 mt-1" style="color: rgba(255,255,255,0.8);">
                        <i class="fa-solid fa-location-dot me-1"></i> {{ $dudi->alamat ? $dudi->alamat . ', ' : '' }}{{ $dudi->kota ?? 'Pekanbaru' }}, {{ $dudi->provinsi ?? 'Riau' }}
                    </p>
                    @if($dudi->bidang_usaha)
                    <span class="badge mt-2" style="background: rgba(255,255,255,0.15); color: #fff; border: 1px solid rgba(255,255,255,0.2); border-radius: 30px; font-size: 0.68rem; font-weight: 600; padding: 4px 14px;">
                        <i class="fa-solid fa-briefcase me-1"></i> {{ $dudi->bidang_usaha }}
                    </span>
                    @endif
                </div>
                @if($dudis && $dudis->count() > 1)
                <div class="ms-md-auto">
                    <form method="GET" action="{{ route('perusahaan.dashboard.dudi.show', '__dudi_id__') }}" id="dudiSwitchForm">
                        <select class="dudi-selector" id="dudiSwitch" onchange="switchDudi(this.value)">
                            @foreach($dudis as $d)
                            <option value="{{ $d->id }}" {{ $d->id === $dudi->id ? 'selected' : '' }}>
                                {{ $d->nama }} ({{ $d->kode_dudi }})
                            </option>
                            @endforeach
                        </select>
                    </form>
                    <script>
                    function switchDudi(id) {
                        if (id) {
                            const url = '{{ route("perusahaan.dashboard.dudi.show", "__dudi_id__") }}'.replace('__dudi_id__', id);
                            window.location.href = url;
                        }
                    }
                    </script>
                </div>
                @endif
            </div>
        </div>
        <div class="d-none d-md-block text-center text-white">
            <div style="font-size: 2rem; font-weight: 800; line-height: 1;">{{ $sisaKuota }}</div>
            <small style="font-size: 0.65rem; opacity: 0.75; font-weight: 600;">Sisa Kuota PKL</small>
        </div>
    </div>
</div>

<div class="row g-3 mb-4 scroll-reveal">
    <div class="col-md-3 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon bg-soft-green"><i class="fa-solid fa-handshake"></i></div>
                <div>
                    <div class="stats-number">{{ $totalMouAktif }}</div>
                    <div class="stats-label">MoU Aktif</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon bg-soft-blue"><i class="fa-solid fa-file-signature"></i></div>
                <div>
                    <div class="stats-number">{{ $totalMou }}</div>
                    <div class="stats-label">Total MoU</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon bg-soft-orange"><i class="fa-solid fa-user-graduate"></i></div>
                <div>
                    <div class="stats-number">{{ $totalPkl }}</div>
                    <div class="stats-label">Total Peserta PKL</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stats-card">
            <div class="stats-card-body">
                <div class="stats-icon bg-soft-purple"><i class="fa-solid fa-users"></i></div>
                <div>
                    <div class="stats-number">{{ $pklAktif }}</div>
                    <div class="stats-label">PKL Berlangsung</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4 scroll-reveal">
    <div class="col-lg-5">
        <div class="card premium-card p-4 h-100">
            <div class="d-flex align-items-center gap-2 mb-3">
                <div style="width: 32px; height: 32px; border-radius: 10px; background: rgba(17,153,142,0.1); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="fa-solid fa-circle-info text-success" style="font-size: 0.85rem;"></i>
                </div>
                <h6 class="fw-bold m-0 text-dark">Informasi Perusahaan</h6>
            </div>
            <div class="d-flex flex-column gap-3">
                <div class="d-flex align-items-start">
                    <span class="info-table-icon"><i class="fa-solid fa-building"></i></span>
                    <div style="flex:1;min-width:0;">
                        <div class="info-table-label">Nama</div>
                        <div class="info-table-value">{{ $dudi->nama }}</div>
                    </div>
                </div>
                <div class="d-flex align-items-start">
                    <span class="info-table-icon"><i class="fa-solid fa-tag"></i></span>
                    <div style="flex:1;min-width:0;">
                        <div class="info-table-label">Jenis</div>
                        <div class="info-table-value">{{ $dudi->jenis ?? '-' }}</div>
                    </div>
                </div>
                <div class="d-flex align-items-start">
                    <span class="info-table-icon"><i class="fa-solid fa-briefcase"></i></span>
                    <div style="flex:1;min-width:0;">
                        <div class="info-table-label">Bidang</div>
                        <div class="info-table-value">{{ $dudi->bidang_usaha ?? '-' }}</div>
                    </div>
                </div>
                <div class="d-flex align-items-start">
                    <span class="info-table-icon"><i class="fa-solid fa-location-dot"></i></span>
                    <div style="flex:1;min-width:0;">
                        <div class="info-table-label">Kota</div>
                        <div class="info-table-value">{{ $dudi->kota ?? '-' }}</div>
                    </div>
                </div>
                <div class="d-flex align-items-start">
                    <span class="info-table-icon"><i class="fa-solid fa-phone"></i></span>
                    <div style="flex:1;min-width:0;">
                        <div class="info-table-label">Telepon</div>
                        <div class="info-table-value">{{ $dudi->telepon ?? '-' }}</div>
                    </div>
                </div>
                <div class="d-flex align-items-start">
                    <span class="info-table-icon"><i class="fa-solid fa-envelope"></i></span>
                    <div style="flex:1;min-width:0;">
                        <div class="info-table-label">Email</div>
                        <div class="info-table-value">{{ $dudi->email ?? '-' }}</div>
                    </div>
                </div>
                <div class="d-flex align-items-start">
                    <span class="info-table-icon"><i class="fa-solid fa-user"></i></span>
                    <div style="flex:1;min-width:0;">
                        <div class="info-table-label">PIC</div>
                        <div class="info-table-value">{{ $dudi->nama_pic ?? '-' }}</div>
                    </div>
                </div>
                <div class="d-flex align-items-start">
                    <span class="info-table-icon"><i class="fa-brands fa-whatsapp"></i></span>
                    <div style="flex:1;min-width:0;">
                        <div class="info-table-label">WA PIC</div>
                        <div class="info-table-value">{{ $dudi->whatsapp_pic ?? '-' }}</div>
                    </div>
                </div>
                <div class="d-flex align-items-start">
                    <span class="info-table-icon"><i class="fa-solid fa-globe"></i></span>
                    <div style="flex:1;min-width:0;">
                        <div class="info-table-label">Website</div>
                        <div class="info-table-value">{{ $dudi->website ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card premium-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center gap-2">
                    <div style="width: 32px; height: 32px; border-radius: 10px; background: rgba(17,153,142,0.1); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fa-solid fa-file-signature text-success" style="font-size: 0.85rem;"></i>
                    </div>
                    <h6 class="fw-bold m-0 text-dark">Kerja Sama (MoU) Terbaru</h6>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-success fw-bold px-3 py-2" style="font-size: 0.65rem; border-radius: 30px;">{{ $totalMouAktif }} Aktif</span>
                    <a href="{{ route('perusahaan.mou') }}" class="btn-outline-mou">
                        <i class="fa-solid fa-eye"></i> Lihat Detail Dokumen
                    </a>
                </div>
            </div>

            @if($mouList->count() > 0)
            <div class="timeline-mou">
                @foreach($mouList as $mou)
                @php
                    $isActive = $mou->tanggal_berakhir >= now();
                    $isExpiring = $mou->tanggal_berakhir >= now() && $mou->tanggal_berakhir <= now()->addDays(30);
                @endphp
                <div class="timeline-item">
                    <div class="timeline-dot {{ $isActive ? 'active' : 'expired' }}">
                        <i class="fa-solid {{ $isActive ? 'fa-check' : 'fa-xmark' }}" style="font-size: 0.45rem;"></i>
                    </div>
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="fw-bold text-dark d-block" style="font-size: 0.85rem;">{{ $mou->nomor_mou }}</span>
                            <small class="text-muted">
                                {{ \Carbon\Carbon::parse($mou->tanggal_mulai)->format('d M Y') }}
                                —
                                {{ \Carbon\Carbon::parse($mou->tanggal_berakhir)->format('d M Y') }}
                            </small>
                        </div>
                        <div>
                            @if($isExpiring)
                            <span class="badge bg-warning bg-opacity-15 text-warning badge-mou-status">Akan Berakhir</span>
                            @elseif($isActive)
                            <span class="badge bg-success bg-opacity-10 text-success badge-mou-status">Aktif</span>
                            @else
                            <span class="badge bg-danger bg-opacity-10 text-danger badge-mou-status">Berakhir</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center text-muted py-5">
                <svg width="52" height="52" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                <div class="mt-2 small text-muted" style="font-weight: 500;">Belum ada dokumen MoU.</div>
            </div>
            @endif

            @if($dudi->deskripsi)
            <hr class="my-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="fa-solid fa-file-lines" style="color: #11998e; font-size: 0.78rem;"></i>
                    <small class="info-label d-block m-0">Deskripsi Perusahaan</small>
                </div>
                <p class="text-dark small mb-0" style="font-weight: 500; line-height: 1.6;">{{ $dudi->deskripsi }}</p>
                <a href="{{ route('perusahaan.profil') }}" class="btn-edit-profil">
                    <i class="fa-solid fa-pen"></i> Edit Profil Perusahaan
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

<div class="row g-4 mb-4 scroll-reveal">
    <div class="col-lg-6">
        <div class="card premium-card p-4 h-100">
            <div class="d-flex align-items-center gap-2 mb-3">
                <div style="width: 32px; height: 32px; border-radius: 10px; background: rgba(17,153,142,0.1); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="fa-solid fa-flask text-success" style="font-size: 0.85rem;"></i>
                </div>
                <h6 class="fw-bold m-0 text-dark">Kuota & Penempatan PKL</h6>
            </div>

            @php
                $kuota = $dudi->kuota_pkl ?? 0;
                $terisi = $dudi->terisi_pkl ?? 0;
                $pctTerisi = $kuota > 0 ? round(($terisi / $kuota) * 100) : 0;
            @endphp

            <div class="row g-3 mb-3">
                <div class="col-4 text-center">
                    <div class="stat-card-detail">
                        <div class="stats-number">{{ $kuota }}</div>
                        <small class="text-muted" style="font-size: 0.65rem; font-weight: 600;">Kuota Tersedia</small>
                    </div>
                </div>
                <div class="col-4 text-center">
                    <div class="stat-card-detail">
                        <div class="stats-number" style="color: #11998e;">{{ $terisi }}</div>
                        <small class="text-muted" style="font-size: 0.65rem; font-weight: 600;">Terisi</small>
                    </div>
                </div>
                <div class="col-4 text-center">
                    <div class="stat-card-detail">
                        <div class="stats-number" style="color: #f59e0b;">{{ max(0, $kuota - $terisi) }}</div>
                        <small class="text-muted" style="font-size: 0.65rem; font-weight: 600;">Sisa Kuota</small>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between mb-1">
                    <small class="fw-semibold text-dark">Kapasitas Terpakai</small>
                    <small class="fw-bold text-success">{{ $pctTerisi }}%</small>
                </div>
                <div class="progress progress-kuota">
                    <div class="progress-bar" style="width: {{ $pctTerisi }}%; background: linear-gradient(90deg, #11998e, #38ef7d);" role="progressbar" aria-valuenow="{{ $terisi }}" aria-valuemin="0" aria-valuemax="{{ $kuota }}"></div>
                </div>
            </div>

            @if($dudi->keahlian_dibutuhkan)
            <div class="mt-3">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="fa-solid fa-star" style="color: #11998e; font-size: 0.78rem;"></i>
                    <small class="info-label d-block m-0">Keahlian yang Dibutuhkan</small>
                </div>
                <p class="text-dark small mb-0" style="font-weight: 500;">{{ $dudi->keahlian_dibutuhkan }}</p>
            </div>
            @endif
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card premium-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center gap-2">
                    <div style="width: 32px; height: 32px; border-radius: 10px; background: rgba(17,153,142,0.1); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fa-solid fa-user-graduate text-success" style="font-size: 0.85rem;"></i>
                    </div>
                    <h6 class="fw-bold m-0 text-dark">Peserta PKL Terbaru</h6>
                </div>
                <span class="badge bg-primary fw-bold px-3 py-2" style="font-size: 0.65rem; border-radius: 30px;">{{ $totalPkl }} Total</span>
            </div>

            @if($pklList->count() > 0)
            <div class="table-responsive">
                <table class="table align-middle" style="font-size: 0.82rem;">
                    <thead>
                        <tr>
                            <th class="fw-bold text-white small">Nama Siswa</th>
                            <th class="fw-bold text-white small">Jurusan</th>
                            <th class="fw-bold text-white small">Periode</th>
                            <th class="fw-bold text-white small">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pklList as $pkl)
                        <tr>
                            <td><span class="fw-bold text-dark small">{{ $pkl->nama_siswa }}</span></td>
                            <td><small class="text-muted">{{ $pkl->jurusan ?? '-' }}</small></td>
                            <td><small class="text-muted">{{ $pkl->tanggal_mulai ? \Carbon\Carbon::parse($pkl->tanggal_mulai)->format('d/m/Y') : '-' }}</small></td>
                            <td>
                                @if($pkl->status == 'aktif')
                                <span class="badge-status aktif"><i class="fa-solid fa-circle"></i> Aktif</span>
                                @elseif($pkl->status == 'selesai')
                                <span class="badge-status selesai"><i class="fa-regular fa-circle-check"></i> Selesai</span>
                                @else
                                <span class="badge-status berakhir"><i class="fa-regular fa-circle-xmark"></i> {{ ucfirst($pkl->status) }}</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center text-muted py-5">
                <svg width="52" height="52" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                <div class="mt-2 small text-muted" style="font-weight: 500;">Belum ada peserta PKL ditempatkan.</div>
            </div>
            @endif

            @if(count($pklPerJurusan) > 0)
            <hr class="my-3">
            <div class="mt-2">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="fa-solid fa-chart-pie" style="color: #11998e; font-size: 0.78rem;"></i>
                    <small class="info-label d-block m-0">Distribusi per Jurusan</small>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($pklPerJurusan as $jurusan => $count)
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 d-inline-flex align-items-center gap-1" style="font-size: 0.7rem; border-radius: 30px; font-weight: 600;">
                        {{ $jurusan }} <strong>{{ $count }}</strong>
                    </span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@endif

@endsection
