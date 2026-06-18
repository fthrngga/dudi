@extends('layouts.app')
@section('title', 'Akun Login Mitra DUDI')

@push('styles')
<style>
    .hero-akun {
        background: linear-gradient(135deg, #0d7a6e 0%, #11998e 40%, #38ef7d 100%);
        border-radius: 20px;
        padding: 28px 32px;
        position: relative;
        overflow: hidden;
        margin-bottom: 24px;
    }
    .hero-akun::before {
        content: '';
        position: absolute;
        top: -40px; right: -40px;
        width: 240px; height: 240px;
        background: rgba(255,255,255,0.06);
        border-radius: 50%;
    }
    .hero-akun .hero-icon-box {
        width: 60px; height: 60px;
        background: rgba(255,255,255,0.15);
        border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem; color: #fff;
        backdrop-filter: blur(4px);
        border: 1px solid rgba(255,255,255,0.1);
        flex-shrink: 0;
    }
    .hero-akun h3 {
        color: #fff; font-weight: 800;
        font-size: 1.35rem; margin: 0;
        letter-spacing: -0.03em;
    }
    .hero-akun p {
        color: rgba(255,255,255,0.85);
        margin: 4px 0 0; font-size: 0.82rem;
    }
    .hero-akun-stat {
        background: rgba(255,255,255,0.1);
        border-radius: 14px;
        padding: 10px 16px;
        text-align: center;
        backdrop-filter: blur(4px);
        border: 1px solid rgba(255,255,255,0.12);
        min-width: 80px;
    }
    .hero-akun-stat .angka { font-size:1.2rem; font-weight:800; color:#fff; line-height:1.1; }
    .hero-akun-stat .label { font-size:0.55rem; color:rgba(255,255,255,0.7); text-transform:uppercase; font-weight:700; letter-spacing:0.5px; margin-top:2px; }

    .badge-kode {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(17,153,142,0.08);
        color: #11998e;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 700;
        font-family: 'Plus Jakarta Sans', monospace;
        letter-spacing: 0.3px;
        border: 1px solid rgba(17,153,142,0.12);
    }
    .badge-pw {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(239,68,68,0.06);
        color: #dc2626;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 600;
        font-family: monospace;
        border: 1px solid rgba(239,68,68,0.1);
    }
    .badge-email {
        font-size: 0.8rem;
        font-weight: 600;
        color: #1e293b;
    }
    .badge-status-akun {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.68rem;
        font-weight: 700;
    }
    .badge-status-akun.terhubung { background: rgba(17,153,142,0.08); color: #11998e; }
    .badge-status-akun.belum { background: rgba(239,68,68,0.06); color: #dc2626; }

    .btn-copy-cred {
        width: 28px; height: 28px;
        border-radius: 6px;
        border: none;
        background: rgba(17,153,142,0.08);
        color: #11998e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 0.65rem;
        flex-shrink: 0;
    }
    .btn-copy-cred:hover { background: rgba(17,153,142,0.18); color: #0d7a6e; }


</style>
@endpush

@section('content')
<div class="hero-akun">
    <div class="d-flex align-items-center gap-3 flex-wrap">
        <div class="hero-icon-box">
            <i class="fa-solid fa-key"></i>
        </div>
        <div style="flex:1;min-width:160px;">
            <h3>Akun Login Mitra DUDI</h3>
            <p>Kelola kode unik dan password bawaan — salin dan bagikan ke mitra untuk akses dashboard perusahaan.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <div class="hero-akun-stat">
                <div class="angka">{{ $dudi->count() }}</div>
                <div class="label">Total Mitra</div>
            </div>
            <div class="hero-akun-stat">
                <div class="angka">{{ $dudi->filter(fn($d) => $d->users_count > 0)->count() }}</div>
                <div class="label">Ada Akun</div>
            </div>
        </div>
    </div>
</div>

<div class="w-full bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mt-4">
    <div class="w-full overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th class="text-center" style="width:24px;">No</th>
                    <th>Nama Perusahaan</th>
                    <th>Kode Unik</th>
                    <th>Password Bawaan</th>
                    <th class="text-center">Akun</th>
                    <th class="text-center" style="width:80px;">Aksi</th>
                    <th class="text-center" style="width:60px;">Salin</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dudi as $item)
                <tr>
                    <td style="text-align:center;font-weight:700;color:#94a3b8;">{{ $loop->iteration }}</td>
                    <td>
                        <div style="font-weight:700;color:#0f172a;">{{ $item->nama }}</div>
                        <div style="font-size:0.7rem;color:#94a3b8;margin-top:1px;">{{ $item->jenis ?? '-' }}</div>
                    </td>
                    <td>
                        <span class="badge-kode" id="kode-{{ $item->id }}">{{ $item->kode_dudi ?? '-' }}</span>
                    </td>
                    <td>
                        <span class="badge-pw" id="pw-{{ $item->id }}">{{ $item->password_bawaan ?? '-' }}</span>
                    </td>
                    <td style="text-align:center;">
                        @if($item->users_count > 0)
                            <span class="badge-status-akun terhubung"><i class="fa-solid fa-link"></i> {{ $item->users_count }}</span>
                        @else
                            <span class="badge-status-akun belum"><i class="fa-solid fa-unlink"></i> Blm</span>
                        @endif
                    </td>
                    <td style="text-align:center;">
                        @php $firstUser = $item->users->first(); @endphp
                        @if($firstUser)
                        <div class="d-flex align-items-center justify-content-center gap-1">
                            <button class="btn-icon-action btn-icon-view" onclick="resetPassword({{ $firstUser->id }}, {{ $item->id }})" title="Reset Password">
                                <i class="fa-solid fa-key"></i>
                            </button>
                            <button class="btn-icon-action btn-icon-edit" onclick="resetKode({{ $item->id }})" title="Reset Kode Unik">
                                <i class="fa-solid fa-barcode"></i>
                            </button>
                        </div>
                        @else
                        <span style="color:#94a3b8;font-size:0.7rem;">—</span>
                        @endif
                    </td>
                    <td style="text-align:center;">
                        <button class="btn-icon-action btn-icon-view" onclick="salinSemua('{{ $item->kode_dudi }}', '{{ $item->password_bawaan }}', this)" title="Salin info login">
                            <i class="fa-regular fa-copy"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <i class="fa-solid fa-key fa-2x mb-2" style="opacity:0.3;"></i>
                        <p class="mb-0">Belum ada data mitra DUDI.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function resetPassword(userId, dudiId) {
        Swal.fire({
            title: 'Reset Password',
            text: 'Masukkan password baru untuk akun ini',
            input: 'password',
            inputAttributes: { minlength: 6, autocomplete: 'new-password' },
            inputValidator: (v) => !v || v.length < 6 ? 'Minimal 6 karakter' : null,
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#11998e',
            showLoaderOnConfirm: true,
            preConfirm: (password) => {
                return fetch('{{ url('dudi') }}/' + dudiId + '/reset-password/' + userId, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ password_baru: password })
                }).then(r => r.json()).then(d => { if (!d.success) throw new Error(d.message); return d; });
            }
        }).then((r) => {
            if (r.isConfirmed) {
                document.getElementById('pw-' + dudiId).textContent = r.value.password_baru;
                Swal.fire({ icon: 'success', title: 'Berhasil', text: r.value.message, confirmButtonColor: '#11998e' });
            }
        });
    }

    function resetKode(dudiId) {
        Swal.fire({
            title: 'Reset Kode Unik',
            text: 'Hasilkan kode unik baru untuk login perusahaan ini?',
            showCancelButton: true,
            confirmButtonText: 'Ya, Reset',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#11998e',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                return fetch('{{ url('dudi') }}/' + dudiId + '/reset-kode', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                }).then(r => r.json()).then(d => { if (!d.success) throw new Error(d.message); return d; });
            }
        }).then((r) => {
            if (r.isConfirmed) {
                document.getElementById('kode-' + dudiId).textContent = r.value.kode;
                Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Kode baru: ' + r.value.kode, confirmButtonColor: '#11998e' });
            }
        });
    }

    function salinTeks(teks, btn) {
        var aksi = function() {
            var icon = btn.querySelector('i');
            icon.className = 'fa-solid fa-check';
            btn.style.background = 'rgba(17,153,142,0.2)';
            setTimeout(function() {
                icon.className = 'fa-regular fa-copy';
                btn.style.background = 'rgba(17,153,142,0.08)';
            }, 1200);
        };

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(teks).then(aksi).catch(function() {
                fallbackSalin(teks, btn, aksi);
            });
        } else {
            fallbackSalin(teks, btn, aksi);
        }
    }

    function salinSemua(kode, password, btn) {
        var teks = 'Kode Unik: ' + (kode || '-') + '\nPassword: ' + (password || '-');
        salinTeks(teks, btn);
    }

    function fallbackSalin(teks, btn, cb) {
        var ta = document.createElement('textarea');
        ta.value = teks;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try { document.execCommand('copy'); if (cb) cb(); } catch(e) {}
        document.body.removeChild(ta);
    }
</script>
@endpush
