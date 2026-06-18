@extends('layouts.app')
@section('title', 'Detail Alumni')

@push('styles')
<style>
    .profile-header {
        background: linear-gradient(135deg, #11998e, #38ef7d);
        padding: 32px 36px; position: relative; overflow: hidden; border-radius: 20px 20px 0 0;
    }
    .profile-header::after {
        content: ''; position: absolute; inset: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.06'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    .detail-card { background: var(--card-bg); border: none; border-radius: 20px; box-shadow: 0 6px 20px var(--card-shadow); border: 1px solid var(--card-border); overflow: hidden; }
    .detail-card .card-body { padding: 28px 32px; }
    .info-card { background: var(--light-bg); border-radius: 14px; padding: 20px 22px; border: 1px solid var(--card-border); height: 100%; }
    .info-card .card-title { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #11998e; margin-bottom: 16px; display: flex; align-items: center; gap: 7px; }
    .info-card .card-title i { font-size: 0.75rem; width: 16px; text-align: center; }
    .info-row { display: flex; flex-direction: column; gap: 1px; }
    .info-row + .info-row { margin-top: 14px; }
    .info-label { font-size: 0.65rem; text-transform: uppercase; letter-spacing: 0.4px; color: #94a3b8; font-weight: 600; display: flex; align-items: center; gap: 6px; }
    .info-label i { font-size: 0.6rem; width: 16px; text-align: center; }
    .info-value { font-size: 0.9rem; font-weight: 600; color: var(--text-primary); padding-left: 22px; word-break: break-word; }
    .btn-back { border: 1.5px solid #e2e8f0; border-radius: 11px; padding: 9px 22px; font-weight: 600; font-size: 0.85rem; color: #64748b; transition: all 0.2s; background: transparent; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
    .btn-back:hover { border-color: #11998e; color: #11998e; background: rgba(17,153,142,0.04); }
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
                <h4 class="fw-bold m-0" style="font-size:1.3rem;letter-spacing:-0.02em;">{{ $serapanLulusan->nama_alumni }}</h4>
                <div class="d-flex flex-wrap gap-2 mt-2">
                    <span class="badge-header" style="background:rgba(255,255,255,0.18);color:#fff;padding:4px 13px;border-radius:30px;font-size:0.72rem;font-weight:600;display:inline-flex;align-items:center;gap:5px;backdrop-filter:blur(4px);border:1px solid rgba(255,255,255,0.08);">
                        <i class="fa fa-book"></i> {{ $serapanLulusan->jurusan ?? '-' }}
                    </span>
                    <span class="badge-header" style="background:rgba(255,255,255,0.18);color:#fff;padding:4px 13px;border-radius:30px;font-size:0.72rem;font-weight:600;display:inline-flex;align-items:center;gap:5px;backdrop-filter:blur(4px);border:1px solid rgba(255,255,255,0.08);">
                        <i class="fa fa-calendar-alt"></i> Lulus {{ $serapanLulusan->tahun_lulus ?? '-' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="p-4">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="info-card">
                    <div class="card-title"><i class="fa fa-briefcase"></i>Pekerjaan</div>
                    <div class="info-row">
                        <div class="info-label"><i class="fa fa-building"></i>Mitra DUDI</div>
                        <div class="info-value">
                            <a href="{{ route('dudi.show', $serapanLulusan->dudi) }}" style="color:#11998e;text-decoration:none;font-weight:600;">
                                {{ $serapanLulusan->dudi->nama ?? '-' }}
                            </a>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-label"><i class="fa fa-briefcase"></i>Posisi</div>
                        <div class="info-value">{{ $serapanLulusan->posisi ?? '-' }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label"><i class="fa fa-calendar-day"></i>Tanggal Masuk</div>
                        <div class="info-value">{{ $serapanLulusan->tanggal_masuk ? \Carbon\Carbon::parse($serapanLulusan->tanggal_masuk)->format('d F Y') : '-' }}</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="info-card">
                    <div class="card-title"><i class="fa fa-info-circle"></i>Detail Alumni</div>
                    <div class="info-row">
                        <div class="info-label"><i class="fa fa-book"></i>Jurusan</div>
                        <div class="info-value">{{ $serapanLulusan->jurusan ?? '-' }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label"><i class="fa fa-calendar-alt"></i>Tahun Lulus</div>
                        <div class="info-value">{{ $serapanLulusan->tahun_lulus ?? '-' }}</div>
                    </div>
                    @if($serapanLulusan->mou)
                    <div class="info-row">
                        <div class="info-label"><i class="fa fa-file-signature"></i>MoU Terkait</div>
                        <div class="info-value">{{ $serapanLulusan->mou->nomor_mou ?? '-' }}</div>
                    </div>
                    @endif
                    @if($serapanLulusan->keterangan)
                    <div class="info-row">
                        <div class="info-label"><i class="fa fa-align-left"></i>Keterangan</div>
                        <div class="info-value">{{ $serapanLulusan->keterangan }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="d-flex gap-3 mt-4">
            <a href="{{ route('serapan-lulusan.edit', $serapanLulusan) }}" class="btn btn-gradient">
                <i class="fa fa-edit"></i> Edit
            </a>
            <a href="{{ route('serapan-lulusan.index') }}" class="btn-back"><i class="fa fa-arrow-left"></i> Kembali</a>
        </div>
    </div>
</div>
@endsection
