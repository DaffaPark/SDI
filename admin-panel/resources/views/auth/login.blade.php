<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — SDI RS Islam Banjarmasin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            height: 100%;
            font-family: 'DM Sans', sans-serif;
            background-color: #0a3d2e;
        }

        /* =================== HALAMAN =================== */
        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            position: relative;
            overflow: hidden;

            /*
             * BACKGROUND FOTO:
             * Letakkan file di: public/images/bg-rsi.webp
             * Format WebP direkomendasikan (25-35% lebih kecil dari JPG).
             * Ganti url() di bawah dengan path foto Anda.
             */
            background-image:url('/images/bg-rsi.webp'); /* <-- ganti path foto Anda di sini */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        /* Orb dekoratif */
        .orb-1 {
            position: absolute; width: 380px; height: 380px;
            background: radial-gradient(circle, rgba(212,175,55,0.20) 0%, transparent 70%);
            top: -90px; right: -90px; border-radius: 50%;
            pointer-events: none;
        }
        .orb-2 {
            position: absolute; width: 280px; height: 280px;
            background: radial-gradient(circle, rgba(255,255,255,0.07) 0%, transparent 70%);
            bottom: -80px; left: -60px; border-radius: 50%;
            pointer-events: none;
        }

        /* =================== KARTU LOGIN =================== */
        .login-card {
            position: relative; z-index: 2;
            background: rgba(255, 255, 255, 0.97);
            border-radius: 22px;
            padding: 48px 44px 40px;
            width: 420px;
            max-width: 100%;
            box-shadow:
                0 4px 6px rgba(0,0,0,0.07),
                0 24px 64px rgba(0,0,0,0.32);
            animation: slideUp 0.4s ease;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* =================== LOGO AREA =================== */
        .logo-area {
            display: flex; flex-direction: column; align-items: center;
            gap: 10px; margin-bottom: 34px;
        }

        .logo-icon svg { width: 38px; height: 38px; }
        .gold-bar {
            width: 52px; height: 2px;
            background: linear-gradient(90deg, #c9a227, #e8c547, #c9a227);
            border-radius: 2px;
        }
        .rs-name {
            font-family: 'Playfair Display', serif;
            font-size: 20px; font-weight: 600;
            color: #0a3d2e; text-align: center; line-height: 1.35;
        }
        .rs-sub {
            font-size: 11px; color: #7a9e8e; text-align: center;
            letter-spacing: 0.09em; text-transform: uppercase; font-weight: 500;
        }

        /* =================== ALERT ERROR =================== */
        .alert-error {
            display: flex; align-items: flex-start; gap: 10px;
            background: #fff2f2; border: 1px solid #f5c6c6;
            border-radius: 10px; padding: 12px 14px;
            font-size: 13px; color: #8b1a1a;
            margin-bottom: 22px; line-height: 1.5;
        }
        .alert-error svg { flex-shrink: 0; margin-top: 1px; }

        /* =================== FORM =================== */
        .form-group {
            position: relative;
            margin-bottom: 16px;
        }
        .form-label {
            display: block; font-size: 12px; font-weight: 500;
            color: #2d5c45; margin-bottom: 7px; letter-spacing: 0.03em;
        }
        .input-icon {
            position: absolute; left: 13px; bottom: 12px;
            width: 16px; height: 16px; opacity: 0.45; pointer-events: none;
        }
        .form-input {
            width: 100%;
            padding: 11px 14px 11px 40px;
            border-radius: 10px;
            border: 1.5px solid #c8ddd5;
            font-size: 14px; font-family: 'DM Sans', sans-serif;
            color: #1a3d2e; background: #f4faf7;
            outline: none;
            transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
        }
        .form-input:focus {
            border-color: #1a7a58; background: #fff;
            box-shadow: 0 0 0 3px rgba(26, 122, 88, 0.12);
        }
        .form-input.is-invalid {
            border-color: #c0392b; background: #fff8f7;
        }
        .form-input.is-invalid:focus {
            box-shadow: 0 0 0 3px rgba(192, 57, 43, 0.12);
        }

        .forgot-link {
            display: block; text-align: right;
            font-size: 12px; color: #c9a227;
            margin-bottom: 22px; font-weight: 500;
            text-decoration: none;
        }
        .forgot-link:hover { text-decoration: underline; }

        /* =================== TOMBOL LOGIN =================== */
        .btn-login {
            width: 100%; padding: 13px;
            background: linear-gradient(135deg, #0a3d2e 0%, #1a7a58 100%);
            color: #fff; border: none; border-radius: 12px;
            font-size: 15px; font-weight: 500;
            font-family: 'DM Sans', sans-serif;
            letter-spacing: 0.05em; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 10px;
            transition: opacity 0.2s, transform 0.1s;
        }
        .btn-login:hover { opacity: 0.90; }
        .btn-login:active { transform: scale(0.99); }
        .btn-login:disabled { opacity: 0.65; cursor: not-allowed; }
        .btn-login .dot {
            width: 6px; height: 6px; border-radius: 50%;
            background: #e8c547; flex-shrink: 0;
        }

        /* Spinner loading */
        .btn-login .spinner {
            width: 16px; height: 16px; display: none;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: #fff; border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* =================== FOOTER =================== */
        .divider {
            display: flex; align-items: center; gap: 12px; margin: 22px 0 0;
        }
        .divider span { height: 1px; flex: 1; background: #ddeae4; }
        .divider p { font-size: 11px; color: #9ab8ad; margin: 0; white-space: nowrap; }

        .footer-note {
            text-align: center; margin-top: 18px;
            font-size: 11px; color: #9ab8ad; line-height: 1.7;
        }
        .footer-note strong { color: #c9a227; font-weight: 500; }

        /* =================== RESPONSIVE =================== */
        @media (max-width: 480px) {
            .login-card { padding: 36px 28px 30px; }
            .rs-name { font-size: 18px; }
        }
    </style>
</head>
<body>

<div class="login-page">
    <div class="orb-1"></div>
    <div class="orb-2"></div>

    <div class="login-card">

        {{-- Logo & Nama Rumah Sakit --}}
        <div class="logo-area">
            <div class="logo-icon">
                <img
                    src="{{ asset('images/logo.svg') }}"
                    alt="Logo"
                    width="80"
                    height="80"
                >
            </div>
            <div class="gold-bar"></div>
            <p class="rs-name">Rumah Sakit Islam<br>Banjarmasin</p>
            <p class="rs-sub">Sistem Informasi Kepegawaian</p>
        </div>

        {{-- Pesan Error --}}
        @if ($errors->any())
            <div class="alert-error">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <circle cx="8" cy="8" r="7" stroke="#c0392b" stroke-width="1.5"/>
                    <path d="M8 5v3.5M8 11h.01" stroke="#c0392b" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
                <div>
                    @foreach ($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="alert-error">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <circle cx="8" cy="8" r="7" stroke="#c0392b" stroke-width="1.5"/>
                    <path d="M8 5v3.5M8 11h.01" stroke="#c0392b" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        {{-- Form Login --}}
        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf

            {{-- Username / NIP --}}
            <div class="form-group">
                <label class="form-label" for="username">Username / NIP</label>
                <svg class="input-icon" viewBox="0 0 16 16" fill="none">
                    <path d="M8 1a3.5 3.5 0 100 7A3.5 3.5 0 008 1zM2 14c0-2.5 2.686-4 6-4s6 1.5 6 4"
                          stroke="#0a3d2e" stroke-width="1.3" stroke-linecap="round"/>
                </svg>
                <input
                    id="username"
                    name="username"
                    type="text"
                    class="form-input @error('username') is-invalid @enderror"
                    placeholder="Masukkan username"
                    value="{{ old('username') }}"
                    autocomplete="username"
                    autofocus
                    required
                />
            </div>

            {{-- Kata Sandi --}}
            <div class="form-group">
                <label class="form-label" for="password">Kata Sandi</label>
                <svg class="input-icon" viewBox="0 0 16 16" fill="none">
                    <rect x="3" y="7" width="10" height="8" rx="1.5"
                          stroke="#0a3d2e" stroke-width="1.3"/>
                    <path d="M5.5 7V5a2.5 2.5 0 015 0v2"
                          stroke="#0a3d2e" stroke-width="1.3" stroke-linecap="round"/>
                </svg>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="form-input @error('password') is-invalid @enderror"
                    placeholder="Masukkan kata sandi"
                    autocomplete="current-password"
                    required
                />
            </div>

            {{-- #Lupa Kata Sandi
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="forgot-link">
                    Lupa kata sandi?
                </a>
            @else
                <a href="#" class="forgot-link">Lupa kata sandi?</a>
            @endif --}}

            {{-- Tombol Login --}}
            <button type="submit" class="btn-login" id="btnLogin">
                <span class="dot" id="dotL"></span>
                <span class="spinner" id="spinner"></span>
                <span id="btnText">Masuk ke Sistem</span>
                <span class="dot" id="dotR"></span>
            </button>

        </form>

        <div class="divider">
            <span></span>
            <p>Admin SDI &copy; {{ date('Y') }}</p>
            <span></span>
        </div>

        <div class="footer-note">
            Hanya untuk <strong>pengguna terdaftar</strong>.<br>
            Hubungi bagian IT jika mengalami kendala akses.
        </div>

    </div>
</div>

<script>
    // Spinner saat submit
    document.getElementById('loginForm').addEventListener('submit', function() {
        var btn     = document.getElementById('btnLogin');
        var spinner = document.getElementById('spinner');
        var text    = document.getElementById('btnText');
        var dotL    = document.getElementById('dotL');
        var dotR    = document.getElementById('dotR');

        btn.disabled    = true;
        spinner.style.display = 'block';
        text.textContent = 'Memproses...';
        dotL.style.display = 'none';
        dotR.style.display = 'none';
    });
</script>

</body>
</html>
