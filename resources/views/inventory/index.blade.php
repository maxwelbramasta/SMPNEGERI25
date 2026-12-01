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
                    Semua Data Sarana &amp; Prasarana (KIB A–F)
                @else
                    {{ $kibMeta[$activeTab]['short'] }} — {{ $kibMeta[$activeTab]['title'] }}
                    <span class="badge rounded-pill ms-1 {{ $kibMeta[$activeTab]['kategori'] === 'Sarana' ? 'text-bg-primary' : 'text-bg-info' }}" style="font-size: 11px;">
                        {{ $kibMeta[$activeTab]['kategori'] }}
                    </span>
                @endif
            </h1>
            <p class="small mb-0" style="color: var(--ios-muted);">
                @if($activeTab === 'ALL')
                    Rekapitulasi seluruh Sarana dan Prasarana sekolah SMP Negeri 25 Kota Jambi beserta kode unik per unit.
                @else
                    {{ $kibMeta[$activeTab]['desc'] }}
                @endif
            </p>
        </div>
        @if(auth()->user()->canEditInventory())
            <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                <button type="button" class="btn btn-sm btn-outline-success rounded-3 px-3 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#importExcelModal">
                    <i class="bi bi-file-earmark-excel me-1"></i> Import Excel
                </button>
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
                href="{{ route('inventory.index', ['kib' => $code, 'kategori' => $kategori, 'q' => $search, 'kondisi' => $kondisi, 'tahun' => $tahun]) }}"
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
            href="{{ route('inventory.index', ['kib' => 'ALL', 'kategori' => $kategori, 'q' => $search, 'kondisi' => $kondisi, 'tahun' => $tahun]) }}"
            role="tab"
            aria-selected="{{ $activeTab === 'ALL' ? 'true' : 'false' }}"
            class="ios-tab-btn {{ $activeTab === 'ALL' ? 'active' : '' }}"
        >
            Semua Data
            <span class="font-mono-tabular opacity-75 ms-1" data-kib-count="ALL">{{ $countsByKib['ALL'] }}</span>
        </a>
    </div>

    <!-- KPI Ringkasan (Harga disembunyikan, fokus pada Jumlah Unit & Ketersediaan) -->
    <div class="row g-3">
        <div class="col-6 col-lg-3">
            <div class="ios-card p-3">
                <div class="small" style="color: var(--ios-muted);">Jenis Aset {{ $activeTab === 'ALL' ? 'Total' : 'KIB ' . $activeTab }}</div>
                <div class="h4 fw-bold font-mono-tabular mb-0 mt-1" id="kpiCountRecords">{{ $items->count() }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="ios-card p-3">
                <div class="small" style="color: var(--ios-muted);">Total Jumlah Unit</div>
                <div class="h4 fw-bold font-mono-tabular text-primary mb-0 mt-1" id="kpiTotalUnits">{{ number_format($totalUnit, 0, ',', '.') }} Unit</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="ios-card p-3">
                <div class="small" style="color: var(--ios-muted);">Unit Kondisi Baik (B)</div>
                <div class="h4 fw-bold font-mono-tabular text-success mb-0 mt-1" id="kpiKondisiBaik">{{ $unitBaik }} / {{ $totalUnit }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="ios-card p-3">
                <div class="small" style="color: var(--ios-muted);">Unit Tersedia / Dipinjam</div>
                <div class="h5 fw-bold font-mono-tabular mb-0 mt-1" id="kpiTersedia">
                    <span class="text-success">{{ $unitTersedia }}</span>
                    <span class="small fw-normal" style="color: var(--ios-muted);">Tersedia</span>
                    @if($unitDipinjam > 0)
                        · <span class="text-warning">{{ $unitDipinjam }}</span> <span class="small fw-normal" style="color: var(--ios-muted);">Dipinjam</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Toolbar Filter Sarana/Prasarana, Kondisi & Tahun -->
    <form method="GET" action="{{ route('inventory.index') }}" class="ios-card p-3 d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
        <input type="hidden" name="kib" value="{{ $activeTab }}">
        <input type="hidden" name="q" value="{{ $search }}">
        <div class="small" style="color: var(--ios-muted);">
            <i class="bi bi-qr-code me-1"></i>
            Klik tombol <strong>Unit</strong> pada baris barang untuk melihat kode unik setiap unit dan memperbarui kondisi unit yang rusak.
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
            <select name="kategori" onchange="this.form.submit()" class="form-select form-select-sm rounded-3" aria-label="Filter Sarana/Prasarana">
                <option value="ALL" {{ $kategori === 'ALL' ? 'selected' : '' }}>Sarana &amp; Prasarana</option>
                <option value="Sarana" {{ $kategori === 'Sarana' ? 'selected' : '' }}>Khusus Sarana</option>
                <option value="Prasarana" {{ $kategori === 'Prasarana' ? 'selected' : '' }}>Khusus Prasarana</option>
            </select>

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
            'kategori' => $kategori,
            'kondisi' => $kondisi,
            'tahun' => $tahun,
            'countsByKib' => $countsByKib,
            'kibMeta' => $kibMeta,
        ])
    </div>
</div>

@if(auth()->user()->canEditInventory())
    <!-- Modal Import Excel -->
    <div class="modal fade" id="importExcelModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('inventory.import') }}" enctype="multipart/form-data" class="modal-content p-2">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title h6 fw-bold"><i class="bi bi-file-earmark-excel text-success me-2"></i>Import Data Aset dari Excel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body d-flex flex-column gap-3">
                    <p class="small text-muted mb-0">
                        Unggah file Excel (<strong>.xlsx</strong>, <strong>.xls</strong>, atau <strong>.csv</strong>) sesuai format template. Sistem akan otomatis memisahkan Sarana/Prasarana dan membuat kode unik untuk setiap unitnya.
                    </p>
                    <div>
                        <a href="{{ route('inventory.template') }}" class="btn btn-sm btn-outline-primary rounded-3 fw-semibold">
                            <i class="bi bi-download me-1"></i> Unduh Template Excel (.xlsx)
                        </a>
                    </div>
                    <div>
                        <label for="file_excel" class="form-label small fw-semibold">Pilih File Excel *</label>
                        <input type="file" id="file_excel" name="file_excel" accept=".xlsx,.xls,.csv" required class="form-control">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-apple-primary rounded-pill px-4">Mulai Import</button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection