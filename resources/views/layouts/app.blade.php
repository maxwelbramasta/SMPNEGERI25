<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SMP Negeri 25 Kota Jambi')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-smp.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            /* Outer Deep Navy Shell */
            --shell-bg-start: #0b1126;
            --shell-bg-end: #162454;
            --shell-border: rgba(255, 255, 255, 0.10);
            --shell-text: #f8fafc;
            --shell-muted: rgba(226, 232, 240, 0.68);
            --shell-search-bg: rgba(15, 23, 42, 0.55);

            /* Inner Frosted Glass Canvas (Light Mode) */
            --canvas-bg: linear-gradient(145deg, rgba(226, 234, 248, 0.96) 0%, rgba(239, 244, 252, 0.98) 100%);
            --canvas-border: rgba(255, 255, 255, 0.80);
            --ios-bg: #eef3fc;
            --ios-surface: rgba(255, 255, 255, 0.86);
            --ios-surface-alt: rgba(241, 245, 252, 0.88);
            --ios-border: rgba(15, 23, 42, 0.08);
            --ios-accent: #2563eb;
            --ios-accent-glow: rgba(37, 99, 235, 0.35);
            --ios-text: #0f172a;
            --ios-muted: #526077;
            --card-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
            --card-hover-shadow: 0 16px 34px rgba(37, 99, 235, 0.13);

            /* Modal Glass (Light Mode) */
            --modal-bg: rgba(244, 248, 255, 0.94);
            --modal-border: rgba(255, 255, 255, 0.85);
            --modal-input-bg: rgba(255, 255, 255, 0.92);
        }

        [data-bs-theme="dark"] {
            --shell-bg-start: #070b19;
            --shell-bg-end: #0f193b;
            --shell-border: rgba(255, 255, 255, 0.08);
            --shell-text: #f8fafc;
            --shell-muted: rgba(148, 163, 184, 0.78);
            --shell-search-bg: rgba(10, 15, 32, 0.78);

            /* Inner Frosted Glass Canvas (Dark Mode) */
            --canvas-bg: linear-gradient(145deg, rgba(19, 27, 52, 0.94) 0%, rgba(14, 20, 40, 0.97) 100%);
            --canvas-border: rgba(255, 255, 255, 0.10);
            --ios-bg: #111831;
            --ios-surface: rgba(25, 35, 66, 0.82);
            --ios-surface-alt: rgba(17, 24, 46, 0.78);
            --ios-border: rgba(255, 255, 255, 0.10);
            --ios-accent: #3b82f6;
            --ios-accent-glow: rgba(59, 130, 246, 0.35);
            --ios-text: #f1f5f9;
            --ios-muted: #94a3b8;
            --card-shadow: 0 10px 28px rgba(0, 0, 0, 0.26);
            --card-hover-shadow: 0 18px 38px rgba(59, 130, 246, 0.18);

            /* Modal Glass (Dark Mode - Deep Navy-Indigo) */
            --modal-bg: linear-gradient(155deg, rgba(22, 33, 66, 0.95) 0%, rgba(13, 20, 42, 0.98) 100%);
            --modal-border: rgba(96, 165, 250, 0.20);
            --modal-input-bg: rgba(11, 17, 38, 0.75);
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: radial-gradient(circle at 85% 15%, #1d3275 0%, var(--shell-bg-end) 42%, var(--shell-bg-start) 100%);
            background-attachment: fixed;
            color: var(--ios-text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        .font-mono-tabular {
            font-family: 'JetBrains Mono', monospace;
            font-variant-numeric: tabular-nums;
        }

        /* Dark Navy Sidebar */
        .ios-sidebar {
            width: 268px;
            min-width: 268px;
            max-width: 268px;
            flex-shrink: 0;
            background: transparent;
            color: var(--shell-text);
        }

        .sidebar-brand-box {
            border-bottom: 1px solid var(--shell-border);
        }

        .sidebar-section-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--shell-muted);
            padding: 0.5rem 0.95rem 0.25rem;
        }

        .ios-nav-link {
            border-radius: 0.85rem;
            padding: 0.68rem 0.95rem;
            color: var(--shell-muted);
            font-weight: 600;
            font-size: 0.865rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            transition: transform 220ms cubic-bezier(0.22, 1, 0.36, 1),
                        background-color 200ms ease,
                        color 200ms ease,
                        box-shadow 220ms ease;
        }

        .ios-nav-link i {
            font-size: 1rem;
            transition: transform 220ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        .ios-nav-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            transform: translateX(3px);
        }

        .ios-nav-link:hover i {
            transform: scale(1.1);
        }

        .ios-nav-link.active {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: #ffffff;
            box-shadow: 0 8px 20px var(--ios-accent-glow);
        }

        /* Top Dark Bar */
        .ios-header {
            background: transparent;
            z-index: 1020;
        }

        .shell-search-input {
            background-color: var(--shell-search-bg);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 999px;
            padding-left: 2.5rem;
            padding-right: 2.3rem;
            font-size: 0.85rem;
            color: #ffffff;
            backdrop-filter: blur(12px);
            transition: all 200ms ease;
        }

        .shell-search-input::placeholder {
            color: rgba(226, 232, 240, 0.58);
        }

        .shell-search-input:focus {
            background-color: rgba(15, 23, 42, 0.85);
            border-color: #60a5fa;
            color: #ffffff;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.25);
        }

        .shell-pill-btn {
            background-color: rgba(255, 255, 255, 0.10);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #ffffff;
            border-radius: 999px;
            backdrop-filter: blur(12px);
            transition: all 200ms ease;
        }

        .shell-pill-btn:hover {
            background-color: rgba(255, 255, 255, 0.18);
            color: #ffffff;
            transform: translateY(-1px);
        }

        /* Inner Frosted Glass Canvas */
        .v20-main-canvas {
            background: var(--canvas-bg);
            border: 1px solid var(--canvas-border);
            border-radius: 1.65rem;
            box-shadow: 0 24px 60px rgba(4, 9, 26, 0.35);
            color: var(--ios-text);
            transition: background 250ms ease, border-color 250ms ease, color 250ms ease;
        }

        /* Sinkronisasi elemen Bootstrap di dalam kanvas dengan tema Light/Dark */
        .v20-main-canvas .table {
            --bs-table-bg: transparent;
            --bs-table-color: var(--ios-text);
            --bs-table-border-color: var(--ios-border);
            --bs-table-hover-bg: rgba(37, 99, 235, 0.05);
            --bs-table-hover-color: var(--ios-text);
            color: var(--ios-text);
        }

        .v20-main-canvas .form-control,
        .v20-main-canvas .form-select {
            background-color: var(--ios-surface);
            border-color: var(--ios-border);
            color: var(--ios-text);
        }

        .v20-main-canvas .form-control:focus,
        .v20-main-canvas .form-select:focus {
            background-color: var(--ios-surface);
            border-color: var(--ios-accent);
            color: var(--ios-text);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.16);
        }

        /* Selaraskan Bootstrap Modals dengan tema V20 Navy-Indigo Glass */
        .modal-backdrop.show {
            opacity: 0.68;
            background-color: #050918;
        }

        .modal-content {
            background: var(--modal-bg) !important;
            border: 1px solid var(--modal-border) !important;
            border-radius: 1.4rem !important;
            backdrop-filter: blur(24px) saturate(165%);
            -webkit-backdrop-filter: blur(24px) saturate(165%);
            color: var(--ios-text) !important;
            box-shadow: 0 24px 60px rgba(4, 9, 26, 0.55) !important;
        }

        .modal-content .form-control,
        .modal-content .form-select {
            background-color: var(--modal-input-bg) !important;
            border: 1px solid var(--ios-border) !important;
            color: var(--ios-text) !important;
            border-radius: 0.85rem !important;
        }

        .modal-content .form-control:focus,
        .modal-content .form-select:focus {
            border-color: var(--ios-accent) !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.22) !important;
        }

        .modal-content .text-muted {
            color: var(--ios-muted) !important;
        }

        .modal-content .btn-outline-secondary {
            border-color: var(--ios-border);
            color: var(--ios-text);
        }

        .modal-content .btn-outline-secondary:hover {
            background-color: rgba(148, 163, 184, 0.16);
            color: var(--ios-text);
        }

        /* Bento Glass Cards + Hover Lift */
        .ios-card {
            background-color: var(--ios-surface);
            border: 1px solid var(--ios-border);
            border-radius: 1.25rem;
            box-shadow: var(--card-shadow);
            color: var(--ios-text);
            transition: transform 280ms cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 280ms cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 220ms ease,
                        background-color 220ms ease;
        }

        .ios-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--card-hover-shadow);
            border-color: rgba(59, 130, 246, 0.32);
        }

        .ios-card.overflow-hidden:hover {
            transform: none;
        }

        /* KIB Tab Bar */
        .ios-tab-bar {
            background-color: var(--ios-surface-alt);
            border: 1px solid var(--ios-border);
            border-radius: 1rem;
            padding: 0.35rem;
        }

        .ios-tab-btn {
            border-radius: 0.75rem;
            padding: 0.48rem 0.9rem;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--ios-muted);
            text-decoration: none;
            white-space: nowrap;
            transition: all 180ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        .ios-tab-btn:hover {
            color: var(--ios-text);
            transform: translateY(-1px);
        }

        .ios-tab-btn.active {
            background-color: #ffffff;
            color: #0f172a;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
        }

        [data-bs-theme="dark"] .ios-tab-btn.active {
            background-color: #2563eb;
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.4);
        }

        .btn-apple-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: #ffffff;
            border: none;
            border-radius: 0.85rem;
            font-weight: 600;
            font-size: 0.825rem;
            padding: 0.55rem 1.05rem;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.28);
            transition: transform 200ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 200ms ease, opacity 180ms ease;
        }

        .btn-apple-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(37, 99, 235, 0.38);
            color: #ffffff;
        }

        /* Staggered Cascade Entrance Animation */
        @keyframes v20FadeUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .v20-animate {
            animation: v20FadeUp 420ms cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        /* User Profile Card di Sidebar Bawah */
        .user-profile-pill {
            background-color: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.11);
            border-radius: 1rem;
            padding: 0.65rem 0.75rem;
            width: 100%;
            overflow: hidden;
        }

        .user-profile-info {
            flex: 1 1 auto;
            min-width: 0;
            overflow: hidden;
        }

        @media (max-width: 991.98px) {
            .ios-sidebar {
                display: none;
            }
            .v20-main-canvas {
                border-radius: 1.25rem;
            }
        }
    </style>
    <script>
        (function () {
            const saved = localStorage.getItem('sip_smpn25_bs_theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', saved);
        })();
    </script>
</head>
<body>
<div class="d-flex min-vh-100">
    <!-- Desktop Deep Navy Sidebar -->
    <aside class="ios-sidebar d-none d-lg-flex flex-column justify-content-between p-3 sticky-top vh-100">
        <div class="min-w-0">
            <div class="d-flex align-items-center gap-3 px-2 py-3 mb-3 sidebar-brand-box">
                <div class="rounded-4 d-flex align-items-center justify-content-center flex-shrink-0 overflow-hidden bg-white p-1 shadow-sm" style="width: 42px; height: 42px;">
                    <img src="{{ asset('images/logo-smp.png') }}" alt="Logo SMP Negeri 25 Kota Jambi" class="w-100 h-100" style="object-fit: contain;">
                </div>
                <div class="min-w-0">
                    <div class="fw-bold small text-truncate text-white">SMP Negeri 25 Kota Jambi</div>
                    {{-- <div class="text-truncate" style="font-size: 11px; color: var(--shell-muted);">SIP Inventaris KIB A–F</div> --}}
                </div>
            </div>

            <div class="sidebar-section-label">Menu Utama</div>
            <nav class="d-flex flex-column gap-1 mt-1" aria-label="Navigasi Utama">
                <a href="{{ route('inventory.index') }}" class="ios-nav-link {{ request()->routeIs('inventory.index') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Tampilkan Data</span>
                </a>
                @if(auth()->user()->canEditInventory())
                    <a href="{{ route('inventory.create') }}" class="ios-nav-link {{ request()->routeIs('inventory.create', 'inventory.edit') ? 'active' : '' }}">
                        <i class="bi bi-plus-square-fill"></i>
                        <span>Tambah Data</span>
                    </a>
                @endif
                <a href="{{ route('loans.index') }}" class="ios-nav-link {{ request()->routeIs('loans.*') ? 'active' : '' }}">
    <i class="bi bi-arrow-left-right"></i>
    <span>Peminjaman Aset</span>
</a>
                <a href="{{ route('reports.index') }}" class="ios-nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <i class="bi bi-printer-fill"></i>
                    <span>Cetak Laporan</span>
                </a>
                @if(auth()->user()->canManageUsers())
                    <div class="sidebar-section-label mt-3">Administrasi</div>
                    <a href="{{ route('users.index') }}" class="ios-nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="bi bi-people-fill"></i>
                        <span>Manajemen User</span>
                    </a>
                @endif
            </nav>
        </div>

        <div class="pt-3 border-top w-100" style="border-color: var(--shell-border) !important;">
            <div class="user-profile-pill mb-2 d-flex align-items-center gap-2" title="{{ auth()->user()->name }} ({{ auth()->user()->roleLabel() }})">
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0" style="width: 34px; height: 34px; background: linear-gradient(135deg, #3b82f6, #1d4ed8); font-size: 13px;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="user-profile-info">
                    <div class="fw-semibold small text-truncate text-white">{{ auth()->user()->name }}</div>
                    <div class="text-truncate" style="font-size: 11px; color: var(--shell-muted);">
                        {{ auth()->user()->roleLabel() }}
                    </div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm w-100 rounded-3 fw-semibold text-white" style="background-color: rgba(239, 68, 68, 0.22); border: 1px solid rgba(239, 68, 68, 0.35);">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar Akun
                </button>
            </form>
        </div>
    </aside>

    <!-- Mobile Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel" style="background: linear-gradient(180deg, #0b1126 0%, #162454 100%);">
        <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset('images/logo-smp.png') }}" alt="Logo SMP 25" class="bg-white rounded-3 p-1" style="width: 32px; height: 32px; object-fit: contain;">
                <h5 class="offcanvas-title fw-bold mb-0 text-white" id="mobileSidebarLabel">SIP SMPN 25 Jambi</h5>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column justify-content-between">
            <nav class="d-flex flex-column gap-1">
                <a href="{{ route('inventory.index') }}" class="ios-nav-link {{ request()->routeIs('inventory.index') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i><span>Tampilkan Data</span>
                </a>
                @if(auth()->user()->canEditInventory())
                    <a href="{{ route('inventory.create') }}" class="ios-nav-link {{ request()->routeIs('inventory.create', 'inventory.edit') ? 'active' : '' }}">
                        <i class="bi bi-plus-square-fill"></i><span>Kelola Data</span>
                    </a>
                @endif
                <a href="{{ route('reports.index') }}" class="ios-nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <i class="bi bi-printer-fill"></i><span>Cetak Laporan</span>
                </a>
                @if(auth()->user()->canManageUsers())
                    <a href="{{ route('users.index') }}" class="ios-nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="bi bi-people-fill"></i><span>Manajemen User</span>
                    </a>
                @endif
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf
                <button type="submit" class="btn btn-danger w-100 rounded-3 fw-semibold">Keluar Akun</button>
            </form>
        </div>
    </div>

    <!-- Main Content Column -->
    <div class="flex-grow-1 min-w-0 d-flex flex-column pe-lg-3 pb-lg-3">
        <!-- Top Bar on Dark Navy Shell -->
        <header class="ios-header px-3 px-lg-2 py-3">
            <div class="d-flex flex-wrap flex-md-nowrap align-items-center justify-content-between gap-2 gap-md-3">
                <div class="order-1 d-flex align-items-center gap-2 min-w-0">
                    <button class="btn btn-sm shell-pill-btn d-lg-none px-2 py-1" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Buka menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div class="small text-truncate text-white">
                        <span class="d-none d-xl-inline" style="color: var(--shell-muted);">SMP Negeri 25 Kota Jambi / </span>
                        <span class="fw-semibold">@yield('page_title', 'Inventaris KIB A–F')</span>
                    </div>
                </div>

                <!-- Global Search Bar + Theme Toggle Selaras Kanan -->
                <div class="order-3 order-md-2 w-100 w-md-auto d-flex align-items-center justify-content-end gap-2 flex-grow-1" style="max-width: 620px;">
                    <form id="globalSearchForm" method="GET" action="{{ route('inventory.index') }}" class="flex-grow-1 position-relative">
                        @if(request()->routeIs('inventory.index'))
                            <input type="hidden" name="kib" id="globalSearchKib" value="{{ request('kib', 'A') }}">
                            <input type="hidden" name="kondisi" id="globalSearchKondisi" value="{{ request('kondisi', 'ALL') }}">
                            <input type="hidden" name="tahun" id="globalSearchTahun" value="{{ request('tahun', 'ALL') }}">
                        @endif
                        <i class="bi bi-search position-absolute top-50 translate-middle-y" style="left: 15px; color: rgba(226, 232, 240, 0.65); pointer-events: none;"></i>
                        <input
                            type="text"
                            id="globalSearchInput"
                            name="q"
                            value="{{ request('q', '') }}"
                            aria-label="Cari nama barang, kode barang, atau lokasi"
                            placeholder="Cari nama barang, kode barang, atau lokasi..."
                            class="form-control shell-search-input py-2"
                            autocomplete="off"
                        >
                        <button
                            type="button"
                            id="clearGlobalSearchBtn"
                            aria-label="Bersihkan pencarian global"
                            class="btn btn-sm border-0 position-absolute top-50 translate-middle-y p-1 text-white-50 {{ request('q') ? '' : 'd-none' }}"
                            style="right: 10px;"
                        >
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </form>

                    <button type="button" id="themeToggleBtn" class="btn btn-sm shell-pill-btn px-3 py-2 fw-semibold d-none d-md-inline-flex align-items-center gap-2 flex-shrink-0">
                        <i class="bi bi-sun-fill text-warning" id="themeToggleIcon"></i>
                        <span id="themeToggleLabel">Mode Terang</span>
                    </button>
                </div>

                <div class="order-2 d-md-none flex-shrink-0">
                    <button type="button" id="themeToggleBtnMobile" class="btn btn-sm shell-pill-btn px-2 py-1">
                        <i class="bi bi-sun-fill text-warning" id="themeToggleIconMobile"></i>
                    </button>
                </div>
            </div>
        </header>

        <!-- Inner Frosted Glass Main Canvas -->
        <main class="v20-main-canvas flex-grow-1 p-3 p-lg-4 mx-2 mx-lg-0">
            <div class="container-fluid px-0" style="max-width: 1380px;">
                @if(session('success'))
                    <div class="alert alert-success border-0 rounded-4 shadow-sm d-flex align-items-center justify-content-between v20-animate" role="alert">
                        <span><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</span>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger border-0 rounded-4 shadow-sm v20-animate" role="alert">
                        <ul class="mb-0 ps-3 small">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div id="v20ContentRoot">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Pindahkan semua Bootstrap Modal ke <body> agar tidak tertutup backdrop-filter / z-index kanvas
        document.querySelectorAll('.modal').forEach(function (modalEl) {
            document.body.appendChild(modalEl);
        });

        const htmlEl = document.documentElement;
        const themeBtn = document.getElementById('themeToggleBtn');
        const themeIcon = document.getElementById('themeToggleIcon');
        const themeLabel = document.getElementById('themeToggleLabel');
        const themeBtnMobile = document.getElementById('themeToggleBtnMobile');
        const themeIconMobile = document.getElementById('themeToggleIconMobile');

        function syncThemeButton(theme) {
            if (theme === 'dark') {
                if (themeIcon) themeIcon.className = 'bi bi-moon-stars-fill text-info';
                if (themeLabel) themeLabel.textContent = 'Mode Gelap';
                if (themeIconMobile) themeIconMobile.className = 'bi bi-moon-stars-fill text-info';
            } else {
                if (themeIcon) themeIcon.className = 'bi bi-sun-fill text-warning';
                if (themeLabel) themeLabel.textContent = 'Mode Terang';
                if (themeIconMobile) themeIconMobile.className = 'bi bi-sun-fill text-warning';
            }
        }

        function toggleTheme() {
            const next = htmlEl.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            htmlEl.setAttribute('data-bs-theme', next);
            localStorage.setItem('sip_smpn25_bs_theme', next);
            syncThemeButton(next);
        }

        syncThemeButton(htmlEl.getAttribute('data-bs-theme') || 'light');

        if (themeBtn) themeBtn.addEventListener('click', toggleTheme);
        if (themeBtnMobile) themeBtnMobile.addEventListener('click', toggleTheme);

        // Staggered Motion Entrance untuk kartu & elemen di dalam kanvas
        const root = document.getElementById('v20ContentRoot');
        if (root) {
            const targets = root.querySelectorAll('.ios-card, .ios-tab-bar');
            targets.forEach((el, index) => {
                el.classList.add('v20-animate');
                el.style.animationDelay = `${Math.min(index * 55, 450)}ms`;
            });
        }

        // Global Search Bar Real-Time Filter
        const searchInput = document.getElementById('globalSearchInput');
        const clearBtn = document.getElementById('clearGlobalSearchBtn');
        const searchForm = document.getElementById('globalSearchForm');
        const isInventoryPage = {{ request()->routeIs('inventory.index') ? 'true' : 'false' }};
        let debounceTimer = null;

        function toggleClearButton() {
            if (!clearBtn) return;
            clearBtn.classList.toggle('d-none', searchInput.value.trim() === '');
        }

        function triggerInventoryFilter() {
            if (!isInventoryPage) {
                if (searchInput.value.trim() !== '') {
                    searchForm.submit();
                }
                return;
            }
            const kib = document.getElementById('globalSearchKib')?.value || 'A';
            const kondisi = document.getElementById('globalSearchKondisi')?.value || 'ALL';
            const tahun = document.getElementById('globalSearchTahun')?.value || 'ALL';
            const q = searchInput.value;

            const params = new URLSearchParams({ kib, kondisi, tahun, q, ajax: '1' });
            const urlParams = new URLSearchParams({ kib, kondisi, tahun, q });
            window.history.replaceState({}, '', `{{ route('inventory.index') }}?${urlParams.toString()}`);

            fetch(`{{ route('inventory.index') }}?${params.toString()}`, {
                headers: { 'Accept': 'application/json' }
            })
            .then((res) => res.json())
            .then((data) => {
                const container = document.getElementById('inventoryTableContainer');
                if (container && data.htmlTable) {
                    container.innerHTML = data.htmlTable;
                }
                if (data.countsByKib) {
                    Object.keys(data.countsByKib).forEach((k) => {
                        const badge = document.querySelector(`[data-kib-count="${k}"]`);
                        if (badge) badge.textContent = data.countsByKib[k];
                    });
                }
                if (data.summary) {
                    const fmt = new Intl.NumberFormat('id-ID');
                    const elCount = document.getElementById('kpiCountRecords');
                    const elUnit = document.getElementById('kpiTotalUnits');
                    const elBaik = document.getElementById('kpiKondisiBaik');
                    const elNilai = document.getElementById('kpiTotalNilai');
                    if (elCount) elCount.textContent = data.summary.countRecords;
                    if (elUnit) elUnit.textContent = fmt.format(data.summary.totalUnits);
                    if (elBaik) elBaik.textContent = `${data.summary.kondisiBaik} / ${data.summary.countRecords}`;
                    if (elNilai) elNilai.textContent = 'Rp ' + fmt.format(data.summary.totalNilai);
                }
            })
            .catch(console.error);
        }

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                toggleClearButton();
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(triggerInventoryFilter, isInventoryPage ? 180 : 450);
            });
        }

        if (clearBtn) {
            clearBtn.addEventListener('click', function () {
                searchInput.value = '';
                toggleClearButton();
                if (isInventoryPage) {
                    triggerInventoryFilter();
                } else {
                    searchInput.focus();
                }
            });
        }
    });
</script>
@stack('scripts')
</body>
</html>