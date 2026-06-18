<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            --stat-card-bg: rgba(255,255,255,0.85);
            --quick-action-bg: rgba(255,255,255,0.8);
            --quick-action-border: rgba(255,255,255,0.9);
            --course-card-bg: #f8fafc;
            --shadow-sm: rgba(0,0,0,0.02);
            --shadow-md: rgba(0,0,0,0.06);
            --green: #11998e;
            --green-light: #38ef7d;
        }

        body {
            background-color: var(--body-bg);
            font-family: 'Plus Jakarta Sans', 'Nunito', -apple-system, BlinkMacSystemFont, sans-serif;
            font-weight: 400;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            margin: 0;
            padding-top: 20px;
            overflow-x: hidden;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        html { overflow-x: hidden; width: 100%; }

        .card {
            margin-bottom: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        label {
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
        }

        .form-control, .form-select {
            margin-bottom: 15px;
        }
        h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6 {
            font-family: 'Plus Jakarta Sans', 'Nunito', -apple-system, BlinkMacSystemFont, sans-serif;
            font-weight: 700;
            letter-spacing: -0.02em;
        }
        p, span, a, li, td, th, small, label, input, textarea, select, button {
            font-family: 'Nunito', 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        .fw-medium { font-weight: 600 !important; }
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
        .sidebar { scrollbar-width: thin; scrollbar-color: rgba(255,255,255,0.2) transparent; }
        .sidebar-item a .nav-badge { margin-left: auto; background: rgba(255,255,255,0.15); padding: 1px 8px; border-radius: 20px; font-size: 0.6rem; color: #fff; }
        .sidebar-item.active a::before { content: ''; position: absolute; left: 0; top: 50%; transform: translateY(-50%); width: 3px; height: 24px; background: #38ef7d; border-radius: 0 4px 4px 0; }
        .sidebar-item a { position: relative; }
        .main-content { animation: pageIn 0.45s ease-out; min-height: 100vh; }
        @keyframes pageIn { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
        .scroll-reveal { opacity: 0; transform: translateY(24px); transition: opacity 0.6s ease, transform 0.6s ease; }
        .scroll-reveal.revealed { opacity: 1; transform: translateY(0); }

        /* ===== SCROLL TO TOP ===== */
        .scroll-to-top { position: fixed; bottom: 30px; right: 30px; width: 44px; height: 44px; background: linear-gradient(135deg, #11998e, #38ef7d); border: none; border-radius: 50%; color: #fff; font-size: 1.1rem; cursor: pointer; box-shadow: 0 4px 15px rgba(17,153,142,0.3); display: flex; align-items: center; justify-content: center; opacity: 0; visibility: hidden; transform: translateY(20px) scale(0.8); transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1); z-index: 999; }
        .scroll-to-top.visible { opacity: 1; visibility: visible; transform: translateY(0) scale(1); }
        .scroll-to-top:hover { transform: translateY(-3px) scale(1.05); box-shadow: 0 8px 25px rgba(17,153,142,0.4); }

        /* ===== STAGGER FADE IN ===== */
        .stagger-fade-in { opacity: 0; transform: translateY(24px); transition: opacity 0.5s ease, transform 0.5s ease; }
        .stagger-fade-in.visible { opacity: 1; transform: translateY(0); }

        .toast-container { position: fixed; top: 20px; right: 20px; z-index: 9999; }
        .table-th-glass { position: sticky; top: 0; z-index: 2; backdrop-filter: blur(8px); background: rgba(255,255,255,0.85) !important; }
        .table-responsive { border-radius: 14px; }
        .tap-overlay { position: fixed; inset: 0; z-index: 99; display: none; }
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
        .sidebar-item .sub-menu {
            list-style: none;
            padding-left: 30px;
            margin: 0;
        }
        .sidebar-item .sub-menu a {
            font-size: 0.8rem;
            padding: 6px 18px;
            font-weight: 500;
        }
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
        }
        .top-navbar {
            background: var(--topbar-bg);
            backdrop-filter: blur(10px);
            padding: 15px 30px;
            border-radius: 18px;
            box-shadow: 0 4px 20px var(--shadow-sm);
            margin-bottom: 25px;
            border: 1px solid var(--topbar-border);
            transition: background 0.3s ease, border-color 0.3s ease;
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
        .table th { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.8px; font-weight: 700; }
        .table td { font-size: 0.85rem; font-weight: 500; }
        .table { color: var(--text-primary); transition: color 0.3s ease; }
        .table-light { --bs-table-bg: var(--table-header-bg); --bs-table-color: var(--text-secondary); }
        .bg-soft-green { background: rgba(17, 153, 142, 0.08); }
        @keyframes pulse-dot { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.3; transform: scale(0.7); } }
        .text-dark { color: var(--text-primary) !important; }
        .text-muted { color: var(--text-secondary) !important; }
        .bg-light { background-color: var(--light-bg) !important; }
        .dropdown-menu { background: var(--dropdown-bg); border-color: var(--card-border); }
        .dropdown-item { color: var(--text-primary); }
        .dropdown-item:hover { background: var(--dropdown-hover); color: var(--text-primary); }
        .dropdown-divider { border-color: var(--card-border); }
        .form-select, .form-control, .form-control:focus, .form-select:focus {
            background-color: var(--light-bg);
            color: var(--text-primary);
            border-color: var(--card-border);
        }
        .btn-outline-success, .btn-outline-secondary {
            color: var(--text-primary);
            border-color: var(--card-border);
        }
        .btn-outline-success:hover { background: #11998e; border-color: #11998e; color: #fff; }

        *, *::before, *::after { transition: background-color 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease, color 0.2s ease; }

        @keyframes slideInRight {
            0% { opacity: 0; transform: translateX(80px) scale(0.85); }
            100% { opacity: 1; transform: translateX(0) scale(1); }
        }
        @keyframes fadeOutRight {
            0% { opacity: 1; transform: translateX(0) scale(1); }
            100% { opacity: 0; transform: translateX(60px) scale(0.9); }
        }
        .animated-popup-success { border-radius: 16px !important; padding: 14px 22px !important; box-shadow: 0 12px 40px rgba(17,153,142,0.18) !important; }

        /* ===== TABEL (Index) ===== */
        .table-glass { background: rgba(255,255,255,0.85); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.9); border-radius: 20px; box-shadow: 0 8px 30px rgba(0,0,0,0.04); overflow: hidden; }
        .table thead { background: #11998e !important; }
        .table thead th { color: #fff !important; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.8px; padding: 14px 12px; border-bottom: none; font-weight: 600 !important; white-space: nowrap; }
        .table tbody td { padding: 12px; vertical-align: middle; font-size: 0.88rem; border-bottom: 1px solid rgba(17,153,142,0.06); word-break: break-word; }
        .table tbody tr { transition: all 0.2s ease; }
        .table tbody tr:nth-child(even) { background-color: rgba(17, 153, 142, 0.03); }
        .table tbody tr:hover { background-color: rgba(17, 153, 142, 0.07) !important; transform: scale(1.002); }
        .table tbody tr:last-child td { border-bottom: none; }
        .table.table-bordered { border-color: rgba(17,153,142,0.18); }
        .table.table-bordered thead th,
        .table.table-bordered tbody td { border-color: rgba(17,153,142,0.08); }
        .table.table-striped > tbody > tr:nth-of-type(odd) { background-color: rgba(255,255,255,0.85); }
        .table.table-striped > tbody > tr:nth-of-type(even) { background-color: rgba(17,153,142,0.04); }

        /* ===== STANDARDIZED NEW TABLE ===== */
        .data-table { width: 100%; border-collapse: collapse; table-layout: auto; }
        .data-table thead { background: #0f2e24; }
        .data-table thead th { color: #fff; font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.6px; padding: 14px 16px; font-weight: 700; white-space: nowrap; border-bottom: none; text-align: left; }
        .data-table thead th.text-center { text-align: center; }
        .data-table tbody td { padding: 12px 16px; vertical-align: middle; font-size: 0.85rem; border-bottom: 1px solid #f1f5f9; color: #1e293b; }
        .data-table tbody tr { transition: background-color 0.15s ease; }
        .data-table tbody tr:nth-child(even) { background-color: #f8fafc; }
        .data-table tbody tr:hover { background-color: rgba(17,153,142,0.05); }
        .data-table tbody tr:last-child td { border-bottom: none; }

        /* ===== ACTION GROUP ===== */
        .action-group { display: inline-flex; align-items: center; gap: 4px; }
        .action-group form { display: inline-flex; margin: 0; padding: 0; }

        /* ===== COLORED ACTION ICON BUTTONS (Table CRUD) ===== */
        .btn-icon-action { width: 34px; height: 34px; min-width: 44px; min-height: 44px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; color: #fff; border: none; font-size: 0.85rem; text-decoration: none; transition: all 0.25s ease; }
        .btn-icon-action:hover { transform: scale(1.12); color: #fff; }
        .btn-icon-view { background: linear-gradient(135deg, #3b82f6, #60a5fa); box-shadow: 0 2px 8px rgba(59,130,246,0.25); }
        .btn-icon-view:hover { background: linear-gradient(135deg, #2563eb, #3b82f6); box-shadow: 0 4px 14px rgba(59,130,246,0.35); }
        .btn-icon-edit { background: linear-gradient(135deg, #11998e, #38ef7d); box-shadow: 0 2px 8px rgba(17,153,142,0.25); }
        .btn-icon-edit:hover { background: linear-gradient(135deg, #0e8278, #2dd4a0); box-shadow: 0 4px 14px rgba(17,153,142,0.35); }
        .btn-icon-delete { background: linear-gradient(135deg, #ef4444, #f87171); box-shadow: 0 2px 8px rgba(239,68,68,0.25); }
        .btn-icon-delete:hover { background: linear-gradient(135deg, #dc2626, #ef4444); box-shadow: 0 4px 14px rgba(239,68,68,0.35); }

        /* ===== BUTTON GRADIENT ===== */
        .btn-gradient { background: linear-gradient(135deg, #11998e, #38ef7d); border: none; border-radius: 12px; padding: 10px 24px; min-height: 44px; font-weight: 600; font-size: 0.88rem; box-shadow: 0 4px 15px rgba(17,153,142,0.25); transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 8px; }
        .btn-gradient:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(17,153,142,0.35); color: #fff; }

        /* ===== BUTTON CETAK PDF (Red) ===== */
        .btn-pdf { background: linear-gradient(135deg, #dc2626, #ef4444); border: none; border-radius: 12px; padding: 10px 24px; font-weight: 600; font-size: 0.88rem; color: #fff; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 15px rgba(220,38,38,0.25); transition: all 0.3s ease; }
        .btn-pdf:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(220,38,38,0.35); color: #fff; }

        /* ===== SEARCH BOX ===== */
        .search-box { border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 9px 16px 9px 38px; font-size: 0.85rem; transition: all 0.3s ease; background: #fff; min-width: 240px; }
        .search-box:focus { border-color: #11998e; box-shadow: 0 0 0 4px rgba(17,153,142,0.1); outline: none; }
        .search-wrap { position: relative; }
        .search-wrap i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 0.85rem; }

        /* ===== BADGE ===== */
        .badge-status { padding: 6px 16px; border-radius: 50px; font-weight: 600; font-size: 0.72rem; letter-spacing: 0.3px; display: inline-flex; align-items: center; gap: 5px; white-space: nowrap; flex-shrink: 0; }
        .badge-status i { font-size: 0.4rem; }
        .badge-status.aktif { background: rgba(56, 239, 125, 0.15); color: #0e8278; }
        .badge-status.nonaktif { background: rgba(239, 68, 68, 0.1); color: #dc2626; }
        .badge-pill-jp { padding: 6px 14px; border-radius: 50px; font-weight: 700; font-size: 0.78rem; background: rgba(17, 153, 142, 0.1); color: #0e8278; }
        .badge-kerjasama { padding: 3px 10px; border-radius: 50px; font-weight: 600; font-size: 0.65rem; display: inline-block; margin: 1px 2px; }

        /* ===== FORM ELEMENTS (create & edit) ===== */
        .form-control, .form-select { border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 11px 16px; font-size: 0.88rem; transition: all 0.3s ease; background: #fff; font-weight: 500; margin-bottom: 0; }
        .form-control:focus, .form-select:focus { border-color: #11998e; box-shadow: 0 0 0 4px rgba(17,153,142,0.1); background: #fff; }
        .form-control:hover, .form-select:hover { border-color: #cbd5e1; }
        .form-control::placeholder { font-weight: 400; color: #94a3b8; font-size: 0.85rem; }
        .form-control:not(textarea), .form-select { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        textarea.form-control { padding: 12px 16px !important; line-height: 1.7; border-radius: 12px; resize: vertical; min-height: 80px; border: 1.5px solid #e2e8f0; }
        .form-label { font-size: 0.78rem; font-weight: 700; color: #1e293b; margin-bottom: 6px; display: flex; align-items: center; gap: 8px; letter-spacing: normal; }
        .form-label i { color: #11998e; font-size: 0.78rem; width: 16px; }
        .invalid-feedback { display: block; font-size: 0.75rem; }

        /* ===== CREATE PAGE ===== */
        .create-page { position: relative; width: 100%; }
        .create-page::before { content: ''; position: fixed; top: -40%; right: -20%; width: 600px; height: 600px; background: radial-gradient(circle, rgba(17,153,142,0.08) 0%, transparent 70%); border-radius: 50%; pointer-events: none; z-index: 0; }
        .create-page::after { content: ''; position: fixed; bottom: -30%; left: -15%; width: 500px; height: 500px; background: radial-gradient(circle, rgba(56,239,125,0.06) 0%, transparent 70%); border-radius: 50%; pointer-events: none; z-index: 0; }
        .hero-banner { background: linear-gradient(135deg, #0d7a6e 0%, #11998e 40%, #38ef7d 100%); border-radius: 24px; padding: 32px 36px; position: relative; overflow: hidden; margin-bottom: 28px; z-index: 1; }
        .hero-banner::before { content: ''; position: absolute; top: -30px; right: -30px; width: 200px; height: 200px; background: rgba(255,255,255,0.06); border-radius: 50%; }
        .hero-banner::after { content: ''; position: absolute; bottom: -50px; left: 20%; width: 250px; height: 250px; background: rgba(255,255,255,0.04); border-radius: 50%; }
        .hero-banner .hero-icon { width: 64px; height: 64px; background: rgba(255,255,255,0.15); border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 1.6rem; color: #fff; backdrop-filter: blur(4px); border: 1px solid rgba(255,255,255,0.1); flex-shrink: 0; }
        .hero-banner h2 { color: #fff; font-weight: 800; font-size: 1.5rem; margin: 0; text-shadow: 0 2px 8px rgba(0,0,0,0.1); letter-spacing: -0.03em; }
        .hero-banner p { color: rgba(255,255,255,0.8); margin: 4px 0 0; font-size: 0.88rem; font-weight: 450; }
        .hero-badge { display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.15); border-radius: 50px; padding: 5px 14px; font-size: 0.68rem; color: #fff; font-weight: 600; letter-spacing: 0.3px; margin-top: 10px; backdrop-filter: blur(4px); text-transform: uppercase; }
        .hero-badge i { font-size: 0.65rem; }

        /* ===== SECTION CARD (create) ===== */
        .section-card { background: #fff; border-radius: 20px; box-shadow: 0 2px 20px rgba(0,0,0,0.04); padding: 24px 28px; margin-bottom: 20px; border: 1px solid rgba(0,0,0,0.03); position: relative; z-index: 1; transition: box-shadow 0.3s ease; }
        .section-card:hover { box-shadow: 0 6px 30px rgba(0,0,0,0.06); }
        .section-card .card-accent { position: absolute; top: 0; left: 0; width: 4px; height: 100%; background: linear-gradient(180deg, var(--green), var(--green-light)); border-radius: 20px 0 0 20px; }
        .section-header { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; padding-bottom: 14px; border-bottom: 1px solid #f1f5f9; }
        .section-header .step-num { width: 32px; height: 32px; background: linear-gradient(135deg, var(--green), var(--green-light)); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 0.75rem; font-weight: 700; flex-shrink: 0; }
        .section-header h6 { margin: 0; font-weight: 700; font-size: 0.95rem; color: #0f172a; letter-spacing: -0.02em; }
        .section-header small { color: #94a3b8; font-size: 0.73rem; font-weight: 500; }

        /* ===== BUTTONS CREATE ===== */
        .btn-save { background: linear-gradient(135deg, var(--green), var(--green-light)); border: none; border-radius: 12px; padding: 10px 24px; min-height: 44px; font-weight: 600; font-size: 0.88rem; color: #fff; box-shadow: 0 4px 15px rgba(17,153,142,0.3); transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 8px; }
        .btn-save:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(17,153,142,0.4); color: #fff; }
        .btn-cancel { background: #dc2626; border: none; border-radius: 12px; padding: 10px 24px; min-height: 44px; font-weight: 600; font-size: 0.88rem; color: #fff; transition: all 0.2s ease; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(220,38,38,0.2); }
        .btn-cancel:hover { background: #b91c1c; color: #fff; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(220,38,38,0.3); }
        .form-footer { display: flex; gap: 12px; justify-content: flex-end; padding-top: 8px; }

        /* ===== EDIT PAGE ===== */
        .form-glass { background: rgba(255,255,255,0.85); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.9); border-radius: 20px; box-shadow: 0 8px 30px rgba(0,0,0,0.04); }
        .form-glass .card-header { background: transparent; border-bottom: 1px solid rgba(0,0,0,0.04); padding: 20px 28px; }
        .form-glass .card-body { padding: 28px; }
        .form-section-title { font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: #11998e; margin-bottom: 18px; display: flex; align-items: center; gap: 8px; }
        .form-section-title i { font-size: 0.8rem; }
        /* ===== UPLOAD ===== */
        .upload-box { position: relative; border: 2px dashed #d1d5db; border-radius: 16px; padding: 24px 20px; text-align: center; transition: all 0.3s; cursor: pointer; background: linear-gradient(135deg, #f8fdfa 0%, #f1faf6 100%); }
        .upload-box:hover { border-color: var(--green); background: linear-gradient(135deg, #f0faf5 0%, #e8f5ef 100%); }
        .upload-box input[type=file] { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
        .upload-box.has-file { border-color: var(--green); background: linear-gradient(135deg, #e8f5ef 0%, #d4ede2 100%); border-style: solid; }
        .upload-box .upload-icon { width: 48px; height: 48px; background: linear-gradient(135deg, var(--green), var(--green-light)); border-radius: 14px; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px; color: #fff; font-size: 1.2rem; box-shadow: 0 4px 12px rgba(17,153,142,0.2); }
        .upload-box .upload-text { font-size: 0.82rem; color: #64748b; }
        .upload-box .upload-text strong { color: var(--green); }
        .upload-box .file-name { font-size: 0.75rem; color: var(--green); font-weight: 600; margin-top: 6px; }
        .upload-box .file-hint { font-size: 0.7rem; color: #94a3b8; margin-top: 4px; }

        /* ===== LOGO PREMIUM ===== */
        .logo-card { background: #fff; border-radius: 20px; border: 1px solid #eef2f6; box-shadow: 0 2px 12px rgba(0,0,0,0.03); overflow: hidden; transition: all 0.3s; }
        .logo-card:hover { box-shadow: 0 8px 30px rgba(0,0,0,0.06); }
        .logo-preview-frame { width: 160px; height: 160px; margin: 0 auto; border-radius: 20px; background: linear-gradient(135deg, #f8fdfa 0%, #eef9f3 100%); display: flex; align-items: center; justify-content: center; overflow: hidden; border: 1px solid #e8f0ec; position: relative; }
        .logo-preview-frame img { max-width: 85%; max-height: 85%; object-fit: contain; transition: transform 0.3s; }
        .logo-preview-frame img:hover { transform: scale(1.05); }
        .logo-preview-frame .logo-ph { color: #cbd5e1; font-size: 3.5rem; }
        .logo-preview-frame .logo-ph span { display: block; font-size: 0.72rem; color: #94a3b8; margin-top: 6px; font-weight: 500; }
        .logo-btn-upload { display: inline-flex; align-items: center; gap: 8px; padding: 10px 24px; border-radius: 12px; background: linear-gradient(135deg, #11998e, #38ef7d); color: #fff; font-size: 0.82rem; font-weight: 600; border: none; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 14px rgba(17,153,142,0.25); }
        .logo-btn-upload:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(17,153,142,0.35); color: #fff; }
        .logo-btn-upload input { display: none; }
        .logo-btn-remove { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; border-radius: 12px; background: #fef2f2; color: #dc2626; font-size: 0.82rem; font-weight: 600; border: 1.5px solid #fecaca; cursor: pointer; transition: all 0.3s; }
        .logo-btn-remove:hover { background: #fee2e2; border-color: #fca5a5; color: #b91c1c; }
        .logo-letterhead { background: linear-gradient(135deg, #f8fdfa 0%, #f1faf6 100%); border-radius: 16px; padding: 28px; border: 1px solid #e2f0e8; position: relative; overflow: hidden; }
        .logo-letterhead::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(90deg, #11998e, #38ef7d); }
        .logo-letterhead .lh-label { font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; margin-bottom: 14px; }
        .logo-letterhead .lh-row { display: flex; align-items: center; gap: 16px; }
        .logo-letterhead .lh-icon { width: 52px; height: 52px; border-radius: 14px; background: #fff; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
        .logo-letterhead .lh-icon img { max-width: 34px; max-height: 34px; object-fit: contain; }
        .logo-letterhead .lh-icon .lh-ph { color: #11998e; font-size: 1.3rem; }
        .logo-letterhead .lh-name { font-weight: 700; font-size: 0.88rem; color: #1e293b; }
        .logo-letterhead .lh-addr { font-size: 0.68rem; color: #94a3b8; margin-top: 2px; }

        .upload-wrap { position: relative; border: 2px dashed #d1d5db; border-radius: 14px; padding: 28px 20px; text-align: center; transition: all 0.3s; cursor: pointer; background: #fafdfb; }
        .upload-wrap:hover { border-color: #11998e; background: rgba(17,153,142,0.03); }
        .upload-wrap input[type=file] { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
        .upload-wrap.has-file { border-color: #11998e; background: rgba(17,153,142,0.04); }
        .upload-wrap .upload-icon { font-size: 2rem; color: #11998e; margin-bottom: 6px; }
        .upload-wrap .upload-text { font-size: 0.82rem; color: #64748b; }
        .upload-wrap .upload-text strong { color: #11998e; }

        /* ===== TABLE MISC ===== */
        .table-logo-thumb { width: 36px; height: 36px; border-radius: 10px; object-fit: cover; }
        .table-logo-placeholder { width: 36px; height: 36px; border-radius: 10px; background: rgba(17,153,142,0.08); display: flex; align-items: center; justify-content: center; color: #11998e; font-size: 0.85rem; }
        .link-pdf { display: inline-flex; align-items: center; gap: 5px; padding: 5px 12px; border-radius: 8px; background: rgba(239, 68, 68, 0.06); color: #dc2626; text-decoration: none; font-size: 0.8rem; font-weight: 500; transition: all 0.2s; }
        .link-pdf:hover { background: rgba(239, 68, 68, 0.15); color: #b91c1c; }

        /* ===== TIMELINE ===== */
        .timeline-dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; margin-right: 8px; }
        .timeline-dot.selesai { background: #38ef7d; }

        /* ===== SELECT2 ===== */
        .select2-container--default .select2-selection--multiple { border: 1.5px solid #e2e8f0 !important; border-radius: 12px !important; padding: 6px 12px !important; background: #fff !important; }
        .select2-container--default.select2-container--focus .select2-selection--multiple { border-color: #11998e !important; box-shadow: 0 0 0 4px rgba(17,153,142,0.1) !important; }
        .select2-container--default .select2-selection--multiple .select2-selection__choice { background: linear-gradient(135deg, #11998e, #38ef7d) !important; border: none !important; border-radius: 8px !important; padding: 4px 10px !important; color: #fff !important; font-size: 0.78rem !important; font-weight: 600 !important; }
        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove { color: rgba(255,255,255,0.7) !important; margin-right: 4px !important; }
        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover { color: #fff !important; background: transparent !important; }
        .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable { background: #11998e !important; }

        /* ===== FILE CURRENT ===== */
        .file-current { display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 8px; background: rgba(239,68,68,0.06); color: #dc2626; font-size: 0.8rem; margin-top: 8px; }

        /* ===== ICON BOX (Dashboard & Reusable) ===== */
        .icon-box { width: 52px; height: 52px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }
        .bg-soft-green { background-color: rgba(17, 153, 142, 0.1); color: #11998e; }

        /* ===== SHOW PAGE — PROFILE CARD ===== */
        .profile-card { background: rgba(255,255,255,0.85); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.9); border-radius: 20px; box-shadow: 0 8px 30px rgba(0,0,0,0.04); overflow: hidden; }
        .profile-header { background: linear-gradient(135deg, #11998e, #38ef7d); padding: 40px 32px; position: relative; overflow: hidden; }
        .profile-header::after { content: ''; position: absolute; inset: 0; background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.06'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E"); pointer-events: none; }
        .profile-avatar-icon { width: 80px; height: 80px; border-radius: 20px; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 2.2rem; color: #fff; backdrop-filter: blur(4px); flex-shrink: 0; }

        /* ===== SHOW PAGE — CARD STAT ===== */
        .card-stat { background: rgba(255,255,255,0.75); border-radius: 16px; padding: 20px; border: 1px solid rgba(255,255,255,0.9); transition: all 0.3s; }
        .card-stat:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.06); }

        /* ===== SHOW PAGE — INFO LABEL / VALUE ===== */
        .info-label { font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.6px; color: #94a3b8; font-weight: 600; display: flex; align-items: center; gap: 6px; }
        .info-label i { font-size: 0.6rem; width: 16px; text-align: center; flex-shrink: 0; }
        .info-value { font-size: 0.92rem; font-weight: 600; color: #1e293b; word-break: break-word; }

        /* ===== SHOW PAGE — BUTTON OUTLINE SOFT ===== */
        .btn-outline-soft { border: 1.5px solid #dc2626; border-radius: 12px; padding: 10px 24px; font-weight: 600; font-size: 0.88rem; color: #dc2626; transition: all 0.2s ease; background: transparent; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
        .btn-outline-soft:hover { background: #fef2f2; color: #b91c1c; border-color: #b91c1c; }

        /* ===== BADGE KERJASAMA (show page) ===== */
        .badge-kerjasama-detail { padding: 4px 14px; border-radius: 50px; font-weight: 600; font-size: 0.7rem; display: inline-block; }

        /* ===== BADGE STATUS — ALL VARIANTS ===== */
        .badge-status.proses { background: rgba(251, 191, 36, 0.12); color: #b8860b; }
        .badge-status.selesai { background: rgba(59, 130, 246, 0.12); color: #2563eb; }
        .badge-status.akan-berakhir { background: rgba(251, 191, 36, 0.15); color: #b8860b; }
        .badge-status.berakhir { background: rgba(239, 68, 68, 0.12); color: #dc2626; }
        .badge-status.dibatalkan { background: rgba(239, 68, 68, 0.08); color: #dc2626; }
        .badge-status.berlangsung { background: rgba(59, 130, 246, 0.1); color: #2563eb; }

        /* ===== STATS CARDS (Index Pages) ===== */
        .stats-card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid rgba(0,0,0,0.04);
            box-shadow: 0 2px 12px rgba(0,0,0,0.03);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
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
        .stats-card-body {
            padding: 26px 24px 16px;
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1;
        }
        .stats-card-footer {
            padding: 10px 24px;
            background: rgba(17, 153, 142, 0.03);
            border-top: 1px solid rgba(0,0,0,0.03);
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: auto;
        }
        .stats-icon { width: 52px; height: 52px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0; }
        .stats-number { font-size: 1.85rem; font-weight: 800; color: #0f172a; line-height: 1.1; letter-spacing: -0.03em; }
        .stats-label { font-size: 0.7rem; color: #64748b; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-top: 2px; }
        .stats-badge { font-size: 0.6rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: #11998e; display: inline-flex; align-items: center; gap: 5px; }
        .stats-badge i { font-size: 0.4rem; color: #38ef7d; }
        .stats-arrow { font-size: 0.6rem; color: #94a3b8; opacity: 0.4; transition: all 0.2s; }
        .stats-card:hover .stats-arrow { opacity: 1; transform: translateX(3px); color: #11998e; }



        /* ===== RESPONSIVE TABLE WRAPPER ===== */
        .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; touch-action: pan-x; width: 100%; max-width: 100%; }

/* ===== INPUT ICON WRAPPER (Create Forms) ===== */
.input-icon-wrap { position: relative; }
.input-icon-wrap .form-control,
.input-icon-wrap .form-select { padding-left: 40px !important; }
.input-icon-wrap .input-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 0.85rem; pointer-events: none; z-index: 3; transition: color 0.25s ease, transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1); width: 18px; text-align: center; display: flex; align-items: center; justify-content: center; height: auto; }
.input-icon-wrap:focus-within .input-icon { color: #11998e; transform: translateY(-50%) scale(1.2); }
.input-icon-wrap:focus-within .input-icon { color: #11998e; }

/* ===== SELECT DROPDOWN INDICATOR (right arrow) ===== */
.input-icon-wrap:has(select)::after { content: '\f0d7'; font-family: 'Font Awesome 6 Free'; font-weight: 900; position: absolute; right: 14px; top: 50%; transform: translateY(-50%) rotate(-180deg); color: #94a3b8; font-size: 0.75rem; pointer-events: none; z-index: 3; transition: color 0.25s ease, transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1); }
.input-icon-wrap:has(select):focus-within::after { color: #11998e; transform: translateY(-50%) rotate(0deg) scale(1.15); }
.input-icon-wrap:has(select) .form-select { padding-right: 36px !important; -webkit-appearance: none; -moz-appearance: none; appearance: none; background-image: none; }

/* ===== SATISFYING SELECT PRESS ANIMATION ===== */
.input-icon-wrap:has(select) .form-select { transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1); }
.input-icon-wrap:has(select):focus-within { animation: selectPop 0.4s cubic-bezier(0.34, 1.56, 0.64, 1); }
@keyframes selectPop { 0% { transform: scale(1); } 50% { transform: scale(1.015); } 100% { transform: scale(1); } }

        /* ===== INFO TIP BOX ===== */
        .info-tip { display: flex; align-items: flex-start; gap: 10px; padding: 12px 16px; background: linear-gradient(135deg, rgba(17,153,142,0.04), rgba(56,239,125,0.04)); border-radius: 12px; border-left: 3px solid #11998e; margin-top: 14px; }
        .info-tip i { color: #11998e; font-size: 0.82rem; flex-shrink: 0; line-height: 1.5; }
        .info-tip .info-tip-text { color: #475569; font-size: 0.78rem; line-height: 1.5; font-weight: 500; }
        .info-tip .info-tip-text strong { color: #11998e; }

        /* ===== STEP PROGRESS ===== */
        .form-steps { display: flex; align-items: center; gap: 6px; margin-bottom: 22px; flex-wrap: wrap; }
        .form-step { display: inline-flex; align-items: center; gap: 5px; padding: 5px 12px; border-radius: 20px; background: #f1f5f9; font-size: 0.68rem; font-weight: 700; color: #94a3b8; letter-spacing: 0.3px; text-transform: uppercase; }
        .form-step i { font-size: 0.55rem; }
        .form-step.active { background: rgba(17,153,142,0.1); color: #0e8278; }
        .form-step.done { background: rgba(56,239,125,0.15); color: #0e8278; }
        .form-step-line { width: 16px; height: 2px; background: #e2e8f0; border-radius: 2px; flex-shrink: 0; }

        /* ===== SECTION CARD ENHANCEMENT ===== */
        .section-card { position: relative; }
        .section-badge { font-size: 0.55rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; padding: 4px 12px; border-radius: 20px; background: rgba(17,153,142,0.06); color: #11998e; border: 1px solid rgba(17,153,142,0.1); white-space: nowrap; }

        /* ===== FOOTER ACTION GLOW ===== */
        .form-footer { padding-top: 12px; }
        .btn-save { position: relative; overflow: hidden; }
        .btn-save::after { content: ''; position: absolute; inset: 0; background: linear-gradient(135deg, transparent 40%, rgba(255,255,255,0.15) 100%); pointer-events: none; }
        .btn-save:hover::after { background: linear-gradient(135deg, transparent 20%, rgba(255,255,255,0.2) 100%); }
        .btn-cancel:hover { background: #b91c1c; border-color: #b91c1c; color: #fff; }

        /* ===== HAMBURGER TOGGLE ===== */
        .sidebar-toggle { display: none; width: 38px; height: 38px; border-radius: 10px; background: rgba(17,153,142,0.08); border: none; color: #11998e; font-size: 1.1rem; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; flex-shrink: 0; }
        .sidebar-toggle:hover { background: rgba(17,153,142,0.15); }


        /* ===== RESPONSIVE (Mobile) ===== */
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
            .tap-overlay { z-index: 1049; }
            .tap-overlay.active { display: block !important; background: rgba(0,0,0,0.4); backdrop-filter: blur(2px); }
            .main-content { margin-left: 0; padding: 15px; }
            .top-navbar { padding: 12px 16px; margin-bottom: 18px; border-radius: 14px; }
            .hero-banner { padding: 24px 20px !important; border-radius: 18px !important; flex-direction: column !important; align-items: flex-start !important; gap: 12px !important; }
            .hero-banner h2 { font-size: 1.2rem !important; }
            .hero-banner p { font-size: 0.78rem !important; }
            .hero-banner .hero-icon { width: 48px !important; height: 48px !important; font-size: 1.2rem !important; }
            .section-card { padding: 18px 16px !important; }
            .section-card .section-badge { top: 8px; right: 8px; font-size: 0.48rem; padding: 2px 8px; }
            .form-footer { flex-direction: column; gap: 8px; }
            .form-footer .btn-save, .form-footer .btn-cancel { width: 100%; justify-content: center; }
            .stats-number { font-size: 1.4rem !important; }
            .stats-icon { width: 42px !important; height: 42px !important; font-size: 1.1rem !important; }
            .table-glass { padding: 12px !important; border-radius: 14px !important; }
            .table thead th { font-size: 0.65rem; padding: 10px 8px !important; white-space: nowrap; }
            .table tbody td { padding: 10px 8px !important; font-size: 0.78rem; white-space: nowrap; }
            .table th:last-child, .table td:last-child { position: sticky; right: 0; background: inherit; }
            .search-box { min-width: 160px; font-size: 0.78rem; padding: 7px 12px 7px 32px; }
            .search-wrap i { left: 10px; font-size: 0.75rem; }
            .btn-gradient { padding: 8px 16px; font-size: 0.78rem; }
            .badge-status { padding: 4px 10px; font-size: 0.65rem; }
            .form-steps { gap: 4px; }
            .form-step { font-size: 0.6rem; padding: 4px 8px; }
            .form-step-line { width: 10px; }
            .info-tip { padding: 10px 12px; }
            .info-tip .info-tip-text { font-size: 0.72rem; }
            .upload-box { padding: 16px 12px !important; }
            .upload-box .upload-icon { width: 36px; height: 36px; font-size: 0.9rem; }
            .create-page::before, .create-page::after { display: none; }
        }

        @media (max-width: 575.98px) {
            .main-content { padding: 10px; }
            button, .btn, .btn-icon-action { min-height: 44px; min-width: 44px; }
            .top-navbar { padding: 10px 12px; }
            .top-navbar h5 { font-size: 0.9rem !important; }
            .sidebar { width: 260px; }
            .stats-card-body { padding: 18px 16px 12px !important; }
            .stats-card-footer { padding: 8px 16px !important; }
            .stats-number { font-size: 1.2rem !important; }
            .stats-icon { width: 36px !important; height: 36px !important; font-size: 0.95rem !important; }
            .row.g-3 > [class*="col-"] { padding-inline: 6px; }
            .row.g-3 { margin-inline: -6px; }
            .hero-banner { padding: 18px 16px !important; }
            .hero-banner h2 { font-size: 1rem !important; }
            .hero-badge { font-size: 0.58rem !important; padding: 3px 10px !important; }
            .form-label { font-size: 0.72rem; }
            .form-control, .form-select { font-size: 0.8rem; padding: 9px 12px; }
            .input-icon-wrap .form-control,
            .input-icon-wrap .form-select { padding-left: 34px !important; }
            .input-icon-wrap .input-icon { font-size: 0.75rem; left: 10px; }
            .table-glass { padding: 8px !important; }
            .table thead th { font-size: 0.58rem; padding: 8px 6px !important; }
            .table tbody td { font-size: 0.72rem; padding: 8px 6px !important; }
            .btn-icon-action { width: 44px; height: 44px; min-width: 44px; min-height: 44px; font-size: 0.9rem; border-radius: 10px; }
            .btn-pdf { padding: 6px 12px; font-size: 0.72rem; border-radius: 10px; }
            .action-group { gap: 2px; }
            .badge-status { font-size: 0.58rem; padding: 3px 8px; }
            .section-card { padding: 14px 12px !important; border-radius: 14px !important; }
            .section-header { gap: 10px !important; }
            .section-header .step-num { width: 26px; height: 26px; font-size: 0.65rem; }
            .section-header h6 { font-size: 0.82rem; }
            .search-box { min-width: 120px; font-size: 0.72rem; padding: 6px 10px 6px 28px; }
            .btn-gradient { padding: 6px 12px; font-size: 0.72rem; border-radius: 10px; }
            .btn-gradient i { margin-right: 4px; }
            .hero-icon { width: 40px !important; height: 40px !important; font-size: 1rem !important; }
            .toast-container { top: 10px; right: 10px; max-width: 90vw; }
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
            <small style="font-size: 0.55rem; opacity: 0.5; font-weight: 500; letter-spacing: 0.5px;">TERSAMBUNG</small>
            <span style="width: 5px; height: 5px; border-radius: 50%; background: #38ef7d; animation: pulse-dot 1.5s ease-in-out infinite 0.3s;"></span>
        </div>
    </div>

    <ul class="sidebar-menu">
        <li class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}"><i class="fa-solid fa-layer-group"></i> Beranda</a>
        </li>
        <div class="sidebar-label">Master Data</div>
        <li class="sidebar-item {{ request()->routeIs('dudi.*') ? 'active' : '' }}">
            <a href="{{ route('dudi.index') }}"><i class="fa-solid fa-city"></i> Data Mitra DUDI</a>
        </li>
        <li class="sidebar-item {{ request()->routeIs('mou.*') ? 'active' : '' }}">
            <a href="{{ route('mou.index') }}"><i class="fa-solid fa-file-signature"></i> Data MoU</a>
        </li>
        <li class="sidebar-item {{ request()->routeIs('akun-login-mitra.*') ? 'active' : '' }}">
            <a href="{{ route('akun-login-mitra.index') }}"><i class="fa-solid fa-key"></i> Akun Login Mitra</a>
        </li>
        <li class="sidebar-item {{ request()->routeIs('kategori-kerjasama.*') ? 'active' : '' }}">
            <a href="{{ route('kategori-kerjasama.index') }}"><i class="fa-solid fa-tags"></i> Kategori Kerja Sama</a>
        </li>
        <li class="sidebar-item {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
            <a href="{{ route('admin.siswa.index') }}"><i class="fa-solid fa-users"></i> Data Siswa</a>
        </li>
        <div class="sidebar-label">Akademik</div>
        <li class="sidebar-item {{ request()->routeIs('kurikulum.*') ? 'active' : '' }}">
            <a href="{{ route('kurikulum.index') }}"><i class="fa-solid fa-book"></i> Penyelarasan Kurikulum</a>
        </li>
        <li class="sidebar-item {{ request()->routeIs('pembelajaran.*') ? 'active' : '' }}">
            <a href="{{ route('pembelajaran.index') }}"><i class="fa-solid fa-chalkboard-user"></i> Pelaksanaan Pembelajaran</a>
        </li>
        <div class="sidebar-label">PKL & Laporan</div>
        <li class="sidebar-item {{ request()->routeIs('pkl.*') ? 'active' : '' }}">
            <a href="{{ route('pkl.index') }}"><i class="fa-solid fa-user-graduate"></i> Penempatan PKL</a>
        </li>
        <li class="sidebar-item {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            <a href="{{ route('laporan.index') }}"><i class="fa-solid fa-chart-line"></i> Cetak Laporan</a>
        </li>
        <div class="sidebar-label">Monitoring</div>
        <li class="sidebar-item {{ request()->routeIs('agenda-kegiatan.*') ? 'active' : '' }}">
            <a href="{{ route('agenda-kegiatan.index') }}"><i class="fa-solid fa-calendar-check"></i> Agenda Kegiatan</a>
        </li>
        <li class="sidebar-item {{ request()->routeIs('serapan-lulusan.*') ? 'active' : '' }}">
            <a href="{{ route('serapan-lulusan.index') }}"><i class="fa-solid fa-user-graduate"></i> Serapan Lulusan</a>
        </li>
        <div class="sidebar-label">Beasiswa</div>
        <li class="sidebar-item {{ request()->routeIs('beasiswa.*') ? 'active' : '' }}">
            <a href="{{ route('beasiswa.index') }}"><i class="fa-solid fa-graduation-cap"></i> Manajemen Beasiswa</a>
        </li>
        <div class="sidebar-label">Sistem</div>
        <li class="sidebar-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <a href="{{ route('settings.index') }}"><i class="fa-solid fa-gear"></i> Pengaturan</a>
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

<div class="tap-overlay" id="tapOverlay"></div>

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
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2800,
        timerProgressBar: true,
        background: 'rgba(255,255,255,0.96)',
        color: '#0f172a',
        iconColor: '#11998e',
        customClass: {
            popup: 'animated-popup-success'
        },
        didOpen: (toast) => {
            toast.style.animation = 'slideInRight 0.45s cubic-bezier(0.16, 1, 0.3, 1) forwards';
            const timer = toast.querySelector('.swal2-timer-progress-bar');
            if (timer) {
                timer.style.background = 'linear-gradient(90deg, #11998e, #38ef7d)';
                timer.style.height = '3px';
            }
            const icon = toast.querySelector('.swal2-success-ring');
            if (icon) {
                icon.style.animation = 'none';
                icon.style.borderColor = '#11998e';
            }
            launchConfetti();
        },
        willClose: (toast) => {
            toast.style.animation = 'fadeOutRight 0.3s ease forwards';
        }
    });
    Toast.fire({
        icon: 'success',
        title: msg,
    });

    function launchConfetti() {
        const canvas = document.createElement('canvas');
        Object.assign(canvas.style, {
            position: 'fixed', top: '0', left: '0',
            width: '100%', height: '100%',
            pointerEvents: 'none', zIndex: '99999'
        });
        document.body.appendChild(canvas);
        const ctx = canvas.getContext('2d');
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;

        const COLORS = ['#11998e','#38ef7d','#f59e0b','#3b82f6','#ec4899','#8b5cf6','#14b8a6','#f97316'];
        const particles = [];
        const TOTAL = 140;
        const GRAVITY = 0.055;

        for (let i = 0; i < TOTAL; i++) {
            const isCircle = Math.random() > 0.55;
            const size = isCircle ? Math.random() * 4 + 3 : Math.random() * 7 + 3;
            particles.push({
                x: Math.random() * canvas.width * 1.4 - canvas.width * 0.2,
                y: Math.random() * -canvas.height * 0.6 - 30,
                w: isCircle ? size : size * 0.8,
                h: isCircle ? size : size * 0.5,
                vx: (Math.random() - 0.5) * 5,
                vy: -Math.random() * 4 - 1.5,
                rot: Math.random() * 360,
                rv: (Math.random() - 0.5) * 10,
                color: COLORS[Math.floor(Math.random() * COLORS.length)],
                opacity: 0.9 + Math.random() * 0.1,
                isCircle: isCircle,
                sway: Math.random() * 0.6 + 0.1
            });
        }

        let frame = 0;
        const MAX_FRAMES = 130;

        function animate() {
            if (frame >= MAX_FRAMES) {
                canvas.remove();
                return;
            }
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            const fadeStart = MAX_FRAMES - 35;
            const globalAlpha = frame > fadeStart
                ? Math.max(0, 1 - (frame - fadeStart) / 35)
                : 1;

            for (const p of particles) {
                p.vy += GRAVITY;
                p.vx += Math.sin(frame * 0.025 + p.sway * 20) * 0.025;
                p.x += p.vx;
                p.y += p.vy;
                p.rot += p.rv;

                let alpha = globalAlpha;
                if (p.y > canvas.height * 0.75) {
                    alpha *= Math.max(0, 1 - (p.y - canvas.height * 0.75) / (canvas.height * 0.25));
                }
                if (p.x < -20 || p.x > canvas.width + 20) alpha *= 0.3;

                ctx.save();
                ctx.translate(p.x, p.y);
                ctx.rotate(p.rot * Math.PI / 180);
                ctx.globalAlpha = alpha;
                ctx.fillStyle = p.color;

                if (p.isCircle) {
                    ctx.beginPath();
                    ctx.arc(0, 0, p.w / 2, 0, Math.PI * 2);
                    ctx.fill();
                } else {
                    const r = 1.5;
                    const hw = p.w / 2, hh = p.h / 2;
                    ctx.beginPath();
                    ctx.moveTo(-hw + r, -hh);
                    ctx.lineTo(hw - r, -hh);
                    ctx.quadraticCurveTo(hw, -hh, hw, -hh + r);
                    ctx.lineTo(hw, hh - r);
                    ctx.quadraticCurveTo(hw, hh, hw - r, hh);
                    ctx.lineTo(-hw + r, hh);
                    ctx.quadraticCurveTo(-hw, hh, -hw, hh - r);
                    ctx.lineTo(-hw, -hh + r);
                    ctx.quadraticCurveTo(-hw, -hh, -hw + r, -hh);
                    ctx.closePath();
                    ctx.fill();
                }
                ctx.restore();
            }
            frame++;
            requestAnimationFrame(animate);
        }
        animate();
    }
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
            function openSidebar() { sidebar.classList.add('open'); overlay.classList.add('active'); document.body.style.overflow = 'hidden'; }
            function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('active'); document.body.style.overflow = ''; }
            toggle.addEventListener('click', function(e) { e.stopPropagation(); sidebar.classList.contains('open') ? closeSidebar() : openSidebar(); });
            overlay.addEventListener('click', closeSidebar);
            document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeSidebar(); });
            const sidebarLinks = sidebar.querySelectorAll('a');
            sidebarLinks.forEach(function(link) { link.addEventListener('click', function() { if (window.innerWidth < 992) setTimeout(closeSidebar, 200); }); });
        }

        // ===== ANIMATED STATS COUNTER =====
        document.querySelectorAll('.stats-number, .stat-card-number').forEach(el => {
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

        // ===== STAGGER FADE-IN ON CARDS =====
        (function() {
            const sel = '.stats-card, .stat-card, .stat-card-dark';
            const cards = document.querySelectorAll(sel);
            if (!cards.length) return;
            const all = Array.from(cards);
            function apply(index, el) {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                requestAnimationFrame(() => {
                    setTimeout(() => {
                        el.style.opacity = '1';
                        el.style.transform = 'translateY(0)';
                    }, index * 80);
                });
            }
            const io = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const idx = all.indexOf(entry.target);
                        apply(idx, entry.target);
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.08 });
            cards.forEach(el => io.observe(el));
        })();

        // ===== SCROLL TO TOP =====
        const scrollBtn = document.getElementById('scrollToTop');
        if (scrollBtn) {
            window.addEventListener('scroll', () => {
                scrollBtn.classList.toggle('visible', window.scrollY > 300);
            }, { passive: true });
            scrollBtn.addEventListener('click', () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        // ===== LIVE CLOCK =====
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
<button class="scroll-to-top" id="scrollToTop" aria-label="Scroll to top">
    <i class="fa fa-chevron-up"></i>
</button>
@stack('scripts')
</body>
</html>