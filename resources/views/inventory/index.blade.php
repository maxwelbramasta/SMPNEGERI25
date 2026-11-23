@extends('layouts.app')

@section('title', 'Tampilkan Data KIB A–F — SIP SMP Negeri 25 Kota Jambi')
@section('page_title', 'Tampilkan Data (KIB A–F)')

@section('content')
<div class="d-flex flex-column gap-4">
    <!-- Title & Quick Action -->
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
        <div>
            <h1 class="h4 fw-bold mb-1">
                @if($activeTab === 'ALL')
                    Semua Data Inventaris (KIB A–F)
                @else
                    {{ $kibMeta[$activeTab]['short'] }} — {{ $kibMeta[$activeTab]['title'] }}
                @endif
            </h1>
            <p class="small mb-0" style="color: var(--ios-muted);">
                @if($activeTab === 'ALL')
                    Rekapitulasi gabungan seluruh golongan aset tetap SMP Negeri 25 Kota Jambi.
                @else
                    {{ $kibMeta[$activeTab]['desc'] }}
                @endif
            </p>
        </div>
        @if(auth()->user()->canEditInventory())
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <a href="{{ route('inventory.create', ['kib' => $activeTab === 'ALL' ? 'B' : $activeTab]) }}" class="btn btn-apple-primary">
                    <i class="bi bi-plus-lg me-1"></i> Tambah {{ $activeTab === 'ALL' ? 'Barang' : 'KIB ' . $activeTab }}
                </a>
            </div>
        @endif
    </div>

    <!-- Pemisahan Mutlak Tab KIB A sampai F + Semua Data -->
    <div class="ios-tab-bar d-flex align-items-center gap-1 overflow-x-auto" role="tablist" aria-label="Pemisahan Mutlak Golongan KIB">
        @foreach(['A', 'B', 'C', 'D', 'E', 'F'] as $code)
            <a
                href="{{ route('inventory.index', ['kib' => $code, 'q' => $search, 'kondisi' => $kondisi, 'tahun' => $tahun]) }}"
                role="tab"
                aria-selected="{{ $activeTab === $code ? 'true' : 'false' }}"
                class="ios-tab-btn {{ $activeTab === $code ? 'active' : '' }}"
            >
                KIB {{ $code }}
                <span class="font-mono-tabular opacity-75 ms-1" data-kib-count="{{ $code }}">{{ $countsByKib[$code] }}</span>
            </a>
        @endforeach

        <div class="vr mx-1 opacity-25"></div>

        <a
            href="{{ route('inventory.index', ['kib' => 'ALL', 'q' => $search, 'kondisi' => $kondisi, 'tahun' => $tahun]) }}"
            role="tab"
            aria-selected="{{ $activeTab === 'ALL' ? 'true' : 'false' }}"
            class="ios-tab-btn {{ $activeTab === 'ALL' ? 'active' : '' }}"
        >
            Semua Data
            <span class="font-mono-tabular opacity-75 ms-1" data-kib-count="ALL">{{ $countsByKib['ALL'] }}</span>
        </a>
    </div>

    <!-- KPI Ringkasan -->
    <div class="row g-3">
        <div class="col-6 col-lg-3">
            <div class="ios-card p-3">
                <div class="small" style="color: var(--ios-muted);">Jumlah Entri {{ $activeTab === 'ALL' ? 'Total' : 'KIB ' . $activeTab }}</div>
                <div class="h4 fw-bold font-mono-tabular mb-0 mt-1" id="kpiCountRecords">{{ $items->count() }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="ios-card p-3">
                <div class="small" style="color: var(--ios-muted);">Total Kuantitas Unit</div>
                <div class="h4 fw-bold font-mono-tabular mb-0 mt-1" id="kpiTotalUnits">{{ number_format($totalUnit, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="ios-card p-3">
                <div class="small" style="color: var(--ios-muted);">Kondisi Baik (B)</div>
                <div class="h4 fw-bold font-mono-tabular text-success mb-0 mt-1" id="kpiKondisiBaik">{{ $kondisiBaik }} / {{ $items->count() }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="ios-card p-3">
                <div class="small" style="color: var(--ios-muted);">Total Nilai Perolehan</div>
                <div class="h5 fw-bold font-mono-tabular text-primary mb-0 mt-1" id="kpiTotalNilai">Rp {{ number_format($totalNilai, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <!-- Toolbar Filter Kondisi & Tahun -->
    <form method="GET" action="{{ route('inventory.index') }}" class="ios-card p-3 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
        <input type="hidden" name="kib" value="{{ $activeTab }}">
        <input type="hidden" name="q" value="{{ $search }}">
        <div class="small" style="color: var(--ios-muted);">
            <i class="bi bi-search me-1"></i>
            Gunakan kolom pencarian pada header untuk menyaring nama barang, kode barang, atau lokasi secara real-time.
        </div>
        <div class="d-flex align-items-center gap-2 flex-shrink-0">
            <select name="kondisi" onchange="this.form.submit()" class="form-select form-select-sm rounded-3" aria-label="Filter Kondisi">
                <option value="ALL" {{ $kondisi === 'ALL' ? 'selected' : '' }}>Semua Kondisi</option>
                <option value="B" {{ $kondisi === 'B' ? 'selected' : '' }}>Baik (B)</option>
                <option value="KB" {{ $kondisi === 'KB' ? 'selected' : '' }}>Kurang Baik (KB)</option>
                <option value="RB" {{ $kondisi === 'RB' ? 'selected' : '' }}>Rusak Berat (RB)</option>
            </select>

            <select name="tahun" onchange="this.form.submit()" class="form-select form-select-sm rounded-3" aria-label="Filter Tahun Perolehan">
                <option value="ALL" {{ $tahun === 'ALL' ? 'selected' : '' }}>Semua Tahun</option>
                @foreach($availableYears as $yr)
                    <option value="{{ $yr }}" {{ (string) $tahun === (string) $yr ? 'selected' : '' }}>Tahun {{ $yr }}</option>
                @endforeach
            </select>
        </div>
    </form>

    <!-- Tabel Inventaris -->
    <div class="ios-card overflow-hidden" id="inventoryTableContainer">
        @include('inventory.partials.table', [
            'items' => $items,
            'activeTab' => $activeTab,
            'search' => $search,
            'kondisi' => $kondisi,
            'tahun' => $tahun,
            'countsByKib' => $countsByKib,
            'kibMeta' => $kibMeta,
        ])
    </div>
</div>
@endsection