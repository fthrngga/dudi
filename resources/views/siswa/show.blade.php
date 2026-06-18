@extends('layouts.app')
@section('title', 'Detail Data Siswa')

@push('styles')
<style>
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
    .badge-status { padding: 3px 11px; border-radius: 30px; font-weight: 600; font-size: 0.68rem; letter-spacing: 0.3px; display: inline-flex; align-items: center; gap: 5px; }
    .badge-status i { font-size: 0.38rem; }
    .badge-status.belum { background: rgba(148, 163, 184, 0.12); color: #64748b; }
    .badge-status.proses { background: rgba(251, 191, 36, 0.12); color: #b8860b; }
    .badge-status.aktif { background: rgba(56, 239, 125, 0.12); color: #0e8278; }
    .badge-status.selesai { background: rgba(59, 130, 246, 0.12); color: #2563eb; }
</style>
@endpush

@section('content')
<div class="profile-card">
    <div class="profile-header">
        <div class="d-flex align-items-center gap-3 position-relative" style="z-index:1;">
            <div class="profile-avatar-icon">
                <i class="fa-solid fa-user-graduate"></i>
            </div>
            <div class="text-white">
                <h4 class="fw-bold m-0" style="font-size:1.3rem;letter-spacing:-0.02em;">{{ $siswa->nama_lengkap }}</h4>
                <div class="d-flex flex-wrap gap-2 mt-2">
                    <span class="badge-header" style="background:rgba(255,255,255,0.18);color:#fff;padding:4px 13px;border-radius:30px;font-size:0.72rem;font-weight:600;display:inline-flex;align-items:center;gap:5px;backdrop-filter:blur(4px);border:1px solid rgba(255,255,255,0.08);">
                        <i class="fa fa-tag"></i> {{ $siswa->nisn }}
                    </span>
                    <span class="badge-header" style="background:rgba(255,255,255,0.18);color:#fff;padding:4px 13px;border-radius:30px;font-size:0.72rem;font-weight:600;display:inline-flex;align-items:center;gap:5px;backdrop-filter:blur(4px);border:1px solid rgba(255,255,255,0.08);">
                        <i class="fa fa-circle"></i>
                        @switch($siswa->status_pkl)
                            @case('belum') Belum PKL @break
                            @case('proses') Proses @break
                            @case('aktif') Sedang PKL @break
                            @case('selesai') Selesai PKL @break
                            @default {{ $siswa->status_pkl }}
                        @endswitch
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="p-4">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="info-card">
                    <div class="card-title"><i class="fa fa-info-circle"></i>Data Identitas</div>
                    <div>
                        <div class="info-row">
                            <div class="info-label"><i class="fa fa-id-card"></i>NISN</div>
                            <div class="info-value">{{ $siswa->nisn }}</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label"><i class="fa fa-id-card"></i>NIS</div>
                            <div class="info-value">{{ $siswa->nis ?? '-' }}</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label"><i class="fa fa-user"></i>Nama Lengkap</div>
                            <div class="info-value">{{ $siswa->nama_lengkap }}</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label"><i class="fa fa-layer-group"></i>Kelas</div>
                            <div class="info-value">{{ $siswa->kelas }}</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label"><i class="fa fa-book"></i>Jurusan</div>
                            <div class="info-value">{{ $siswa->jurusan }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="info-card">
                    <div class="card-title"><i class="fa fa-chart-bar"></i>Status PKL</div>
                    <div>
                        <div class="info-row">
                            <div class="info-label"><i class="fa fa-toggle-on"></i>Status PKL</div>
                            <div class="info-value">
                                <span class="badge-status {{ $siswa->status_pkl }}">
                                    <i class="fa fa-circle"></i>
                                    @switch($siswa->status_pkl)
                                        @case('belum') Belum @break
                                        @case('proses') Proses @break
                                        @case('aktif') Aktif @break
                                        @case('selesai') Selesai @break
                                        @default {{ $siswa->status_pkl }}
                                    @endswitch
                                </span>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-label"><i class="fa fa-calendar"></i>Terdaftar Sejak</div>
                            <div class="info-value">{{ \Carbon\Carbon::parse($siswa->created_at)->format('d F Y') }}</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label"><i class="fa fa-clock"></i>Terakhir Diperbarui</div>
                            <div class="info-value">{{ \Carbon\Carbon::parse($siswa->updated_at)->format('d F Y H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-3 mt-4">
            <a href="{{ route('admin.siswa.edit', $siswa) }}" class="btn btn-gradient">
                <i class="fa fa-edit"></i> Edit Data Siswa
            </a>
            <a href="{{ route('admin.siswa.index') }}" class="btn-back">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>
@endsection
