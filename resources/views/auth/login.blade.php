<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — SIP Inventaris SMP Negeri 25 Kota Jambi</title>

    <!-- Favicon Logo SMP 25 -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-smp.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, sans-serif;
            background: linear-gradient(135deg, #f5f5f7 0%, #e5ebf5 100%);
            min-height: 100vh;
        }
        [data-bs-theme="dark"] body {
            background: linear-gradient(135deg, #0b0d12 0%, #141a29 100%);
        }
        .login-card {
            border-radius: 1.5rem;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(15, 23, 42, 0.08);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.08);
        }
    </style>
    <script>
        document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('sip_smpn25_bs_theme') || 'light');
    </script>
</head>
<body class="d-flex align-items-center justify-content-center p-3">
<div class="w-100" style="max-width: 440px;">
    <div class="card login-card p-4 p-sm-5">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="d-flex align-items-center gap-3">
                <!-- Logo SMP Negeri 25 Kota Jambi -->
                <div class="rounded-4 d-flex align-items-center justify-content-center flex-shrink-0 overflow-hidden" style="width: 48px; height: 48px;">
                    <img src="{{ asset('images/logo-smp.png') }}" alt="Logo SMP Negeri 25 Kota Jambi" class="w-100 h-100" style="object-fit: contain;">
                </div>
                <div>
                    <h1 class="h5 fw-bold mb-0">SIP Inventaris</h1>
                    <div class="small text-secondary">SMP Negeri 25 Kota Jambi</div>
                </div>
            </div>
            <button type="button" id="loginThemeBtn" class="btn btn-sm btn-outline-secondary rounded-3" aria-label="Ganti Tema">
                <i class="bi bi-moon-stars"></i>
            </button>
        </div>

        <p class="small text-secondary mb-4">
            Sistem Informasi Pengelolaan Kartu Inventaris Barang (KIB A–F) Standar Dinas Pendidikan Kota Jambi.
        </p>

        @if($errors->any())
            <div class="alert alert-danger rounded-4 small py-2 mb-3">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="d-flex flex-column gap-3">
            @csrf
            <div>
                <label for="email" class="form-label small fw-semibold">Email Akun</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus class="form-control rounded-3 py-2" placeholder="admin@smpn25jambi.sch.id">
            </div>
            <div>
                <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
                <input type="password" id="password" name="password" required class="form-control rounded-3 py-2" placeholder="••••••••">
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small" for="remember">Ingat sesi saya</label>
            </div>
            <button type="submit" class="btn btn-primary rounded-3 py-2 fw-semibold">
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
            ? '<i class="bi bi-sun-fill text-warning"></i>'
            : '<i class="bi bi-moon-stars"></i>';
    }

    syncLoginIcon(html.getAttribute('data-bs-theme') || 'light');

    themeBtn.addEventListener('click', function () {
        const next = html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-bs-theme', next);
        localStorage.setItem('sip_smpn25_bs_theme', next);
        syncLoginIcon(next);
    });
</script>
</body>
</html>