@extends('layouts.perusahaan')
@section('title', 'Kerja Sama (MoU)')

@push('styles')
<style>
    .mou-page { max-width: 1100px; margin: 0 auto; }

    .status-card {
        background: #fff;
        border-radius: 18px;
        border: 1px solid rgba(0,0,0,0.04);
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        padding: 22px 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
    }
    .status-card .icon-ring {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.3rem;
    }
    .status-card .label-status {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #94a3b8;
        font-weight: 600;
    }
    .status-card .value-status {
        font-size: 1.05rem;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.02em;
    }

    .mou-table-wrap {
        background: #fff;
        border-radius: 18px;
        border: 1px solid rgba(0,0,0,0.04);
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        padding: 24px 28px;
        overflow: hidden;
    }
    .mou-table-wrap .header-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }

    .btn-upload-mou {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 22px;
        border-radius: 12px;
        border: none;
        background: linear-gradient(135deg, #11998e, #38ef7d);
        color: #fff;
        font-weight: 700;
        font-size: 0.8rem;
        transition: all 0.3s;
        box-shadow: 0 4px 16px rgba(17,153,142,0.2);
    }
    .btn-upload-mou:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(17,153,142,0.3);
        color: #fff;
    }

    .table-mou thead th {
        background: #11998e !important;
        color: #fff !important;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 13px 14px;
        font-weight: 700 !important;
        border: none;
        white-space: nowrap;
    }
    .table-mou tbody td {
        padding: 14px;
        vertical-align: middle;
        font-size: 0.85rem;
        border-bottom: 1px solid rgba(17,153,142,0.06);
    }
    .table-mou tbody tr:hover {
        background: rgba(17,153,142,0.04);
    }
    .table-mou tbody tr:last-child td {
        border-bottom: none;
    }

    .badge-status-mou {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 14px;
        border-radius: 30px;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.2px;
    }
    .badge-status-mou.aktif {
        background: rgba(17,153,142,0.1);
        color: #11998e;
    }
    .badge-status-mou.kedaluwarsa {
        background: rgba(239,68,68,0.08);
        color: #dc2626;
    }

    .btn-download-mou {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 14px;
        border-radius: 30px;
        font-size: 0.7rem;
        font-weight: 700;
        color: #11998e;
        background: rgba(17,153,142,0.06);
        border: 1.5px solid rgba(17,153,142,0.12);
        text-decoration: none;
        transition: all 0.25s;
    }
    .btn-download-mou:hover {
        background: #11998e;
        color: #fff;
        border-color: #11998e;
        transform: translateY(-1px);
    }

    /* Modal Upload */
    .modal-upload .modal-content {
        border-radius: 20px;
        border: none;
        box-shadow: 0 20px 60px rgba(0,0,0,0.1);
    }
    .modal-upload .modal-header {
        padding: 24px 28px 0;
        border: none;
    }
    .modal-upload .modal-body {
        padding: 20px 28px;
    }
    .modal-upload .modal-footer {
        padding: 0 28px 24px;
        border: none;
    }
    .modal-upload .form-label {
        font-size: 0.78rem;
        font-weight: 700;
        color: #334155;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .modal-upload .form-label i { color: #11998e; }
    .modal-upload .form-control {
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        padding: 10px 14px;
        font-size: 0.88rem;
        background: #f8fafc;
    }
    .modal-upload .form-control:focus {
        border-color: #11998e;
        box-shadow: 0 0 0 4px rgba(17,153,142,0.08);
        background: #fff;
    }

    .empty-mou-state {
        text-align: center;
        padding: 50px 20px;
    }
    .empty-mou-state svg {
        opacity: 0.25;
        margin-bottom: 12px;
    }

    @media (max-width: 768px) {
        .mou-table-wrap { padding: 16px; }
        .table-mou thead th, .table-mou tbody td { padding: 10px 8px; font-size: 0.72rem; }
    }
</style>
@endpush

@section('content')
<div class="mou-page">
    <div class="d-flex align-items-center gap-3 mb-4">
        <div style="width: 40px; height: 40px; border-radius: 12px; background: rgba(17,153,142,0.1); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i class="fa-solid fa-file-signature text-success" style="font-size: 1rem;"></i>
        </div>
        <div>
            <h5 class="fw-bold m-0 text-dark" style="letter-spacing: -0.02em;">Kerja Sama (MoU)</h5>
            <small class="text-muted" style="font-weight: 500;">Kelola dokumen perjanjian kerja sama mitra</small>
        </div>
    </div>

    @php
        $activeMou = $mouList->filter(function($m) {
            return $m->tanggal_berakhir >= now();
        })->first();
        $mouAktifCount = $mouList->filter(function($m) {
            return $m->tanggal_berakhir >= now();
        })->count();
        $latestEnd = $activeMou ? \Carbon\Carbon::parse($activeMou->tanggal_berakhir)->format('d F Y') : '-';
    @endphp

    <div class="status-card mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="icon-ring" style="background: rgba(17,153,142,0.1); color: #11998e;">
                <i class="fa-solid fa-file-shield"></i>
            </div>
            <div>
                <div class="label-status">Status MoU Saat Ini</div>
                <div class="value-status">
                    @if($mouAktifCount > 0)
                        <span style="color: #11998e;">AKTIF</span>
                        <span style="font-weight: 600; font-size: 0.8rem; color: #64748b;">
                            — Berlaku s/d {{ $latestEnd }}
                        </span>
                    @else
                        <span style="color: #dc2626;">TIDAK AKTIF</span>
                        <span style="font-weight: 600; font-size: 0.8rem; color: #64748b;">
                            — Belum ada MoU berlaku
                        </span>
                    @endif
                </div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span style="font-size: 0.78rem; font-weight: 600; color: #64748b;">
                <i class="fa-regular fa-clock me-1"></i>
                {{ $mouAktifCount }} MoU aktif
            </span>
        </div>
    </div>

    <div class="mou-table-wrap">
        <div class="header-actions">
            <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-list" style="color: #11998e; font-size: 0.9rem;"></i>
                <h6 class="fw-bold m-0 text-dark" style="font-size: 0.95rem;">Riwayat Dokumen MoU</h6>
                <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-1" style="font-size: 0.65rem; border-radius: 30px; font-weight: 700;">{{ $mouList->count() }} dokumen</span>
            </div>
            <button type="button" class="btn-upload-mou" data-bs-toggle="modal" data-bs-target="#uploadMouModal">
                <i class="fa-solid fa-upload"></i>
                Unggah Draf MoU Baru
            </button>
        </div>

        @if($mouList->count() > 0)
        <div class="table-responsive">
            <table class="table table-mou align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px; text-align: center;">No</th>
                        <th>Nomor Dokumen</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Berakhir</th>
                        <th style="text-align: center;">Berkas</th>
                        <th style="text-align: center;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mouList as $index => $mou)
                    @php
                        $isActive = $mou->tanggal_berakhir >= now();
                    @endphp
                    <tr>
                        <td style="text-align: center; font-weight: 700; color: #94a3b8;">{{ $loop->iteration }}</td>
                        <td>
                            <span class="fw-bold text-dark">{{ $mou->nomor_mou }}</span>
                        </td>
                        <td>
                            <small class="text-muted fw-semibold">{{ \Carbon\Carbon::parse($mou->tanggal_mulai)->format('d/m/Y') }}</small>
                        </td>
                        <td>
                            <small class="text-muted fw-semibold">{{ \Carbon\Carbon::parse($mou->tanggal_berakhir)->format('d/m/Y') }}</small>
                        </td>
                        <td style="text-align: center;">
                            @if($mou->file_mou || $mou->file_pdf)
                                @php $file = $mou->file_mou ?? $mou->file_pdf; @endphp
                                @if(file_exists(public_path('storage/' . $file)))
                                <a href="{{ asset('storage/' . $file) }}" target="_blank" class="btn-download-mou">
                                    <i class="fa-solid fa-file-pdf"></i>
                                    Unduh PDF
                                </a>
                                @else
                                <span class="text-muted" style="font-size: 0.7rem;">Tidak tersedia</span>
                                @endif
                            @else
                                <span class="text-muted" style="font-size: 0.7rem;">—</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            <span class="badge-status-mou {{ $isActive ? 'aktif' : 'kedaluwarsa' }}">
                                <i class="fa-solid fa-circle" style="font-size: 0.4rem;"></i>
                                {{ $isActive ? 'Aktif' : 'Kedaluwarsa' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-mou-state">
            <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
                <line x1="12" y1="18" x2="12" y2="12"/>
                <line x1="9" y1="15" x2="15" y2="15"/>
            </svg>
            <div class="text-muted" style="font-weight: 500; font-size: 0.9rem;">Belum ada dokumen MoU</div>
            <small class="text-muted" style="font-size: 0.75rem;">Klik "Unggah Draf MoU Baru" untuk menambahkan perjanjian kerja sama.</small>
        </div>
        @endif
    </div>
</div>

{{-- Modal Upload MoU --}}
<div class="modal fade modal-upload" id="uploadMouModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('perusahaan.mou.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h6 class="fw-bold m-0 text-dark" style="font-size: 1rem;">
                        <i class="fa-solid fa-file-upload text-success me-2"></i>Unggah Draf MoU Baru
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label"><i class="fa-solid fa-file-signature"></i> Nomor Dokumen</label>
                        <input type="text" name="nomor_mou" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" placeholder="Contoh: 001/MoU/SMK/2026" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label"><i class="fa-solid fa-calendar-plus"></i> Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label"><i class="fa-solid fa-calendar-xmark"></i> Tanggal Berakhir</label>
                            <input type="date" name="tanggal_berakhir" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label"><i class="fa-solid fa-file-pdf"></i> Berkas MoU (PDF)</label>
                        <input type="file" name="file_mou" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" accept=".pdf,.doc,.docx">
                        <small class="text-muted" style="font-size: 0.65rem;">Format: PDF, DOC, DOCX. Maks 5MB.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light fw-semibold px-4" data-bs-dismiss="modal" style="border-radius: 12px; font-size: 0.85rem;">Batal</button>
                    <button type="submit" class="btn btn-gradient text-white fw-semibold px-4" style="border-radius: 12px; font-size: 0.85rem;">
                        <i class="fa-solid fa-cloud-upload-alt me-1"></i> Unggah Dokumen
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
