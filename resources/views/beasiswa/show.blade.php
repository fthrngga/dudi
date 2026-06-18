@extends('layouts.app')
@section('title', 'Detail Beasiswa')

@push('styles')
<style>
    .profile-header {
        background: linear-gradient(135deg, #11998e, #38ef7d);
        padding: 32px 36px;
        position: relative;
        overflow: hidden;
        border-radius: 20px 20px 0 0;
    }
    .profile-header::after {
        content: '';
        position: absolute;
        inset: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.06'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    .detail-card {
        background: var(--card-bg);
        border: none;
        border-radius: 20px;
        box-shadow: 0 6px 20px var(--card-shadow);
        border: 1px solid var(--card-border);
        overflow: hidden;
    }
    .detail-card .card-body { padding: 28px 32px; }
    .info-card {
        background: var(--light-bg);
        border-radius: 14px;
        padding: 20px 22px;
        border: 1px solid var(--card-border);
        height: 100%;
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
    .info-card .card-title i { font-size: 0.75rem; width: 16px; text-align: center; }
    .info-row { display: flex; flex-direction: column; gap: 1px; }
    .info-row + .info-row { margin-top: 14px; }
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
    .info-label i { font-size: 0.6rem; width: 16px; text-align: center; }
    .info-value {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-primary);
        padding-left: 22px;
        word-break: break-word;
    }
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
    .nominal-display {
        font-size: 2rem;
        font-weight: 800;
        color: #11998e;
        letter-spacing: -0.03em;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
</style>
@endpush

@section('content')
<div class="profile-card">
    <div class="profile-header">
        <div class="d-flex align-items-center gap-3 position-relative" style="z-index:1;">
            <div class="profile-avatar-icon">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <div class="text-white">
                <h4 class="fw-bold m-0" style="font-size: 1.3rem; letter-spacing: -0.02em;">{{ $beasiswa->nama_siswa }}</h4>
                <div class="d-flex flex-wrap gap-2 mt-2">
                    <span class="badge-header" style="background: rgba(255,255,255,0.18); color: #fff; padding: 4px 13px; border-radius: 30px; font-size: 0.72rem; font-weight: 600; display: inline-flex; align-items: center; gap: 5px; backdrop-filter: blur(4px); border: 1px solid rgba(255,255,255,0.08);">
                        <i class="fa fa-tag"></i> {{ $beasiswa->nisn ?? 'NISN: -' }}
                    </span>
                    <span class="badge-header" style="background: rgba(255,255,255,0.18); color: #fff; padding: 4px 13px; border-radius: 30px; font-size: 0.72rem; font-weight: 600; display: inline-flex; align-items: center; gap: 5px; backdrop-filter: blur(4px); border: 1px solid rgba(255,255,255,0.08);">
                        <i class="fa fa-circle"></i> {{ ucfirst($beasiswa->status_beasiswa) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="p-4">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="info-card text-center">
                    <div class="card-title justify-content-center"><i class="fa fa-money-bill-wave"></i>Nominal Beasiswa</div>
                    <div class="nominal-display">Rp{{ number_format($beasiswa->nominal, 0, ',', '.') }}</div>
                    <small class="text-muted" style="font-size: 0.7rem;">Total dana diterima</small>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="info-card">
                    <div class="card-title"><i class="fa fa-info-circle"></i>Detail Beasiswa</div>
                    <div>
                        <div class="info-row">
                            <div class="info-label"><i class="fa fa-building"></i>Mitra DUDI</div>
                            <div class="info-value">
                                <a href="{{ route('dudi.show', $beasiswa->dudi) }}" style="color: #11998e; text-decoration: none; font-weight: 600;">
                                    {{ $beasiswa->dudi->nama ?? '-' }}
                                </a>
                            </div>
                        </div>
                        @if($beasiswa->mou)
                        <div class="info-row">
                            <div class="info-label"><i class="fa fa-file-signature"></i>MoU Terkait</div>
                            <div class="info-value">
                                <a href="{{ route('mou.show', $beasiswa->mou) }}" style="color: #11998e; text-decoration: none; font-weight: 600;">
                                    {{ $beasiswa->mou->nomor_mou ?? '-' }}
                                </a>
                            </div>
                        </div>
                        @endif
                        <div class="info-row">
                            <div class="info-label"><i class="fa fa-calendar-day"></i>Periode</div>
                            <div class="info-value">
                                @if($beasiswa->tanggal_mulai)
                                    {{ \Carbon\Carbon::parse($beasiswa->tanggal_mulai)->format('d F Y') }}
                                @else
                                    -
                                @endif
                                &mdash;
                                @if($beasiswa->tanggal_selesai)
                                    {{ \Carbon\Carbon::parse($beasiswa->tanggal_selesai)->format('d F Y') }}
                                @else
                                    -
                                @endif
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-label"><i class="fa fa-toggle-on"></i>Status</div>
                            <div class="info-value">
                                <span class="badge-status {{ $beasiswa->status_beasiswa }}">
                                    <i class="fa fa-circle"></i> {{ ucfirst($beasiswa->status_beasiswa) }}
                                </span>
                            </div>
                        </div>
                        @if($beasiswa->deskripsi)
                        <div class="info-row">
                            <div class="info-label"><i class="fa fa-align-left"></i>Deskripsi</div>
                            <div class="info-value">{{ $beasiswa->deskripsi }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-3 mt-4">
            <a href="{{ route('beasiswa.edit', $beasiswa) }}" class="btn btn-gradient">
                <i class="fa fa-edit"></i> Edit Beasiswa
            </a>
            <a href="{{ route('beasiswa.index') }}" class="btn-back">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .badge-status { padding: 3px 11px; border-radius: 30px; font-weight: 600; font-size: 0.68rem; letter-spacing: 0.3px; display: inline-flex; align-items: center; gap: 5px; }
    .badge-status i { font-size: 0.38rem; }
    .badge-status.aktif { background: rgba(56,239,125,0.12); color: #0e8278; }
    .badge-status.selesai { background: rgba(59,130,246,0.12); color: #2563eb; }
</style>
@endpush
