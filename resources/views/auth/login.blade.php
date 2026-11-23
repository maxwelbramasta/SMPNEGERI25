<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — SIP Inventaris SMP Negeri 025 Jambi</title>

    <!-- Favicon Logo SMP 25 -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-smp.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --shell-bg-start: #0b1126;
            --shell-bg-end: #162454;
            --canvas-bg: linear-gradient(145deg, rgba(235, 241, 252, 0.94) 0%, rgba(246, 249, 255, 0.97) 100%);
            --canvas-border: rgba(255, 255, 255, 0.85);
            --card-text: #0f172a;
            --card-muted: #526077;
            --input-bg: rgba(255, 255, 255, 0.92);
            --input-border: rgba(15, 23, 42, 0.12);
        }

        [data-bs-theme="dark"] {
            --shell-bg-start: #070b19;
            --shell-bg-end: #0f193b;
            --canvas-bg: linear-gradient(145deg, rgba(20, 29, 56, 0.92) 0%, rgba(15, 22, 44, 0.96) 100%);
            --canvas-border: rgba(255, 255, 255, 0.12);
            --card-text: #f1f5f9;
            --card-muted: #94a3b8;
            --input-bg: rgba(13, 19, 38, 0.85);
            --input-border: rgba(255, 255, 255, 0.12);
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: radial-gradient(circle at 80% 18%, #1e357c 0%, var(--shell-bg-end) 44%, var(--shell-bg-start) 100%);
            background-attachment: fixed;
            min-height: 100vh;
            color: var(--card-text);
        }

        @keyframes v20FadeUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-card {
            background: var(--canvas-bg);
            border: 1px solid var(--canvas-border);
            border-radius: 1.65rem;
            backdrop-filter: blur(24px) saturate(160%);
            -webkit-backdrop-filter: blur(24px) saturate(160%);
            box-shadow: 0 28px 65px rgba(4, 9, 26, 0.45);
            color: var(--card-text);
            animation: v20FadeUp 460ms cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .login-subtitle {
            color: var(--card-muted);
        }

        .login-input {
            background-color: var(--input-bg);
            border: 1px solid var(--input-border);
            color: var(--card-text);
            border-radius: 0.85rem;
            transition: border-color 180ms ease, box-shadow 180ms ease, background-color 180ms ease;
        }

        .login-input:focus {
            background-color: var(--input-bg);
            border-color: #3b82f6;
            color: var(--card-text);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.20);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 2.75rem;
        }

        .password-toggle-btn {
            position: absolute;
            top: 50%;
            right: 0.75rem;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--card-muted);
            padding: 0.25rem;
            line-height: 1;
            z-index: 5;
            transition: color 160ms ease;
        }

        .password-toggle-btn:hover {
            color: #3b82f6;
        }

        .btn-v20-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            border: none;
            color: #ffffff;
            border-radius: 0.85rem;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.32);
            transition: transform 200ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 200ms ease;
        }

        .btn-v20-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(37, 99, 235, 0.42);
            color: #ffffff;
        }

        .theme-pill-btn {
            border-radius: 999px;
            border: 1px solid var(--input-border);
            background-color: var(--input-bg);
            color: var(--card-text);
            transition: transform 180ms ease;
        }

        .theme-pill-btn:hover {
            transform: translateY(-1px);
        }
    </style>
    <script>
        document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('sip_smpn25_bs_theme') || 'light');
    </script>
</head>
<body class="d-flex align-items-center justify-content-center p-3">
<div class="w-100" style="max-width: 445px;">
    <div class="card login-card p-4 p-sm-5">
        <div class="d-flex align-items-center justify-content-between gap-2 mb-4">
            <div class="d-flex align-items-center gap-3 min-w-0">
                <!-- Logo SMP Negeri 25 Jambi -->
                <div class="rounded-4 d-flex align-items-center justify-content-center flex-shrink-0 overflow-hidden bg-white p-1 shadow-sm" style="width: 48px; height: 48px;">
                    <img src="{{ asset('images/logo-smp.png') }}" alt="Logo SMP Negeri 25 Jambi" class="w-100 h-100" style="object-fit: contain;">
                </div>
                <div class="min-w-0">
                    {{-- <h1 class="h5 fw-bold mb-0 text-truncate">SIP Inventaris</h1> --}}
                    <div class="h5 fw-bold mb-0 text-truncate">SMP Negeri 25 Jambi</div>
                </div>
            </div>
            <button type="button" id="loginThemeBtn" class="btn btn-sm theme-pill-btn px-2.5 py-1.5 flex-shrink-0" aria-label="Ganti Tema" title="Ganti Tema">
                <i class="bi bi-sun-fill text-warning"></i>
            </button>
        </div>

        {{-- <p class="small login-subtitle mb-4">
            Sistem Informasi Pengelolaan Kartu Inventaris Barang (KIB A–F) Standar Dinas Pendidikan Kota Jambi.
        </p> --}}

        @if($errors->any())
            <div class="alert alert-danger border-0 rounded-4 small py-2 mb-3">
                <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="d-flex flex-column gap-3">
            @csrf
            <div>
                <label for="email" class="form-label small fw-semibold">Email Akun</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus class="form-control login-input py-2" placeholder="operator@gmail.com">
            </div>
            <div>
                <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password" required class="form-control login-input py-2" placeholder="••••••••">
                    <button type="button" id="togglePasswordBtn" class="password-toggle-btn" aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi">
                        <i class="bi bi-eye" id="togglePasswordIcon"></i>
                    </button>
                </div>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small login-subtitle" for="remember">Ingat sesi saya</label>
            </div>
            <button type="submit" class="btn btn-v20-primary py-2.5 fw-semibold mt-1">
                Masuk ke Sistem
            </button>
        </form>
    </div>
</div>

<script>
    const themeBtn = document.getElementById('loginThemeBtn');
    const html = document.documentElement;

    function syncLoginIcon(theme) {
        themeBtn.innerHTML = theme === 'dark'
            ? '<i class="bi bi-moon-stars-fill text-info"></i>'
            : '<i class="bi bi-sun-fill text-warning"></i>';
    }

    syncLoginIcon(html.getAttribute('data-bs-theme') || 'light');

    themeBtn.addEventListener('click', function () {
        const next = html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-bs-theme', next);
        localStorage.setItem('sip_smpn25_bs_theme', next);
        syncLoginIcon(next);
    });

    const passwordInput = document.getElementById('password');
    const togglePasswordBtn = document.getElementById('togglePasswordBtn');
    const togglePasswordIcon = document.getElementById('togglePasswordIcon');

    togglePasswordBtn.addEventListener('click', function () {
        const isHidden = passwordInput.type === 'password';
        passwordInput.type = isHidden ? 'text' : 'password';
        togglePasswordIcon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
        togglePasswordBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        togglePasswordBtn.setAttribute('title', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
</script>
</body>
</html>