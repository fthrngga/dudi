@extends('layouts.app')
@section('title', 'Detail PKL — ' . $pkl->nama_siswa)

@push('styles')
<style>
    .badge-status-detail { padding: 8px 22px; border-radius: 50px; font-weight: 700; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 6px; }
    .badge-status-detail.aktif { background: rgba(56, 239, 125, 0.15); color: #0e8278; }
    .badge-status-detail.selesai { background: rgba(59, 130, 246, 0.12); color: #2563eb; }
    .badge-status-detail.proses { background: rgba(251, 191, 36, 0.12); color: #b8860b; }
    .badge-status-detail.dibatalkan { background: rgba(239, 68, 68, 0.1); color: #dc2626; }
</style>
@endpush

@section('content')
<div class="profile-card mb-4">
    <div class="profile-header">
        <div class="d-flex align-items-center gap-4 position-relative" style="z-index: 1;">
            <div class="profile-avatar-icon"><i class="fa-solid fa-user-graduate"></i></div>
            <div class="text-white">
                <h3 class="fw-bold mb-1">{{ $pkl->nama_siswa }}</h3>
                <div class="d-flex flex-wrap gap-3 align-items-center">
                    <span class="badge bg-white bg-opacity-25 text-white px-3 py-2 rounded-pill">
                        <i class="fa fa-building me-1"></i>{{ $pkl->dudi->nama ?? '-' }}
                    </span>
                    <span class="badge-status {{ $pkl->status }}">
                        <i class="fa fa-circle" style="font-size: 0.5rem;"></i> {{ ucfirst($pkl->status) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="p-4">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card-stat h-100">
                    <h6 class="fw-bold mb-3" style="color: #11998e;"><i class="fa-regular fa-id-card me-2"></i>Data Siswa</h6>
                    <div class="d-flex flex-column gap-3">
                        <div>
                            <div class="info-label">NIS</div>
                            <div class="info-value">{{ $pkl->nis ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="info-label">Kelas</div>
                            <div class="info-value">{{ $pkl->kelas ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="info-label">Jurusan</div>
                            <div class="info-value">{{ $pkl->jurusan ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="info-label">Tahun Ajaran</div>
                            <div class="info-value">{{ $pkl->tahun_ajaran ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="card-stat">
                            <div class="info-label mb-1">Tanggal Mulai</div>
                            <div class="fw-bold" style="font-size: 1.05rem; color: #11998e;">
                                <i class="fa-regular fa-calendar-check me-1"></i>
                                {{ $pkl->tanggal_mulai ? \Carbon\Carbon::parse($pkl->tanggal_mulai)->format('d F Y') : '-' }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card-stat">
                            <div class="info-label mb-1">Tanggal Selesai</div>
                            <div class="fw-bold" style="font-size: 1.05rem; color: #dc2626;">
                                <i class="fa-regular fa-calendar-xmark me-1"></i>
                                {{ $pkl->tanggal_selesai ? \Carbon\Carbon::parse($pkl->tanggal_selesai)->format('d F Y') : '-' }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-stat mb-4">
                    <h6 class="fw-bold mb-3" style="color: #11998e;"><i class="fa fa-building me-2"></i>Informasi Mitra DUDI</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-label">Nama Perusahaan</div>
                            <div class="info-value">{{ $pkl->dudi->nama ?? '-' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">Bidang Usaha</div>
                            <div class="info-value">{{ $pkl->dudi->bidang_usaha ?? '-' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">PIC</div>
                            <div class="info-value">{{ $pkl->dudi->nama_pic ?? '-' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">Kontak</div>
                            <div class="info-value">{{ $pkl->dudi->telepon ?? $pkl->dudi->email ?? '-' }}</div>
                        </div>
                    </div>
                    <a href="{{ route('dudi.show', $pkl->dudi_id) }}" class="btn btn-outline-success btn-sm mt-3 rounded-pill px-3">
                        <i class="fa fa-eye me-1"></i> Lihat Detail Mitra
                    </a>
                </div>

                <div class="d-flex gap-2 mt-3 flex-wrap">
                    <a href="{{ route('pkl.edit', $pkl) }}" class="btn btn-gradient">
                        <i class="fa fa-edit me-2"></i> Edit Data
                    </a>
                    <a href="{{ route('pkl.surat-pengantar', $pkl) }}" target="_blank" class="btn-pdf">
                        <i class="fa fa-file-pdf me-2"></i> Cetak Surat Pengantar
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4 p-4 mt-4">
    <a href="{{ route('pkl.index') }}" class="btn btn-outline-secondary">
        <i class="fa fa-arrow-left me-2"></i> Kembali ke Penempatan PKL
    </a>
</div>
@endsection


