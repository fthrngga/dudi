<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>419 — Halaman Kedaluwarsa</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
            background: #0f2e24;
            position: relative;
            overflow: hidden;
        }
        .bg-canvas {
            position: fixed; inset: 0; pointer-events: none; z-index: 0;
            background: radial-gradient(ellipse 80% 60% at 20% 80%, rgba(17,153,142,0.15) 0%, transparent 70%),
                        radial-gradient(ellipse 70% 50% at 80% 20%, rgba(56,239,125,0.08) 0%, transparent 70%),
                        linear-gradient(170deg, #0a3628 0%, #0f2e24 40%, #143d2f 70%, #0d4f3a 100%);
        }
        .wrap {
            position: relative; z-index: 1;
            width: 100%; max-width: 420px; padding: 20px;
            animation: fadeUp 0.6s ease-out;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .card {
            background: rgba(255,255,255,0.94);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 48px 36px 40px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02), 0 12px 40px rgba(0,0,0,0.06);
            border: 1px solid rgba(255,255,255,0.5);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .card::before {
            content: ''; position: absolute; top: 0; left: 36px; right: 36px;
            height: 2.5px;
            background: linear-gradient(90deg, transparent, #11998e, #38ef7d, transparent);
            border-radius: 0 0 3px 3px;
        }
        .icon-box {
            width: 80px; height: 80px; margin: 0 auto 20px;
            background: rgba(234,179,8,0.08);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            border: 1px solid rgba(234,179,8,0.1);
        }
        .icon-box i { font-size: 2rem; color: #eab308; }
        h1 { font-size: 2rem; font-weight: 800; color: #0f172a; margin-bottom: 4px; }
        h2 { font-size: 0.9rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px; }
        p { font-size: 0.85rem; color: #94a3b8; line-height: 1.6; margin-bottom: 24px; }
        .btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 12px 28px; background: #11998e; border: none; border-radius: 11px;
            font-size: 0.9rem; font-weight: 700; color: #fff; text-decoration: none;
            box-shadow: 0 4px 16px rgba(17,153,142,0.2);
            transition: all 0.3s ease;
        }
        .btn:hover { background: #0f8a7e; transform: translateY(-1px); color: #fff; }
    </style>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="bg-canvas"></div>
    <div class="wrap">
        <div class="card">
            <div class="icon-box"><i class="fa-solid fa-clock"></i></div>
            <h1>419</h1>
            <h2>Halaman Kedaluwarsa</h2>
            <p>Sesi login Anda telah berakhir. Halaman ini tidak bisa diproses karena token keamanan sudah tidak valid.<br>Silakan login kembali.</p>
            <a href="{{ route('login') }}" class="btn"><i class="fa-solid fa-arrow-right-to-bracket"></i> Login Ulang</a>
        </div>
    </div>
</body>
</html>