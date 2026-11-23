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
            --ios-bg: #f5f5f7;
            --ios-surface: #ffffff;
            --ios-surface-alt: #f0f2f5;
            --ios-border: rgba(15, 23, 42, 0.08);
            --ios-glass: rgba(255, 255, 255, 0.78);
            --ios-accent: #0071e3;
            --ios-text: #1d1d1f;
            --ios-muted: #6e6e73;
        }
        [data-bs-theme="dark"] {
            --ios-bg: #0b0d12;
            --ios-surface: #141821;
            --ios-surface-alt: #1c212e;
            --ios-border: rgba(255, 255, 255, 0.10);
            --ios-glass: rgba(20, 24, 33, 0.78);
            --ios-accent: #0a84ff;
            --ios-text: #f5f5f7;
            --ios-muted: #98a2b3;
        }
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--ios-bg);
            color: var(--ios-text);
            transition: background-color 200ms cubic-bezier(0.16, 1, 0.3, 1), color 200ms cubic-bezier(0.16, 1, 0.3, 1);
        }
        .font-mono-tabular {
            font-family: 'JetBrains Mono', monospace;
            font-variant-numeric: tabular-nums;
        }
        .ios-sidebar {
            width: 270px;
            background-color: var(--ios-glass);
            backdrop-filter: blur(22px) saturate(180%);
            -webkit-backdrop-filter: blur(22px) saturate(180%);
            border-right: 1px solid var(--ios-border);
        }
        .ios-header {
            background-color: var(--ios-glass);
            backdrop-filter: blur(22px) saturate(180%);
            -webkit-backdrop-filter: blur(22px) saturate(180%);
            border-bottom: 1px solid var(--ios-border);
            z-index: 1020;
        }
        .ios-card {
            background-color: var(--ios-surface);
            border: 1px solid var(--ios-border);
            border-radius: 1.25rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        }
        .ios-nav-link {
            border-radius: 0.9rem;
            padding: 0.7rem 0.95rem;
            color: var(--ios-muted);
            font-weight: 600;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            transition: all 160ms ease;
        }
        .ios-nav-link:hover {
            background-color: var(--ios-surface-alt);
            color: var(--ios-text);
        }
        .ios-nav-link.active {
            background-color: var(--ios-accent);
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(0, 113, 227, 0.25);
        }
        .ios-search-input {
            background-color: var(--ios-surface-alt);
            border: 1px solid var(--ios-border);
            border-radius: 0.85rem;
            padding-left: 2.4rem;
            padding-right: 2.2rem;
            font-size: 0.875rem;
        }
        .ios-search-input:focus {
            background-color: var(--ios-surface);
            border-color: var(--ios-accent);
            box-shadow: 0 0 0 3px rgba(0, 113, 227, 0.14);
        }
        .ios-tab-bar {
            background-color: var(--ios-surface-alt);
            border: 1px solid var(--ios-border);
            border-radius: 1rem;
            padding: 0.35rem;
        }
        .ios-tab-btn {
            border-radius: 0.75rem;
            padding: 0.48rem 0.85rem;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--ios-muted);
            text-decoration: none;
            white-space: nowrap;
            transition: all 150ms ease;
        }
        .ios-tab-btn:hover {
            color: var(--ios-text);
        }
        .ios-tab-btn.active {
            background-color: var(--ios-surface);
            color: var(--ios-text);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }
        .btn-apple-primary {
            background-color: var(--ios-accent);
            color: #ffffff;
            border: none;
            border-radius: 0.85rem;
            font-weight: 600;
            font-size: 0.825rem;
            padding: 0.55rem 1rem;
        }
        .btn-apple-primary:hover {
            opacity: 0.92;
            color: #ffffff;
        }
        @media (max-width: 991.98px) {
            .ios-sidebar {
                display: none;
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
    <!-- Desktop Sidebar -->
    <aside class="ios-sidebar d-none d-lg-flex flex-column justify-content-between p-3 sticky-top vh-100">
        <div>
            <div class="d-flex align-items-center gap-3 px-2 py-3 mb-3 border-bottom" style="border-color: var(--ios-border) !important;">
                <div class="rounded-4 d-flex align-items-center justify-content-center flex-shrink-0 overflow-hidden" style="width: 42px; height: 42px;">
                    <img src="{{ asset('images/logo-smp.png') }}" alt="Logo SMP Negeri 25 Kota Jambi" class="w-100 h-100" style="object-fit: contain;">
                </div>
                <div class="min-w-0">
                    <div class="fw-bold small text-truncate">SMP Negeri 25 Kota Jambi</div>
                    <div class="text-truncate" style="font-size: 11px; color: var(--ios-muted);">Sistem Inventaris Sekolah</div>
                </div>
            </div>

            <nav class="d-flex flex-column gap-1" aria-label="Navigasi Utama">
                <a href="{{ route('inventory.index') }}" class="ios-nav-link {{ request()->routeIs('inventory.index') ? 'active' : '' }}">
                    <i class="bi bi-layers"></i>
                    <span>Tampilkan Data</span>
                </a>
                @if(auth()->user()->canEditInventory())
                    <a href="{{ route('inventory.create') }}" class="ios-nav-link {{ request()->routeIs('inventory.create', 'inventory.edit') ? 'active' : '' }}">
                        <i class="bi bi-plus-square"></i>
                        <span>Kelola Data</span>
                    </a>
                @endif
                <a href="{{ route('reports.index') }}" class="ios-nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <i class="bi bi-printer"></i>
                    <span>Cetak Laporan</span>
                </a>
                @if(auth()->user()->canManageUsers())
                    <a href="{{ route('users.index') }}" class="ios-nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i>
                        <span>Manajemen User</span>
                    </a>
                @endif
            </nav>
        </div>

        <div class="pt-3 border-top" style="border-color: var(--ios-border) !important;">
            <div class="px-2 mb-2">
                <div class="fw-semibold small text-truncate">{{ auth()->user()->name }}</div>
                <div class="text-truncate" style="font-size: 11px; color: var(--ios-muted);">
                    {{ auth()->user()->roleLabel() }} · {{ auth()->user()->email }}
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger w-100 rounded-3 fw-semibold">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar Akun
                </button>
            </form>
        </div>
    </aside>

    <!-- Mobile Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
        <div class="offcanvas-header border-bottom">
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset('images/logo-smp.png') }}" alt="Logo SMP 25" style="width: 30px; height: 30px; object-fit: contain;">
                <h5 class="offcanvas-title fw-bold mb-0" id="mobileSidebarLabel">SIP SMPN 25 Jambi</h5>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column justify-content-between">
            <nav class="d-flex flex-column gap-1">
                <a href="{{ route('inventory.index') }}" class="ios-nav-link {{ request()->routeIs('inventory.index') ? 'active' : '' }}">
                    <i class="bi bi-layers"></i><span>Tampilkan Data</span>
                </a>
                @if(auth()->user()->canEditInventory())
                    <a href="{{ route('inventory.create') }}" class="ios-nav-link {{ request()->routeIs('inventory.create', 'inventory.edit') ? 'active' : '' }}">
                        <i class="bi bi-plus-square"></i><span>Kelola Data</span>
                    </a>
                @endif
                <a href="{{ route('reports.index') }}" class="ios-nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <i class="bi bi-printer"></i><span>Cetak Laporan</span>
                </a>
                @if(auth()->user()->canManageUsers())
                    <a href="{{ route('users.index') }}" class="ios-nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i><span>Manajemen User</span>
                    </a>
                @endif
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100 rounded-3 fw-semibold">Keluar Akun</button>
            </form>
        </div>
    </div>

    <!-- Main Content Column -->
    <div class="flex-grow-1 min-w-0 d-flex flex-column">
        <!-- Sticky Apple Header + Global Search Bar -->
        <header class="ios-header sticky-top px-3 px-lg-4 py-2">
            <div class="d-flex flex-wrap flex-md-nowrap align-items-center justify-content-between gap-2 gap-md-4">
                <div class="order-1 d-flex align-items-center gap-2 min-w-0">
                    <button class="btn btn-sm border d-lg-none rounded-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Buka menu">
                        <i class="bi bi-list"></i>
                    </button>
                    <div class="small text-truncate">
                        <span class="d-none d-xl-inline" style="color: var(--ios-muted);">SMP Negeri 25 Kota Jambi / </span>
                        <span class="fw-semibold">@yield('page_title', 'Inventaris KIB A–F')</span>
                    </div>
                </div>

                <!-- Global Search Bar (Real-time Filter: Nama Barang, Kode Barang, Lokasi) -->
                <form id="globalSearchForm" method="GET" action="{{ route('inventory.index') }}" class="order-3 order-md-2 w-100 flex-md-grow-1 position-relative" style="max-width: 440px;">
                    @if(request()->routeIs('inventory.index'))
                        <input type="hidden" name="kib" id="globalSearchKib" value="{{ request('kib', 'A') }}">
                        <input type="hidden" name="kondisi" id="globalSearchKondisi" value="{{ request('kondisi', 'ALL') }}">
                        <input type="hidden" name="tahun" id="globalSearchTahun" value="{{ request('tahun', 'ALL') }}">
                    @endif
                    <i class="bi bi-search position-absolute top-50 translate-middle-y" style="left: 13px; color: var(--ios-muted); pointer-events: none;"></i>
                    <input
                        type="text"
                        id="globalSearchInput"
                        name="q"
                        value="{{ request('q', '') }}"
                        aria-label="Cari nama barang, kode barang, atau lokasi"
                        placeholder="Cari nama barang, kode barang, atau lokasi..."
                        class="form-control ios-search-input"
                        autocomplete="off"
                    >
                    <button
                        type="button"
                        id="clearGlobalSearchBtn"
                        aria-label="Bersihkan pencarian global"
                        class="btn btn-sm border-0 position-absolute top-50 translate-middle-y p-1 {{ request('q') ? '' : 'd-none' }}"
                        style="right: 8px; color: var(--ios-muted);"
                    >
                        <i class="bi bi-x-lg"></i>
                    </button>
                </form>

                <div class="order-2 order-md-3 flex-shrink-0">
                    <button type="button" id="themeToggleBtn" class="btn btn-sm rounded-3 border fw-semibold d-inline-flex align-items-center gap-2" style="background-color: var(--ios-surface); border-color: var(--ios-border) !important;">
                        <i class="bi bi-moon-stars" id="themeToggleIcon"></i>
                        <span id="themeToggleLabel">Dark Mode</span>
                    </button>
                </div>
            </div>
        </header>

        <main class="flex-grow-1 p-3 p-lg-4 container-fluid" style="max-width: 1400px;">
            @if(session('success'))
                <div class="alert alert-success border-0 rounded-4 shadow-sm d-flex align-items-center justify-content-between" role="alert">
                    <span><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger border-0 rounded-4 shadow-sm" role="alert">
                    <ul class="mb-0 ps-3 small">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const htmlEl = document.documentElement;
        const themeBtn = document.getElementById('themeToggleBtn');
        const themeIcon = document.getElementById('themeToggleIcon');
        const themeLabel = document.getElementById('themeToggleLabel');

        function syncThemeButton(theme) {
            if (theme === 'dark') {
                themeIcon.className = 'bi bi-sun-fill text-warning';
                themeLabel.textContent = 'Light Mode';
            } else {
                themeIcon.className = 'bi bi-moon-stars';
                themeLabel.textContent = 'Dark Mode';
            }
        }

        syncThemeButton(htmlEl.getAttribute('data-bs-theme') || 'light');

        themeBtn.addEventListener('click', function () {
            const next = htmlEl.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            htmlEl.setAttribute('data-bs-theme', next);
            localStorage.setItem('sip_smpn25_bs_theme', next);
            syncThemeButton(next);
        });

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