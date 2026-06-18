<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistem DUDI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
            background: #0f2e24;
            position: relative;
            overflow: hidden;
        }

        /* ——— Animated gradient background ——— */
        .bg-canvas {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            background:
                radial-gradient(ellipse 80% 60% at 20% 80%, rgba(17,153,142,0.15) 0%, transparent 70%),
                radial-gradient(ellipse 70% 50% at 80% 20%, rgba(56,239,125,0.08) 0%, transparent 70%),
                radial-gradient(ellipse 60% 40% at 50% 50%, rgba(10,54,40,0.3) 0%, transparent 70%),
                linear-gradient(170deg, #0a3628 0%, #0f2e24 40%, #143d2f 70%, #0d4f3a 100%);
        }

        /* ——— Ambient floating orbs ——— */
        .orb {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
            filter: blur(60px);
            opacity: 0.5;
        }
        .orb-1 {
            width: 500px; height: 500px;
            background: rgba(17,153,142,0.12);
            top: -150px; right: -100px;
            animation: orbFloat 12s ease-in-out infinite alternate;
        }
        .orb-2 {
            width: 400px; height: 400px;
            background: rgba(56,239,125,0.06);
            bottom: -120px; left: -80px;
            animation: orbFloat 10s ease-in-out infinite alternate-reverse;
        }
        .orb-3 {
            width: 300px; height: 300px;
            background: rgba(17,153,142,0.08);
            top: 40%; left: 60%;
            animation: orbFloat 14s ease-in-out infinite alternate;
        }

        @keyframes orbFloat {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(40px, -30px) scale(1.1); }
        }

        /* ——— Subtle grid overlay ——— */
        .bg-grid {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
            background-size: 50px 50px;
            pointer-events: none;
            z-index: 0;
        }

        /* ——— Decorative dots ——— */
        .bg-dots {
            position: fixed;
            inset: 0;
            background-image: radial-gradient(circle, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 20px 20px;
            pointer-events: none;
            z-index: 0;
        }

        /* ——— Main container ——— */
        .login-wrap {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 560px;
            padding: 20px;
            animation: fadeUp 0.8s ease-out;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ——— Glass card ——— */
        .glass-card {
            background: rgba(255,255,255,0.92);
            backdrop-filter: blur(24px) saturate(1.2);
            -webkit-backdrop-filter: blur(24px) saturate(1.2);
            border-radius: 24px;
            padding: 48px 42px 40px;
            box-shadow:
                0 4px 6px rgba(0,0,0,0.02),
                0 12px 40px rgba(0,0,0,0.06),
                0 24px 80px rgba(0,0,0,0.08);
            border: 1px solid rgba(255,255,255,0.5);
            position: relative;
            overflow: hidden;
        }

        /* ——— Decorative top bar on card ——— */
        .glass-card::before {
            content: '';
            position: absolute;
            top: 0; left: 36px; right: 36px;
            height: 2.5px;
            background: linear-gradient(90deg, transparent, #11998e, #38ef7d, transparent);
            border-radius: 0 0 3px 3px;
        }

        /* ——— Logo area ——— */
        .logo-area {
            text-align: center;
            margin-bottom: 32px;
        }
        .logo-area .logo-box {
            width: 76px;
            height: 76px;
            margin: 0 auto 14px;
            background: rgba(17,153,142,0.06);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 14px;
            border: 1px solid rgba(17,153,142,0.08);
            transition: transform 0.4s ease;
        }
        .logo-area .logo-box:hover {
            transform: scale(1.04);
        }
        .logo-area .logo-box img {
            max-width: 100%;
            max-height: 100%;
        }
        .logo-area .brand-name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 1.4rem;
            background: linear-gradient(135deg, #0a3628, #11998e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.03em;
            margin-bottom: 1px;
        }
        .logo-area .brand-sub {
            font-size: 0.72rem;
            color: #94a3b8;
            font-weight: 600;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            margin: 0;
        }
        .logo-area .brand-tagline {
            font-size: 0.78rem;
            color: #64748b;
            font-weight: 500;
            margin: 8px auto 0;
            max-width: 280px;
            line-height: 1.5;
        }

        /* ——— Form ——— */
        .f-group {
            margin-bottom: 16px;
        }
        .f-group label {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 5px;
            letter-spacing: -0.01em;
        }
        .f-group label i {
            color: #11998e;
            width: 14px;
            margin-right: 3px;
            font-size: 0.68rem;
        }
        .f-group .f-box {
            display: flex;
            align-items: center;
            background: #f8fafc;
            border: 1.5px solid #eef2f6;
            border-radius: 11px;
            transition: all 0.25s ease;
            overflow: hidden;
        }
        .f-group .f-box:focus-within {
            border-color: #11998e;
            box-shadow: 0 0 0 4px rgba(17,153,142,0.08);
            background: #fff;
        }
        .f-group .f-icon {
            padding-left: 13px;
            color: #94a3b8;
            font-size: 0.8rem;
            min-width: 32px;
        }
        .f-group input {
            flex: 1;
            border: none;
            background: transparent;
            padding: 10px 13px 10px 4px;
            font-size: 0.87rem;
            font-weight: 500;
            font-family: 'Inter', sans-serif;
            color: #0f172a;
            outline: none;
        }
        .f-group input::placeholder {
            color: #cbd5e1;
            font-weight: 400;
            font-size: 0.8rem;
        }
        .f-group .t-pass {
            padding-right: 13px;
            color: #94a3b8;
            cursor: pointer;
            font-size: 0.82rem;
            transition: color 0.2s;
            user-select: none;
        }
        .f-group .t-pass:hover {
            color: #11998e;
        }

        .form-check-label {
            font-size: 0.8rem;
            color: #64748b;
            font-weight: 500;
            cursor: pointer;
        }
        .form-check-input:checked {
            background-color: #11998e;
            border-color: #11998e;
        }
        .form-check-input {
            cursor: pointer;
            border-radius: 4px;
            border-color: #d1d9e6;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: #11998e;
            border: none;
            border-radius: 11px;
            font-size: 0.9rem;
            font-weight: 700;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #fff;
            box-shadow: 0 4px 16px rgba(17,153,142,0.2);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 4px;
        }
        .btn-login:hover {
            background: #0f8a7e;
            transform: translateY(-1px);
            box-shadow: 0 8px 28px rgba(17,153,142,0.3);
            color: #fff;
        }
        .btn-login:active {
            transform: translateY(0);
        }

        .card-foot {
            text-align: center;
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid #f1f5f9;
        }
        .card-foot small {
            font-size: 0.66rem;
            color: #94a3b8;
            font-weight: 500;
        }

        .alert-box {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 13px;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 500;
            margin-bottom: 16px;
            background: rgba(220,38,38,0.06);
            color: #dc2626;
            border: 1px solid rgba(220,38,38,0.1);
        }
        .alert-box i {
            font-size: 0.85rem;
            flex-shrink: 0;
        }

        /* ——— Decorative corner shapes ——— */
        .corner-deco {
            position: fixed;
            pointer-events: none;
            z-index: 0;
            opacity: 0.15;
        }
        .corner-deco-1 {
            border: 1px solid rgba(56,239,125,0.2);
            width: 180px; height: 180px;
            border-radius: 50%;
            bottom: 8%; right: 12%;
        }
        .corner-deco-2 {
            border: 1px solid rgba(56,239,125,0.15);
            width: 120px; height: 120px;
            border-radius: 50%;
            bottom: 12%; right: 18%;
        }

        @media (max-width: 480px) {
            .glass-card { padding: 36px 28px 32px; }
        }
    </style>
</head>
<body>

    <div class="bg-canvas"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    <div class="bg-grid"></div>
    <div class="bg-dots"></div>
    <div class="corner-deco corner-deco-1"></div>
    <div class="corner-deco corner-deco-2"></div>

    <div class="login-wrap">
        <div class="glass-card">

            <div class="logo-area">
                <div class="logo-box">
                    @if(file_exists(public_path('images/logo-smk.png')))
                    <img src="{{ asset('images/logo-smk.png') }}" alt="Logo SMK Muhammadiyah 2 Pekanbaru">
                    @endif
                </div>
                <div class="brand-name">Sistem DUDI</div>
                <div class="brand-sub">SMK Muhammadiyah 2 Pekanbaru</div>
                <div class="brand-tagline">Pendataan Mitra Dunia Usaha &amp; Dunia Industri</div>
            </div>

            <form action="{{ route('login') }}" method="POST">
                @csrf

                @if(session()->has('error'))
                <div class="alert-box">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ session('error') }}</span>
                </div>
                @elseif($errors->any())
                <div class="alert-box">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ $errors->first('login_error') }}</span>
                </div>
                @endif

                <div class="f-group">
                    <label><i class="fa-regular fa-address-card"></i> Email Admin / Kode DUDI</label>
                    <div class="f-box">
                        <span class="f-icon"><i class="fa-regular fa-user"></i></span>
                        <input type="text" name="login_input" placeholder="admin@sekolah.sch.id / DUDI-XXXX" required autocomplete="off" value="{{ old('login_input') }}">
                    </div>
                </div>

                <div class="f-group">
                    <label><i class="fa-solid fa-lock"></i> Password</label>
                    <div class="f-box">
                        <span class="f-icon"><i class="fa-solid fa-key"></i></span>
                        <input type="password" name="password" id="passwordInput" placeholder="&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;" required autocomplete="current-password">
                        <span class="t-pass" onclick="togglePassword()">
                            <i class="fa-regular fa-eye-slash" id="toggleIcon"></i>
                        </span>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center" style="margin: 4px 0 18px;">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i> Masuk Aplikasi
                </button>
            </form>

            <div class="card-foot">
                <small>&copy; {{ date('Y') }} SMK Muhammadiyah 2 Pekanbaru &mdash; SI-DUDI v2.0</small>
            </div>

        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('passwordInput');
            const icon = document.getElementById('toggleIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }
    </script>

</body>
</html>
