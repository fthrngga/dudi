@extends('layouts.app')
@section('title', 'Cetak Laporan')

@push('styles')
<style>
    .report-card {
        background: var(--card-bg);
        border: none;
        border-radius: 18px;
        box-shadow: 0 6px 20px var(--card-shadow);
        border: 1px solid var(--card-border);
        transition: all 0.3s ease;
        overflow: hidden;
        height: 100%;
    }
    .report-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 25px var(--card-hover-shadow);
    }
    .report-card .card-header-gradient {
        background: linear-gradient(135deg, #11998e, #38ef7d);
        padding: 20px 24px;
        position: relative;
        overflow: hidden;
    }
    .report-card .card-header-gradient::after {
        content: '';
        position: absolute;
        top: -20px;
        right: -20px;
        width: 100px;
        height: 100px;
        background: rgba(255,255,255,0.08);
        border-radius: 50%;
    }
    .report-card .card-header-gradient h6 {
        color: #fff;
        font-weight: 700;
        font-size: 0.95rem;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .report-card .card-header-gradient h6 i {
        font-size: 1.2rem;
        opacity: 0.9;
    }
    .report-card .card-body {
        padding: 20px 24px;
    }
    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .filter-item label {
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--text-secondary);
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .filter-item label i {
        color: #11998e;
        font-size: 0.7rem;
        width: 14px;
    }
    .filter-item .form-select,
    .filter-item .form-control {
        font-size: 0.82rem;
        padding: 8px 12px;
        border-radius: 10px;
        border: 1.5px solid #e2e8f0;
        background: var(--light-bg);
        color: var(--text-primary);
        transition: all 0.3s ease;
    }
    .filter-item .form-select:focus,
    .filter-item .form-control:focus {
        border-color: #11998e;
        box-shadow: 0 0 0 3px rgba(17,153,142,0.1);
    }
    .btn-report {
        flex: 1;
        border: none;
        border-radius: 10px;
        padding: 9px 14px;
        font-size: 0.8rem;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .btn-report-cetak {
        background: linear-gradient(135deg, #11998e, #38ef7d);
        color: #fff;
        box-shadow: 0 3px 12px rgba(17,153,142,0.2);
    }
    .btn-report-cetak:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(17,153,142,0.3);
        color: #fff;
    }
    .btn-report-unduh {
        background: var(--light-bg);
        color: var(--text-primary);
        border: 1.5px solid #e2e8f0;
    }
    .btn-report-unduh:hover {
        border-color: #11998e;
        color: #11998e;
        background: rgba(17,153,142,0.04);
    }
    .action-row {
        display: flex;
        gap: 8px;
        margin-top: 16px;
        flex-wrap: wrap;
    }
    @media (max-width: 480px) {
        .action-row .btn-report { flex: 1 1 100%; }
    }
    .report-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .card-header-gradient .report-icon {
        background: rgba(255,255,255,0.15);
        color: #fff;
        backdrop-filter: blur(4px);
    }
</style>
@endpush

@section('content')

<h5 class="fw-bold mb-1 text-dark">Cetak Laporan</h5>
<p class="text-muted mb-4" style="font-size: 0.85rem;">Pilih jenis laporan, atur filter, lalu cetak atau unduh dalam format PDF.</p>

<div class="row g-4">

    {{-- KARTU 1: Laporan Daftar Mitra DUDI --}}
    <div class="col-lg-6">
        <div class="report-card">
            <div class="card-header-gradient d-flex align-items-center gap-3">
                <div class="report-icon">
                    <i class="fa-solid fa-building"></i>
                </div>
                <div>
                    <h6><i class="fa-solid fa-file-lines"></i> Laporan Daftar Mitra DUDI</h6>
                    <small style="color: rgba(255,255,255,0.75); font-size: 0.7rem;">Filter jenis & status perusahaan</small>
                </div>
            </div>
            <div class="card-body">
                <form id="formMitra" method="GET" target="_blank">
                    <div class="filter-group">
                        <div class="filter-item">
                            <label><i class="fa-solid fa-tag"></i> Filter Jenis Perusahaan</label>
                            <select name="jenis" class="form-select">
                                <option value="">-- Semua Jenis --</option>
                                @foreach($jenisPerusahaan as $jp)
                                    <option value="{{ $jp }}">{{ $jp }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="filter-item">
                            <label><i class="fa-solid fa-toggle-on"></i> Filter Status Kemitraan</label>
                            <select name="status" class="form-select">
                                <option value="">-- Semua Status --</option>
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="action-row">
                        <button type="button" class="btn-report btn-report-cetak" onclick="submitForm('formMitra', '{{ route('laporan.cetak', 'mitra') }}')">
                            <i class="fa-solid fa-print"></i> Cetak
                        </button>
                        <button type="button" class="btn-report btn-report-unduh" onclick="submitForm('formMitra', '{{ route('laporan.unduhPdf', 'mitra') }}')">
                            <i class="fa-solid fa-download"></i> Unduh PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- KARTU 2: Laporan Kerja Sama / MoU --}}
    <div class="col-lg-6">
        <div class="report-card">
            <div class="card-header-gradient d-flex align-items-center gap-3">
                <div class="report-icon">
                    <i class="fa-solid fa-file-signature"></i>
                </div>
                <div>
                    <h6><i class="fa-solid fa-file-lines"></i> Laporan Kerja Sama / MoU</h6>
                    <small style="color: rgba(255,255,255,0.75); font-size: 0.7rem;">Filter status MoU</small>
                </div>
            </div>
            <div class="card-body">
                <form id="formMou" method="GET" target="_blank">
                    <div class="filter-group">
                        <div class="filter-item">
                            <label><i class="fa-solid fa-clock"></i> Filter Status MoU</label>
                            <select name="status_mou" class="form-select">
                                <option value="">-- Semua Status --</option>
                                <option value="Aktif">Aktif</option>
                                <option value="Akan Berakhir">Akan Berakhir</option>
                                <option value="Berakhir">Berakhir</option>
                            </select>
                        </div>
                    </div>
                    <div class="action-row">
                        <button type="button" class="btn-report btn-report-cetak" onclick="submitForm('formMou', '{{ route('laporan.cetak', 'mou') }}')">
                            <i class="fa-solid fa-print"></i> Cetak
                        </button>
                        <button type="button" class="btn-report btn-report-unduh" onclick="submitForm('formMou', '{{ route('laporan.unduhPdf', 'mou') }}')">
                            <i class="fa-solid fa-download"></i> Unduh PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- KARTU 3: Laporan Kuota Tempat PKL --}}
    <div class="col-lg-6">
        <div class="report-card">
            <div class="card-header-gradient d-flex align-items-center gap-3">
                <div class="report-icon">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>
                <div>
                    <h6><i class="fa-solid fa-file-lines"></i> Laporan Kuota Tempat PKL</h6>
                    <small style="color: rgba(255,255,255,0.75); font-size: 0.7rem;">Filter tahun ajaran</small>
                </div>
            </div>
            <div class="card-body">
                <form id="formPkl" method="GET" target="_blank">
                    <div class="filter-group">
                        <div class="filter-item">
                            <label><i class="fa-solid fa-calendar"></i> Filter Tahun Ajaran</label>
                            <select name="tahun_ajaran" class="form-select">
                                <option value="">-- Semua Tahun --</option>
                                @foreach($tahunAjaran as $ta)
                                    <option value="{{ $ta }}">{{ $ta }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="action-row">
                        <button type="button" class="btn-report btn-report-cetak" onclick="submitForm('formPkl', '{{ route('laporan.cetak', 'pkl') }}')">
                            <i class="fa-solid fa-print"></i> Cetak
                        </button>
                        <button type="button" class="btn-report btn-report-unduh" onclick="submitForm('formPkl', '{{ route('laporan.unduhPdf', 'pkl') }}')">
                            <i class="fa-solid fa-download"></i> Unduh PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- KARTU 4: Laporan Ringkasan Statistik --}}
    <div class="col-lg-6">
        <div class="report-card">
            <div class="card-header-gradient d-flex align-items-center gap-3">
                <div class="report-icon">
                    <i class="fa-solid fa-chart-pie"></i>
                </div>
                <div>
                    <h6><i class="fa-solid fa-file-lines"></i> Laporan Ringkasan Statistik</h6>
                    <small style="color: rgba(255,255,255,0.75); font-size: 0.7rem;">Ringkasan data keseluruhan</small>
                </div>
            </div>
            <div class="card-body">
                <p style="font-size: 0.82rem; color: var(--text-secondary); margin-bottom: 4px;">
                    Menampilkan ringkasan data DUDI, MoU, PKL, sebaran jurusan, dan jenis perusahaan secara keseluruhan.
                </p>
                <div class="action-row">
                    <a href="{{ route('laporan.cetak', 'statistik') }}" target="_blank" class="btn-report btn-report-cetak" style="text-decoration: none;">
                        <i class="fa-solid fa-print"></i> Cetak
                    </a>
                    <a href="{{ route('laporan.unduhPdf', 'statistik') }}" class="btn-report btn-report-unduh" style="text-decoration: none;">
                        <i class="fa-solid fa-download"></i> Unduh PDF
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
function submitForm(formId, action) {
    var form = document.getElementById(formId);
    form.action = action;
    form.submit();
}
</script>
@endpush
