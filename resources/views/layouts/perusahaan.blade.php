<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') — Sistem DUDI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --body-bg: #f0f4f3;
            --card-bg: #ffffff;
            --card-border: rgba(255,255,255,0.8);
            --card-shadow: rgba(0,0,0,0.02);
            --card-hover-shadow: rgba(0,0,0,0.06);
            --topbar-bg: rgba(255,255,255,0.85);
            --topbar-border: rgba(255,255,255,0.7);
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --muted: #94a3b8;
            --light-bg: #f8fafc;
            --table-header-bg: rgba(0,0,0,0.02);
            --progress-bg: #f1f5f9;
            --dropdown-bg: #ffffff;
            --dropdown-hover: #f1f5f9;
            --green: #11998e;
            --green-light: #38ef7d;
        }

        body {
            background-color: var(--body-bg);
            font-family: 'Plus Jakarta Sans', 'Nunito', -apple-system, BlinkMacSystemFont, sans-serif;
            font-weight: 400;
            -webkit-font-smoothing: antialiased;
            margin: 0;
            padding-top: 20px;
            overflow-x: hidden;
            width: 100%;
        }

        html { overflow-x: hidden; width: 100%; }

        .card { margin-bottom: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        label { font-weight: 600; margin-bottom: 8px; display: block; }
        .form-control, .form-select { margin-bottom: 15px; }

        h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6 {
            font-family: 'Plus Jakarta Sans', 'Nunito', sans-serif;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .sidebar {
            height: calc(100vh - 30px);
            width: 270px;
            position: fixed;
            top: 15px;
            left: 15px;
            background: linear-gradient(135deg, #11998e 0%, #1a4a3a 100%);
            border-radius: 20px;
            padding: 25px 0 0;
            box-shadow: 0 10px 30px rgba(26, 74, 58, 0.15);
            z-index: 100;
            overflow-y: auto;
            overflow-x: hidden;
            transition: all 0.3s ease;
        }

        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-track { background: transparent; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 10px; }

        .sidebar-brand {
            color: #ffffff;
            text-align: center;
            padding: 0 20px 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }

        .sidebar-brand img {
            max-height: 70px;
            filter: drop-shadow(0px 4px 6px rgba(0,0,0,0.2));
        }

        .sidebar-menu {
            list-style: none;
            padding: 15px 15px 30px;
            margin: 0;
            display: flex;
            flex-direction: column;
            min-height: calc(100vh - 180px);
        }

        .sidebar-item { margin-bottom: 4px; }

        .sidebar-item a {
            display: flex;
            align-items: center;
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: -0.01em;
            transition: all 0.25s ease;
        }

        .sidebar-item a i {
            margin-right: 12px;
            width: 18px;
            font-size: 1rem;
        }

        .sidebar-item a:hover, .sidebar-item.active a {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(4px);
        }

        .sidebar-item.active a::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 24px;
            background: #38ef7d;
            border-radius: 0 4px 4px 0;
        }

        .sidebar-item a { position: relative; }

        .sidebar-label {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.62rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 18px 20px 6px;
            font-weight: 700;
        }

        .main-content {
            margin-left: 305px;
            padding: 30px 30px 30px 15px;
            animation: pageIn 0.45s ease-out;
            min-height: 100vh;
        }

        @keyframes pageIn {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .top-navbar {
            background: var(--topbar-bg);
            backdrop-filter: blur(10px);
            padding: 15px 30px;
            border-radius: 18px;
            box-shadow: 0 4px 20px var(--shadow-sm);
            margin-bottom: 25px;
            border: 1px solid var(--topbar-border);
            transition: background 0.3s ease;
        }

        .premium-card {
            background: var(--card-bg);
            border: none;
            border-radius: 18px;
            box-shadow: 0 6px 20px var(--card-shadow);
            border: 1px solid var(--card-border);
            transition: all 0.3s ease;
        }

        .premium-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px var(--card-hover-shadow);
        }

        .scroll-reveal { opacity: 0; transform: translateY(24px); transition: opacity 0.6s ease, transform 0.6s ease; }
        .scroll-reveal.revealed { opacity: 1; transform: translateY(0); }

        .toast-container { position: fixed; top: 20px; right: 20px; z-index: 9999; }

        .table thead { background: #11998e !important; }
        .table thead th { color: #fff !important; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.8px; padding: 14px 12px; border-bottom: none; font-weight: 600 !important; white-space: nowrap; }
        .table tbody td { padding: 12px; vertical-align: middle; font-size: 0.88rem; border-bottom: 1px solid rgba(17,153,142,0.06); }
        .table tbody tr:nth-child(even) { background-color: rgba(17, 153, 142, 0.03); }
        .table tbody tr:hover { background-color: rgba(17, 153, 142, 0.07) !important; }
        .table tbody tr:last-child td { border-bottom: none; }

        .badge-status { padding: 6px 16px; border-radius: 50px; font-weight: 600; font-size: 0.72rem; letter-spacing: 0.3px; display: inline-flex; align-items: center; gap: 5px; white-space: nowrap; }
        .badge-status.aktif { background: rgba(56, 239, 125, 0.15); color: #0e8278; }
        .badge-status.selesai { background: rgba(59, 130, 246, 0.12); color: #2563eb; }
        .badge-status.berakhir { background: rgba(239, 68, 68, 0.12); color: #dc2626; }
        .badge-status.berlangsung { background: rgba(59, 130, 246, 0.1); color: #2563eb; }

        .stats-card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid rgba(0,0,0,0.04);
            box-shadow: 0 2px 12px rgba(0,0,0,0.03);
            transition: all 0.3s ease;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .stats-card:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(17,153,142,0.08); }

        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #11998e, #38ef7d);
            z-index: 1;
        }

        .stats-card-body { padding: 26px 24px 16px; display: flex; align-items: center; gap: 16px; flex: 1; }
        .stats-icon { width: 52px; height: 52px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0; }
        .stats-number { font-size: 1.85rem; font-weight: 800; color: #0f172a; line-height: 1.1; letter-spacing: -0.03em; }
        .stats-label { font-size: 0.7rem; color: #64748b; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-top: 2px; }
        .bg-soft-green { background-color: rgba(17, 153, 142, 0.1); color: #11998e; }
        .bg-soft-blue { background-color: rgba(59, 130, 246, 0.1); color: #3b82f6; }
        .bg-soft-orange { background-color: rgba(245, 158, 11, 0.1); color: #f59e0b; }
        .bg-soft-purple { background-color: rgba(102, 126, 234, 0.1); color: #667eea; }
        .bg-soft-pink { background-color: rgba(240, 147, 251, 0.12); color: #d63384; }

        .sidebar-toggle { display: none; width: 38px; height: 38px; border-radius: 10px; background: rgba(17,153,142,0.08); border: none; color: #11998e; font-size: 1.1rem; align-items: center; justify-content: center; cursor: pointer; flex-shrink: 0; }
        .sidebar-toggle:hover { background: rgba(17,153,142,0.15); }

        .icon-box { width: 52px; height: 52px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }

        .action-pill { font-size: 0.7rem; font-weight: 700; padding: 5px 16px; border-radius: 30px; background: rgba(17,153,142,0.08); color: #11998e; border: 1px solid rgba(17,153,142,0.15); transition: all 0.25s ease; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; }
        .action-pill:hover { background: #11998e; color: #fff; border-color: #11998e; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(17,153,142,0.2); }

        @keyframes pulse-dot { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.3; transform: scale(0.7); } }

        .text-dark { color: var(--text-primary) !important; }
        .text-muted { color: var(--text-secondary) !important; }

        @media (max-width: 1199.98px) {
            .sidebar { width: 240px; }
            .main-content { margin-left: 270px; }
        }

        @media (max-width: 991.98px) {
            .sidebar-toggle { display: inline-flex; }
            .sidebar {
                transform: translateX(-290px);
                left: 0; top: 0; bottom: 0;
                height: 100vh;
                border-radius: 0 20px 20px 0;
                z-index: 1050;
                width: 270px;
                padding-top: 20px;
                transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 15px; }
            .top-navbar { padding: 12px 16px; margin-bottom: 18px; border-radius: 14px; }
            .stats-number { font-size: 1.4rem !important; }
            .stats-icon { width: 42px !important; height: 42px !important; font-size: 1.1rem !important; }
        }

        @media (max-width: 575.98px) {
            .main-content { padding: 10px; }
            .sidebar { width: 260px; }
            .top-navbar { padding: 10px 12px; }
            .stats-card-body { padding: 18px 16px 12px !important; }
            .stats-number { font-size: 1.2rem !important; }
            .stats-icon { width: 36px !important; height: 36px !important; font-size: 0.95rem !important; }
        }
    </style>
    @stack('styles')
</head>
<body class="font-['Plus_Jakarta_Sans']">

<div class="sidebar">
    @php $sidebarLogo = $settings['logo_sekolah'] ?? null; @endphp
    <div class="sidebar-brand">
        <div class="mb-2">
            <div style="width: 56px; height: 56px; margin: 0 auto; background: rgba(255,255,255,0.15); border-radius: 16px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(4px); overflow:hidden; padding:6px;">
                @if(!empty($sidebarLogo) && file_exists(public_path('storage/' . $sidebarLogo)))
                    <img src="{{ asset('storage/' . $sidebarLogo) }}" style="max-width:100%;max-height:100%;object-fit:contain;">
                @elseif(file_exists(public_path('images/logo-smk.png')))
                    <img src="{{ asset('images/logo-smk.png') }}" style="max-width:100%;max-height:100%;object-fit:contain;">
                @else
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                        <path d="M6 12v5c0 1.1 2.7 2 6 2s6-.9 6-2v-5"/>
                    </svg>
                @endif
            </div>
        </div>
        <h5 class="fw-bold m-0" style="font-size: 1.15rem; font-family: 'Plus Jakarta Sans', sans-serif; letter-spacing: -0.03em;">{{ $settings['nama_sekolah'] ?? 'Sistem DUDI' }}</h5>
        <div style="margin: 8px auto 6px; width: 40px; height: 2.5px; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.5), transparent); border-radius: 10px;"></div>
        <small style="font-size: 0.6rem; opacity: 0.7; font-weight: 600; letter-spacing: 0.3px;">{{ $settings['alamat_sekolah'] ?? 'SMK Muhammadiyah 2 Pekanbaru' }}</small>
        <div style="margin-top: 8px; display: flex; align-items: center; justify-content: center; gap: 5px;">
            <span style="width: 5px; height: 5px; border-radius: 50%; background: #38ef7d; animation: pulse-dot 1.5s ease-in-out infinite;"></span>
            <small style="font-size: 0.55rem; opacity: 0.5; font-weight: 500; letter-spacing: 0.5px;">PORTAL MITRA</small>
            <span style="width: 5px; height: 5px; border-radius: 50%; background: #38ef7d; animation: pulse-dot 1.5s ease-in-out infinite 0.3s;"></span>
        </div>
    </div>

    <ul class="sidebar-menu">
        <li class="sidebar-item {{ request()->routeIs('perusahaan.dashboard') || request()->routeIs('perusahaan.dashboard.dudi*') ? 'active' : '' }}">
            <a href="{{ route('perusahaan.dashboard.dudi') }}"><i class="fa-solid fa-layer-group"></i> Beranda</a>
        </li>
        <div class="sidebar-label">Perusahaan</div>
        <li class="sidebar-item {{ request()->routeIs('perusahaan.profil') ? 'active' : '' }}">
            <a href="{{ route('perusahaan.profil') }}"><i class="fa-solid fa-building"></i> Profil Perusahaan</a>
        </li>
        <div class="sidebar-label">Kemitraan</div>
        <li class="sidebar-item {{ request()->routeIs('perusahaan.mou') ? 'active' : '' }}">
            <a href="{{ route('perusahaan.mou') }}"><i class="fa-solid fa-file-signature"></i> Kerja Sama (MoU)</a>
        </li>
        <li class="sidebar-item {{ request()->routeIs('perusahaan.pkl') ? 'active' : '' }}">
            <a href="{{ route('perusahaan.pkl') }}"><i class="fa-solid fa-user-graduate"></i> Peserta PKL</a>
        </li>
        <div class="sidebar-label" style="padding-top: 20px;">Akun</div>
        <li class="sidebar-item">
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="color: #ff7675;">
                <i class="fa-solid fa-door-open"></i> Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        </li>
        <div style="margin-top: auto; padding: 20px; text-align: center;">
            <small style="font-size: 0.5rem; opacity: 0.25; color: #fff; letter-spacing: 0.3px;">v2.0.0 — SI-DUDI</small>
        </div>
    </ul>
</div>

<div class="tap-overlay" id="tapOverlay" style="display:none;position:fixed;inset:0;z-index:99;"></div>

<div class="main-content">
    <div class="top-navbar d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-3">
            <button class="sidebar-toggle" id="sidebarToggle" type="button" aria-label="Toggle sidebar">
                <i class="fa fa-bars"></i>
            </button>
            <div>
                <h5 class="m-0 fw-bold text-dark" style="letter-spacing: -0.02em;">@yield('title')</h5>
                <small class="text-muted" style="font-weight: 500;">Halo {{ Auth::user()->name }}, selamat bekerja.</small>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 d-none d-md-inline-flex align-items-center gap-1" style="font-size: 0.7rem; border-radius: 30px;">
                <span style="width: 5px; height: 5px; border-radius: 50%; background: #38ef7d; animation: pulse-dot 1.5s ease-in-out infinite;"></span>
                <span id="liveClock">{{ now()->format('d M Y') }}</span>
            </span>
            <div class="dropdown">
                <button class="btn bg-light d-flex align-items-center gap-2 px-3 py-1 rounded-pill border-0 dropdown-toggle" data-bs-toggle="dropdown" style="font-size: 0.85rem; font-weight: 600; box-shadow: none;">
                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 0.8rem; flex-shrink: 0;">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <span class="fw-semibold text-secondary d-none d-md-inline">{{ Auth::user()->name }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-4 p-2" style="min-width: 200px;">
                    <li><span class="dropdown-item-text small text-muted fw-semibold px-3">{{ Auth::user()->email }}</span></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item rounded-3 py-2 px-3 text-danger" style="font-weight: 600; font-size: 0.85rem;">
                                <i class="fa-solid fa-door-open me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="toast-container" id="toastContainer"></div>

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
(function() {
    const msg = @json(session('success'));
    const Toast = Swal.mixin({
        toast: true, position: 'top-end', showConfirmButton: false, timer: 2800, timerProgressBar: true,
        background: 'rgba(255,255,255,0.96)', color: '#0f172a', iconColor: '#11998e',
        didOpen: (toast) => { toast.style.animation = 'slideInRight 0.45s cubic-bezier(0.16, 1, 0.3, 1) forwards'; }
    });
    Toast.fire({ icon: 'success', title: msg });
})();
</script>
@endif
@if(session('error'))
<script>
    Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: '{{ session('error') }}', showConfirmButton: false, timer: 4000, timerProgressBar: true, background: 'rgba(255,255,255,0.95)', color: '#0f172a', iconColor: '#dc2626' });
</script>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const reveal = document.querySelectorAll('.scroll-reveal');
        if (reveal.length) {
            const ro = new IntersectionObserver((entries) => {
                entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('revealed'); ro.unobserve(e.target); } });
            }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
            reveal.forEach(el => ro.observe(el));
        }

        const sidebar = document.querySelector('.sidebar');
        const toggle = document.getElementById('sidebarToggle');
        const overlay = document.getElementById('tapOverlay');
        if (sidebar && toggle && overlay) {
            function openSidebar() { sidebar.classList.add('open'); overlay.style.display = 'block'; document.body.style.overflow = 'hidden'; }
            function closeSidebar() { sidebar.classList.remove('open'); overlay.style.display = 'none'; document.body.style.overflow = ''; }
            toggle.addEventListener('click', function(e) { e.stopPropagation(); sidebar.classList.contains('open') ? closeSidebar() : openSidebar(); });
            overlay.addEventListener('click', closeSidebar);
            document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeSidebar(); });
            const sidebarLinks = sidebar.querySelectorAll('a');
            sidebarLinks.forEach(function(link) { link.addEventListener('click', function() { if (window.innerWidth < 992) setTimeout(closeSidebar, 200); }); });
        }

        document.querySelectorAll('.stats-number').forEach(el => {
            const raw = el.textContent.trim();
            const num = parseFloat(raw.replace(/[^0-9.-]/g, '')) || 0;
            if (num === 0) return;
            const suffix = raw.replace(/[0-9.-]/g, '').trim();
            const duration = 1000;
            const start = performance.now();
            function tick(now) {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = Math.floor(eased * num) + (suffix ? ' ' + suffix : '');
                if (progress < 1) requestAnimationFrame(tick);
            }
            requestAnimationFrame(tick);
        });

        const clockEl = document.getElementById('liveClock');
        if (clockEl) {
            function updateClock() {
                const now = new Date();
                const days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
                const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
                const d = days[now.getDay()];
                const date = now.getDate();
                const m = months[now.getMonth()];
                const y = now.getFullYear();
                const h = String(now.getHours()).padStart(2,'0');
                const min = String(now.getMinutes()).padStart(2,'0');
                const s = String(now.getSeconds()).padStart(2,'0');
                clockEl.innerHTML = `${d}, ${date} ${m} ${y} &middot; ${h}:${min}:${s}`;
            }
            updateClock();
            setInterval(updateClock, 1000);
        }
    });
</script>
@stack('scripts')
</body>
</html>
