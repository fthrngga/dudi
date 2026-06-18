@extends('layouts.perusahaan')
@section('title', 'Peserta PKL')

@push('styles')
<style>
    .pkl-page { max-width: 1100px; margin: 0 auto; }

    .filter-bar {
        background: #fff;
        border-radius: 18px;
        border: 1px solid rgba(0,0,0,0.04);
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        padding: 18px 24px;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    .filter-bar .filter-group {
        display: flex;
        align-items: center;
        gap: 8px;
        position: relative;
    }
    .filter-bar .filter-group i {
        position: absolute;
        left: 12px;
        color: #94a3b8;
        font-size: 0.8rem;
        pointer-events: none;
    }
    .filter-bar .form-select, .filter-bar .form-control {
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        padding: 8px 14px 8px 34px;
        font-size: 0.82rem;
        background: #f8fafc;
        min-width: 160px;
        transition: border-color 0.25s;
    }
    .filter-bar .form-select:focus, .filter-bar .form-control:focus {
        border-color: #11998e;
        box-shadow: 0 0 0 4px rgba(17,153,142,0.08);
    }
    .filter-bar .btn-reset {
        padding: 8px 18px;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        background: transparent;
        font-weight: 600;
        font-size: 0.78rem;
        color: #64748b;
        transition: all 0.25s;
    }
    .filter-bar .btn-reset:hover {
        border-color: #11998e;
        color: #11998e;
        background: rgba(17,153,142,0.04);
    }

    .student-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 18px;
    }

    .student-card {
        background: #fff;
        border-radius: 18px;
        border: 1px solid rgba(0,0,0,0.04);
        box-shadow: 0 4px 16px rgba(0,0,0,0.03);
        overflow: hidden;
        transition: all 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        position: relative;
    }
    .student-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 40px rgba(17,153,142,0.1);
        border-color: rgba(17,153,142,0.12);
    }

    .student-card .card-top {
        padding: 24px 22px 16px;
        text-align: center;
        position: relative;
    }
    .student-card .card-top::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 80px;
        background: linear-gradient(135deg, #11998e, #38ef7d);
        border-radius: 0 0 40px 40px;
        opacity: 0.08;
    }

    .student-card .avatar-circle {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        margin: 0 auto 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        font-weight: 700;
        color: #fff;
        background: linear-gradient(135deg, #11998e, #38ef7d);
        box-shadow: 0 4px 16px rgba(17,153,142,0.2);
        position: relative;
        z-index: 1;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .student-card .student-name {
        font-size: 0.95rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 2px;
        letter-spacing: -0.02em;
        position: relative;
        z-index: 1;
    }
    .student-card .student-nis {
        font-size: 0.72rem;
        color: #94a3b8;
        font-weight: 600;
        position: relative;
        z-index: 1;
    }

    .student-card .card-body {
        padding: 0 22px 16px;
    }
    .student-card .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 0;
        border-bottom: 1px solid rgba(17,153,142,0.04);
    }
    .student-card .info-row:last-child {
        border-bottom: none;
    }
    .student-card .info-row .lbl {
        font-size: 0.7rem;
        font-weight: 600;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .student-card .info-row .val {
        font-size: 0.82rem;
        font-weight: 700;
        color: #0f172a;
    }

    .student-card .status-badge-pkl {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 12px;
        border-radius: 30px;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.2px;
    }
    .status-badge-pkl.aktif, .status-badge-pkl.sedang {
        background: rgba(17,153,142,0.1);
        color: #11998e;
    }
    .status-badge-pkl.selesai {
        background: rgba(59,130,246,0.1);
        color: #3b82f6;
    }
    .status-badge-pkl.dibatalkan {
        background: rgba(239,68,68,0.08);
        color: #dc2626;
    }

    .student-card .card-actions {
        display: flex;
        gap: 8px;
        padding: 12px 22px 18px;
    }
    .student-card .card-actions .btn-action-card {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 8px 10px;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.25s;
        border: none;
        cursor: pointer;
    }
    .btn-action-card.btn-kehadiran {
        background: rgba(17,153,142,0.08);
        color: #11998e;
        border: 1.5px solid rgba(17,153,142,0.12);
    }
    .btn-action-card.btn-kehadiran:hover {
        background: #11998e;
        color: #fff;
        border-color: #11998e;
    }
    .btn-action-card.btn-nilai {
        background: rgba(59,130,246,0.08);
        color: #3b82f6;
        border: 1.5px solid rgba(59,130,246,0.12);
    }
    .btn-action-card.btn-nilai:hover {
        background: #3b82f6;
        color: #fff;
        border-color: #3b82f6;
    }

    .student-card .card-badge-top {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 2;
    }

    .empty-pkl-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 20px;
        background: #fff;
        border-radius: 18px;
        border: 1px solid rgba(0,0,0,0.04);
    }
    .empty-pkl-state svg {
        opacity: 0.2;
        margin-bottom: 12px;
    }

    .result-count {
        font-size: 0.78rem;
        color: #64748b;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* Modal custom styles */
    .modal-custom .modal-content {
        border: none;
        border-radius: 20px;
        box-shadow: 0 24px 80px rgba(0,0,0,0.12);
        overflow: hidden;
    }
    .modal-custom .modal-header {
        border-bottom: 1px solid rgba(0,0,0,0.04);
        padding: 20px 24px;
    }
    .modal-custom .modal-body {
        padding: 24px;
    }
    .modal-custom .modal-footer {
        border-top: 1px solid rgba(0,0,0,0.04);
        padding: 16px 24px;
    }
    .modal-custom .btn-close-modal {
        width: 32px; height: 32px;
        border-radius: 10px;
        border: none;
        background: rgba(0,0,0,0.04);
        display: flex; align-items: center; justify-content: center;
        transition: all 0.2s;
    }
    .modal-custom .btn-close-modal:hover {
        background: rgba(0,0,0,0.08);
    }

    .modal-custom .stat-mini-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin-bottom: 20px;
    }
    .modal-custom .stat-mini-item {
        background: #f8fafc;
        border-radius: 12px;
        padding: 14px 10px;
        text-align: center;
    }
    .modal-custom .stat-mini-item .stat-num {
        font-size: 1.3rem;
        font-weight: 800;
        font-family: 'Plus Jakarta Sans', sans-serif;
        line-height: 1.1;
    }
    .modal-custom .stat-mini-item .stat-lbl {
        font-size: 0.6rem;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        font-weight: 700;
        display: block;
        margin-top: 2px;
    }

    .modal-custom .table-kehadiran thead th {
        background: #11998e;
        color: #fff;
        font-size: 0.68rem;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        padding: 10px 12px;
        font-weight: 700;
        border: none;
    }
    .modal-custom .table-kehadiran tbody td {
        padding: 10px 12px;
        font-size: 0.82rem;
        border-bottom: 1px solid rgba(17,153,142,0.06);
        vertical-align: middle;
    }
    .modal-custom .table-kehadiran tbody tr:hover {
        background: rgba(17,153,142,0.03);
    }
    .badge-status-modal {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 2px 10px; border-radius: 30px;
        font-size: 0.68rem; font-weight: 700;
    }
    .badge-status-modal.Hadir { background: rgba(17,153,142,0.1); color: #11998e; }
    .badge-status-modal.Sakit { background: rgba(59,130,246,0.1); color: #3b82f6; }
    .badge-status-modal.Izin { background: rgba(245,158,11,0.1); color: #d97706; }
    .badge-status-modal.Alpa { background: rgba(239,68,68,0.08); color: #dc2626; }

    .nilai-input-group { margin-bottom: 14px; }
    .nilai-input-group label {
        font-size: 0.72rem;
        font-weight: 700;
        color: #334155;
        display: block;
        margin-bottom: 3px;
    }
    .nilai-input-group .nilai-input {
        width: 100%;
        padding: 8px 12px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        outline: none;
        transition: all 0.2s;
    }
    .nilai-input-group .nilai-input:focus {
        border-color: #11998e;
        box-shadow: 0 0 0 3px rgba(17,153,142,0.08);
    }

    .hasil-pra-card {
        background: linear-gradient(135deg, #0f2e24, #1a4a3a);
        border-radius: 14px;
        padding: 18px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }
    .hasil-pra-card .hp-label {
        font-size: 0.6rem;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: rgba(255,255,255,0.5);
        font-weight: 700;
    }
    .hasil-pra-card .hp-nilai {
        font-size: 2rem;
        font-weight: 800;
        color: #fff;
        letter-spacing: -0.03em;
        font-family: 'Plus Jakarta Sans', sans-serif;
        line-height: 1;
    }
    .hasil-pra-card .hp-predikat {
        font-size: 0.85rem;
        font-weight: 700;
        color: #38ef7d;
    }
    .btn-simpan-nilai-modal {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 9px 24px;
        border-radius: 12px;
        border: none;
        background: #11998e;
        color: #fff;
        font-weight: 700;
        font-size: 0.82rem;
        transition: all 0.3s;
    }
    .btn-simpan-nilai-modal:hover {
        background: #0d7f75;
        transform: translateY(-1px);
    }
    .btn-simpan-nilai-modal:disabled {
        opacity: 0.5; cursor: not-allowed;
    }
    .toast-notif {
        position: fixed;
        top: 20px; right: 20px;
        z-index: 9999;
        padding: 14px 20px;
        border-radius: 12px;
        color: #fff;
        font-weight: 600;
        font-size: 0.85rem;
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        transform: translateX(120%);
        transition: transform 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        max-width: 360px;
    }
    .toast-notif.show { transform: translateX(0); }
    .toast-notif.success { background: #11998e; }
    .toast-notif.error { background: #dc2626; }

    @media (max-width: 768px) {
        .student-grid { grid-template-columns: 1fr; }
        .filter-bar { padding: 14px 16px; }
        .filter-bar .form-select, .filter-bar .form-control { min-width: 130px; font-size: 0.75rem; }
        .modal-custom .stat-mini-grid { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endpush

@section('content')
<div class="pkl-page">
    <div class="d-flex align-items-center gap-3 mb-4">
        <div style="width: 40px; height: 40px; border-radius: 12px; background: rgba(17,153,142,0.1); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i class="fa-solid fa-user-graduate text-success" style="font-size: 1rem;"></i>
        </div>
        <div>
            <h5 class="fw-bold m-0 text-dark" style="letter-spacing: -0.02em;">Peserta PKL</h5>
            <small class="text-muted" style="font-weight: 500;">Pantau siswa magang di perusahaan Anda</small>
        </div>
    </div>

    <div class="filter-bar mb-4">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <div class="filter-group">
                <i class="fa-solid fa-graduation-cap"></i>
                <select class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" id="filterJurusan" onchange="filterCards()">
                    <option value="">Semua Jurusan</option>
                    @foreach($jurusanList as $j)
                    <option value="{{ $j }}">{{ $j }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <i class="fa-solid fa-calendar"></i>
                <select class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" id="filterTahun" onchange="filterCards()">
                    <option value="">Semua Tahun Ajaran</option>
                    @foreach($tahunAjaranList as $t)
                    <option value="{{ $t }}">{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <i class="fa-solid fa-filter"></i>
                <select class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-gray-700 transition duration-200 focus:bg-white focus:ring-2 focus:ring-[#148A74] focus:border-[#148A74] focus:outline-none placeholder-gray-400 text-sm" id="filterStatus" onchange="filterCards()">
                    <option value="">Semua Status</option>
                    <option value="aktif">Sedang PKL</option>
                    <option value="selesai">Selesai</option>
                    <option value="dibatalkan">Dibatalkan</option>
                </select>
            </div>
        </div>
        <button class="btn-reset" onclick="resetFilters()">
            <i class="fa-solid fa-rotate-left me-1"></i> Reset
        </button>
        <span class="result-count ms-auto">
            <i class="fa-solid fa-users" style="color: #11998e;"></i>
            <span id="resultCount">{{ $pklList->count() }}</span> siswa
        </span>
    </div>

    <div class="student-grid" id="studentGrid">
        @forelse($pklList as $pkl)
        <div class="student-card" data-jurusan="{{ $pkl->jurusan ?? '' }}" data-tahun="{{ $pkl->tahun_ajaran ?? '' }}" data-status="{{ $pkl->status ?? '' }}">
            <div class="card-top">
                <div class="card-badge-top">
                    @php
                        $statusLabel = match($pkl->status) {
                            'aktif' => 'Sedang PKL',
                            'selesai' => 'Selesai',
                            'dibatalkan' => 'Dibatalkan',
                            default => ucfirst($pkl->status)
                        };
                        $statusClass = match($pkl->status) {
                            'aktif' => 'sedang',
                            default => $pkl->status
                        };
                    @endphp
                    <span class="status-badge-pkl {{ $statusClass }}">
                        <i class="fa-solid fa-circle" style="font-size: 0.4rem;"></i>
                        {{ $statusLabel }}
                    </span>
                </div>
                <div class="avatar-circle">{{ substr($pkl->nama_siswa, 0, 1) }}</div>
                <h6 class="student-name">{{ $pkl->nama_siswa }}</h6>
                <span class="student-nis">NIS: {{ $pkl->nis ?? '-' }}</span>
            </div>
            <div class="card-body">
                <div class="info-row">
                    <span class="lbl"><i class="fa-regular fa-layer-group me-1"></i> Kelas</span>
                    <span class="val">{{ $pkl->kelas ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="lbl"><i class="fa-regular fa-code me-1"></i> Jurusan</span>
                    <span class="val">{{ $pkl->jurusan ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="lbl"><i class="fa-regular fa-calendar me-1"></i> Tahun Ajaran</span>
                    <span class="val">{{ $pkl->tahun_ajaran ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="lbl"><i class="fa-regular fa-clock me-1"></i> Mulai</span>
                    <span class="val">{{ $pkl->tanggal_mulai ? \Carbon\Carbon::parse($pkl->tanggal_mulai)->format('d/m/Y') : '-' }}</span>
                </div>
            </div>
            <div class="card-actions">
                <button type="button" class="btn-action-card btn-kehadiran" onclick="bukaModalKehadiran({{ $pkl->user_id ?? 'null' }}, '{{ addslashes($pkl->nama_siswa) }}')" {{ $pkl->user_id ? '' : 'disabled title="Siswa belum memiliki akun"' }}>
                    <i class="fa-solid fa-calendar-check"></i> Lihat Kehadiran
                </button>
                <button type="button" class="btn-action-card btn-nilai" onclick="bukaModalNilai({{ $pkl->user_id ?? 'null' }}, '{{ addslashes($pkl->nama_siswa) }}')" {{ $pkl->user_id ? '' : 'disabled title="Siswa belum memiliki akun"' }}>
                    <i class="fa-solid fa-star"></i> Input Nilai
                </button>
            </div>
        </div>
        @empty
        <div class="empty-pkl-state">
            <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
            <div class="text-muted" style="font-weight: 500; font-size: 0.9rem;">Belum ada peserta PKL</div>
            <small class="text-muted" style="font-size: 0.75rem;">Siswa yang ditempatkan di perusahaan Anda akan muncul di sini.</small>
        </div>
        @endforelse
    </div>
</div>

{{-- Toast Notification --}}
<div class="toast-notif" id="toastNotif"></div>

{{-- Modal Kehadiran --}}
<div class="modal fade modal-custom" id="modalKehadiran" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-3">
                    <div style="width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, #11998e, #38ef7d); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 0.85rem;" id="modalKehadiranAvatar">?</div>
                    <div>
                        <h6 class="fw-bold m-0 text-dark" style="letter-spacing: -0.02em;" id="modalKehadiranNama">Siswa</h6>
                        <small class="text-muted" style="font-weight: 500; font-size: 0.72rem;">Riwayat kehadiran selama PKL</small>
                    </div>
                </div>
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark" style="font-size: 0.85rem;"></i>
                </button>
            </div>
            <div class="modal-body">
                <div id="kehadiranLoading" class="text-center py-5">
                    <div class="spinner-border text-success" role="status" style="width: 2rem; height: 2rem;">
                        <span class="visually-hidden">Memuat...</span>
                    </div>
                    <div class="text-muted mt-2" style="font-weight: 500; font-size: 0.82rem;">Memuat data kehadiran...</div>
                </div>
                <div id="kehadiranContent" style="display:none;">
                    <div class="stat-mini-grid" id="kehadiranStats"></div>
                    <div class="table-responsive" style="max-height: 340px; overflow-y: auto;">
                        <table class="table table-kehadiran align-middle mb-0">
                            <thead>
                                <tr>
                                    <th style="width:40px;">No</th>
                                    <th>Tanggal</th>
                                    <th>Jam Masuk</th>
                                    <th>Jam Pulang</th>
                                    <th>Status</th>
                                    <th>Catatan Kegiatan</th>
                                </tr>
                            </thead>
                            <tbody id="kehadiranTableBody"></tbody>
                        </table>
                    </div>
                    <div id="kehadiranEmpty" class="text-center py-4" style="display:none;">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                        <div class="text-muted mt-2" style="font-weight: 500; font-size: 0.85rem;">Belum ada data kehadiran</div>
                    </div>
                </div>
                <div id="kehadiranError" class="text-center py-4" style="display:none; color: #dc2626;">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 2rem;"></i>
                    <div class="mt-2" style="font-weight: 600;" id="kehadiranErrorMsg">Terjadi kesalahan.</div>
                </div>
            </div>
            <div class="modal-footer">
                <small class="text-muted">Data kehadiran diperbarui secara real-time</small>
                <button type="button" class="btn btn-sm text-white px-3" style="background: #11998e; border-radius: 10px; font-weight: 600;" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Nilai --}}
<div class="modal fade modal-custom" id="modalNilai" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-3">
                    <div style="width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, #3b82f6, #60a5fa); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 0.85rem;" id="modalNilaiAvatar">?</div>
                    <div>
                        <h6 class="fw-bold m-0 text-dark" style="letter-spacing: -0.02em;" id="modalNilaiNama">Siswa</h6>
                        <small class="text-muted" style="font-weight: 500; font-size: 0.72rem;">Input nilai komponen PKL</small>
                    </div>
                </div>
                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark" style="font-size: 0.85rem;"></i>
                </button>
            </div>
            <form id="formNilai" onsubmit="return false;">
                <div class="modal-body">
                    <input type="hidden" id="nilaiSiswaId">

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="nilai-input-group">
                                <label for="nilai_kedisiplinan"><i class="fa-solid fa-clock me-1 text-success" style="font-size: 0.6rem;"></i> Kedisiplinan</label>
                                <input type="number" class="nilai-input" id="nilai_kedisiplinan" name="nilai_kedisiplinan" min="0" max="100" placeholder="0-100" oninput="hitungRataRataOtomatis()">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="nilai-input-group">
                                <label for="nilai_kerjasama"><i class="fa-solid fa-handshake me-1 text-success" style="font-size: 0.6rem;"></i> Kerjasama</label>
                                <input type="number" class="nilai-input" id="nilai_kerjasama" name="nilai_kerjasama" min="0" max="100" placeholder="0-100" oninput="hitungRataRataOtomatis()">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="nilai-input-group">
                                <label for="nilai_sikap_kerja"><i class="fa-solid fa-user-check me-1 text-success" style="font-size: 0.6rem;"></i> Sikap Kerja</label>
                                <input type="number" class="nilai-input" id="nilai_sikap_kerja" name="nilai_sikap_kerja" min="0" max="100" placeholder="0-100" oninput="hitungRataRataOtomatis()">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="nilai-input-group">
                                <label for="nilai_kompetensi_keahlian"><i class="fa-solid fa-brain me-1 text-success" style="font-size: 0.6rem;"></i> Kompetensi Keahlian</label>
                                <input type="number" class="nilai-input" id="nilai_kompetensi_keahlian" name="nilai_kompetensi_keahlian" min="0" max="100" placeholder="0-100" oninput="hitungRataRataOtomatis()">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="nilai-input-group">
                                <label for="nilai_hasil_kerja"><i class="fa-solid fa-briefcase me-1 text-success" style="font-size: 0.6rem;"></i> Hasil Kerja</label>
                                <input type="number" class="nilai-input" id="nilai_hasil_kerja" name="nilai_hasil_kerja" min="0" max="100" placeholder="0-100" oninput="hitungRataRataOtomatis()">
                            </div>
                        </div>
                    </div>

                    <div class="nilai-input-group">
                        <label for="catatan_pembimbing"><i class="fa-solid fa-note-sticky me-1 text-success" style="font-size: 0.6rem;"></i> Catatan Pembimbing</label>
                        <textarea class="nilai-input" id="catatan_pembimbing" name="catatan_pembimbing" rows="2" style="resize: vertical; min-height: 60px;" placeholder="Catatan atau umpan balik untuk siswa (opsional)"></textarea>
                    </div>

                    <div class="hasil-pra-card" id="hasilPraCard" style="display:none;">
                        <div>
                            <div class="hp-label">Nilai Rata-Rata</div>
                            <div class="hp-nilai" id="hpNilai">—</div>
                        </div>
                        <div style="text-align:right;">
                            <div class="hp-label">Predikat</div>
                            <div class="hp-predikat" id="hpPredikat">—</div>
                        </div>
                    </div>
                    <div id="hasilPraEmpty" class="text-center py-3 text-muted" style="font-size: 0.82rem;">
                        <i class="fa-regular fa-pen-to-square me-1"></i> Masukkan nilai untuk melihat estimasi
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn text-muted px-3" style="font-weight: 600; font-size: 0.82rem;" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-simpan-nilai-modal" id="btnSimpanNilai" disabled>
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Nilai
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function showToast(message, type) {
        const t = document.getElementById('toastNotif');
        t.textContent = message;
        t.className = 'toast-notif ' + type;
        setTimeout(() => t.classList.add('show'), 50);
        setTimeout(() => {
            t.classList.remove('show');
            setTimeout(() => t.className = 'toast-notif', 400);
        }, 3500);
    }

    var modalKehadiran = null;
    document.addEventListener('DOMContentLoaded', function() {
        modalKehadiran = new bootstrap.Modal(document.getElementById('modalKehadiran'));
        var mn = document.getElementById('modalNilai');
        mn.addEventListener('hidden.bs.modal', function() {
            document.getElementById('formNilai').reset();
            document.getElementById('hasilPraCard').style.display = 'none';
            document.getElementById('hasilPraEmpty').style.display = 'block';
            document.getElementById('btnSimpanNilai').disabled = true;
        });
    });

    function bukaModalKehadiran(siswaId, namaSiswa) {
        if (!siswaId) { showToast('Siswa belum memiliki akun pengguna.', 'error'); return; }

        document.getElementById('modalKehadiranNama').textContent = namaSiswa || 'Siswa';
        document.getElementById('modalKehadiranAvatar').textContent = (namaSiswa || '?').charAt(0);

        document.getElementById('kehadiranLoading').style.display = 'block';
        document.getElementById('kehadiranContent').style.display = 'none';
        document.getElementById('kehadiranError').style.display = 'none';

        modalKehadiran.show();

        fetch('{{ url("perusahaan/pkl") }}/' + siswaId + '/kehadiran', {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function(res) { return res.json(); })
        .then(function(json) {
            document.getElementById('kehadiranLoading').style.display = 'none';

            if (!json.success) {
                document.getElementById('kehadiranError').style.display = 'block';
                document.getElementById('kehadiranErrorMsg').textContent = json.message || 'Gagal memuat data.';
                return;
            }

            document.getElementById('kehadiranContent').style.display = 'block';

            var data = json.data;
            var statsHtml = '';
            var stats = [
                { label: 'Hadir', count: data.statistik.hadir, color: '#11998e' },
                { label: 'Sakit', count: data.statistik.sakit, color: '#3b82f6' },
                { label: 'Izin', count: data.statistik.izin, color: '#d97706' },
                { label: 'Alpa', count: data.statistik.alpa, color: '#dc2626' },
            ];
            stats.forEach(function(s) {
                statsHtml += '<div class="stat-mini-item"><div class="stat-num" style="color:' + s.color + ';">' + s.count + '</div><span class="stat-lbl" style="color:' + s.color + ';">' + s.label + '</span></div>';
            });
            document.getElementById('kehadiranStats').innerHTML = statsHtml;

            var tbody = document.getElementById('kehadiranTableBody');
            tbody.innerHTML = '';

            if (data.absensi.length === 0) {
                document.getElementById('kehadiranEmpty').style.display = 'block';
            } else {
                document.getElementById('kehadiranEmpty').style.display = 'none';
                data.absensi.forEach(function(a, i) {
                    var tr = document.createElement('tr');
                    tr.innerHTML = '<td style="text-align:center;font-weight:700;color:#94a3b8;">' + (i + 1) + '</td>'
                        + '<td><span class="fw-semibold text-dark">' + a.tanggal + '</span></td>'
                        + '<td><small class="text-muted fw-semibold">' + a.jam_masuk + '</small></td>'
                        + '<td><small class="text-muted fw-semibold">' + a.jam_pulang + '</small></td>'
                        + '<td><span class="badge-status-modal ' + a.status + '"><i class="fa-solid fa-circle" style="font-size:0.35rem;"></i> ' + a.status + '</span></td>'
                        + '<td><small class="text-muted">' + a.catatan_kegiatan + '</small></td>';
                    tbody.appendChild(tr);
                });
            }
        })
        .catch(function(err) {
            document.getElementById('kehadiranLoading').style.display = 'none';
            document.getElementById('kehadiranError').style.display = 'block';
            document.getElementById('kehadiranErrorMsg').textContent = 'Koneksi terputus. Silakan coba lagi.';
        });
    }

    var _nilaiSiswaId = null;
    function bukaModalNilai(siswaId, namaSiswa) {
        if (!siswaId) { showToast('Siswa belum memiliki akun pengguna.', 'error'); return; }

        _nilaiSiswaId = siswaId;
        document.getElementById('nilaiSiswaId').value = siswaId;
        document.getElementById('modalNilaiNama').textContent = namaSiswa || 'Siswa';
        document.getElementById('modalNilaiAvatar').textContent = (namaSiswa || '?').charAt(0);

        document.getElementById('hasilPraCard').style.display = 'none';
        document.getElementById('hasilPraEmpty').style.display = 'block';
        document.getElementById('btnSimpanNilai').disabled = true;

        var mn = new bootstrap.Modal(document.getElementById('modalNilai'));
        mn.show();
    }

    function hitungRataRataOtomatis() {
        var fields = ['nilai_kedisiplinan', 'nilai_kerjasama', 'nilai_sikap_kerja', 'nilai_kompetensi_keahlian', 'nilai_hasil_kerja'];
        var vals = fields.map(function(id) {
            var v = parseFloat(document.getElementById(id).value);
            return isNaN(v) ? null : v;
        });

        var ada = vals.filter(function(v) { return v !== null; });

        if (ada.length === 0) {
            document.getElementById('hasilPraCard').style.display = 'none';
            document.getElementById('hasilPraEmpty').style.display = 'block';
            document.getElementById('btnSimpanNilai').disabled = true;
            return;
        }

        var sum = ada.reduce(function(a, b) { return a + b; }, 0);
        var avg = sum / ada.length;
        var rounded = Math.round(avg * 100) / 100;

        var predikat;
        if (rounded >= 85) predikat = 'A';
        else if (rounded >= 75) predikat = 'B';
        else if (rounded >= 65) predikat = 'C';
        else if (rounded >= 50) predikat = 'D';
        else predikat = 'E';

        document.getElementById('hpNilai').textContent = rounded.toFixed(2);
        document.getElementById('hpPredikat').textContent = predikat;

        document.getElementById('hasilPraEmpty').style.display = 'none';
        document.getElementById('hasilPraCard').style.display = 'flex';
        document.getElementById('btnSimpanNilai').disabled = false;
    }

    document.getElementById('formNilai').addEventListener('submit', function(e) {
        e.preventDefault();

        var siswaId = document.getElementById('nilaiSiswaId').value;
        if (!siswaId) { showToast('ID siswa tidak valid.', 'error'); return; }

        var btn = document.getElementById('btnSimpanNilai');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Menyimpan...';

        var payload = {
            nilai_kedisiplinan: document.getElementById('nilai_kedisiplinan').value || null,
            nilai_kerjasama: document.getElementById('nilai_kerjasama').value || null,
            nilai_sikap_kerja: document.getElementById('nilai_sikap_kerja').value || null,
            nilai_kompetensi_keahlian: document.getElementById('nilai_kompetensi_keahlian').value || null,
            nilai_hasil_kerja: document.getElementById('nilai_hasil_kerja').value || null,
            catatan_pembimbing: document.getElementById('catatan_pembimbing').value || null,
        };

        fetch('{{ url("perusahaan/pkl") }}/' + siswaId + '/nilai', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(payload)
        })
        .then(function(res) { return res.json(); })
        .then(function(json) {
            btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Simpan Nilai';
            btn.disabled = false;

            if (json.success) {
                showToast(json.message, 'success');
                var mn = bootstrap.Modal.getInstance(document.getElementById('modalNilai'));
                if (mn) mn.hide();
            } else {
                var errMsg = json.message || 'Gagal menyimpan nilai.';
                if (json.errors) {
                    var firstKey = Object.keys(json.errors)[0];
                    if (firstKey) errMsg = json.errors[firstKey][0];
                }
                showToast(errMsg, 'error');
            }
        })
        .catch(function(err) {
            btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Simpan Nilai';
            btn.disabled = false;
            showToast('Koneksi terputus. Silakan coba lagi.', 'error');
        });
    });

    function filterCards() {
        const jurusan = document.getElementById('filterJurusan').value.toLowerCase();
        const tahun = document.getElementById('filterTahun').value.toLowerCase();
        const status = document.getElementById('filterStatus').value.toLowerCase();
        const cards = document.querySelectorAll('.student-card');
        let visible = 0;

        cards.forEach(card => {
            const cJurusan = (card.dataset.jurusan || '').toLowerCase();
            const cTahun = (card.dataset.tahun || '').toLowerCase();
            const cStatus = (card.dataset.status || '').toLowerCase();

            const matchJurusan = !jurusan || cJurusan === jurusan;
            const matchTahun = !tahun || cTahun === tahun;
            const matchStatus = !status || cStatus === status;

            if (matchJurusan && matchTahun && matchStatus) {
                card.style.display = '';
                visible++;
            } else {
                card.style.display = 'none';
            }
        });

        document.getElementById('resultCount').textContent = visible;
    }

    function resetFilters() {
        document.getElementById('filterJurusan').value = '';
        document.getElementById('filterTahun').value = '';
        document.getElementById('filterStatus').value = '';
        filterCards();
    }
</script>
@endpush
