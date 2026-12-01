@extends('layouts.app')

@section('title', 'Cetak Laporan & Export Excel — SIP SMP Negeri 25 Kota Jambi')
@section('page_title', 'Cetak Laporan & Export Excel')

@section('content')
@php
    $canManageSettings = auth()->user()?->canManageUsers() ?? false;
@endphp
<div class="d-flex flex-column gap-4">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div>
            <h1 class="h4 fw-bold mb-1">Cetak Laporan PDF &amp; Export Excel Resmi</h1>
            <p class="small mb-0" style="color: var(--ios-muted);">
                Format kolom, pembagian KIB B INTRA / EKSTRA, rumus total, dan blok tanda tangan telah diselaraskan dengan dokumen KIB resmi {{ $signer['nama_sekolah'] }}.
            </p>
        </div>
        <a href="{{ route('reports.excel', ['kib' => 'ALL']) }}" class="btn btn-apple-primary flex-shrink-0">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export Semua Sheet Excel (.xlsx)
        </a>
    </div>

    <!-- Kartu KIB B Utama, INTRA, EKSTRA & KIB E (Format Utama Sekolah) -->
    <div class="row g-3">
        <!-- KIB E -->
        <div class="col-md-6 col-xl-3">
            <div class="ios-card p-3 h-100 d-flex flex-column justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="badge rounded-pill text-bg-primary">KIB E · Sarana</span>
                        <span class="font-mono-tabular small fw-bold">{{ $counts['E'] ?? 0 }} Jenis</span>
                    </div>
                    <h2 class="h6 fw-bold mb-1">Aset Tetap Lainnya</h2>
                    <p class="small mb-0" style="color: var(--ios-muted);">Buku perpustakaan, kesenian &amp; olahraga (format 18 kolom + Kode Rek BKU).</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('reports.excel', ['kib' => 'E']) }}" class="btn btn-sm btn-outline-success rounded-3 fw-semibold flex-fill">
                        <i class="bi bi-file-earmark-excel me-1"></i> Excel
                    </a>
                    <a href="{{ route('reports.pdf', ['kib' => 'E']) }}" target="_blank" class="btn btn-sm btn-apple-primary rounded-3 flex-fill">
                        <i class="bi bi-printer me-1"></i> PDF
                    </a>
                </div>
            </div>
        </div>

        <!-- KIB B Gabungan -->
        <div class="col-md-6 col-xl-3">
            <div class="ios-card p-3 h-100 d-flex flex-column justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="badge rounded-pill text-bg-primary">KIB B · Utama</span>
                        <span class="font-mono-tabular small fw-bold">{{ $counts['B'] ?? 0 }} Jenis</span>
                    </div>
                    <h2 class="h6 fw-bold mb-1">Peralatan &amp; Mesin (Semua)</h2>
                    <p class="small mb-0" style="color: var(--ios-muted);">Gabungan seluruh peralatan &amp; mesin (format 20 kolom resmi).</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('reports.excel', ['kib' => 'B']) }}" class="btn btn-sm btn-outline-success rounded-3 fw-semibold flex-fill">
                        <i class="bi bi-file-earmark-excel me-1"></i> Excel
                    </a>
                    <a href="{{ route('reports.pdf', ['kib' => 'B']) }}" target="_blank" class="btn btn-sm btn-apple-primary rounded-3 flex-fill">
                        <i class="bi bi-printer me-1"></i> PDF
                    </a>
                </div>
            </div>
        </div>

        <!-- KIB B INTRA -->
        <div class="col-md-6 col-xl-3">
            <div class="ios-card p-3 h-100 d-flex flex-column justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="badge rounded-pill text-bg-info">KIB B INTRA</span>
                        <span class="font-mono-tabular small fw-bold">{{ $countBIntra }} Jenis</span>
                    </div>
                    <h2 class="h6 fw-bold mb-1">Peralatan &amp; Mesin (INTRA)</h2>
                    <p class="small mb-0" style="color: var(--ios-muted);">Aset intrakomptabel sesuai lembar KIB B INTRA sekolah.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('reports.excel', ['kib' => 'B_INTRA']) }}" class="btn btn-sm btn-outline-success rounded-3 fw-semibold flex-fill">
                        <i class="bi bi-file-earmark-excel me-1"></i> Excel
                    </a>
                    <a href="{{ route('reports.pdf', ['kib' => 'B_INTRA']) }}" target="_blank" class="btn btn-sm btn-apple-primary rounded-3 flex-fill">
                        <i class="bi bi-printer me-1"></i> PDF
                    </a>
                </div>
            </div>
        </div>

        <!-- KIB B EKSTRA -->
        <div class="col-md-6 col-xl-3">
            <div class="ios-card p-3 h-100 d-flex flex-column justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="badge rounded-pill text-bg-secondary">KIB B EKSTRA</span>
                        <span class="font-mono-tabular small fw-bold">{{ $countBEkstra }} Jenis</span>
                    </div>
                    <h2 class="h6 fw-bold mb-1">Peralatan &amp; Mesin (EKSTRA)</h2>
                    <p class="small mb-0" style="color: var(--ios-muted);">Aset ekstrakomptabel sesuai lembar KIB B EKSTRA sekolah.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('reports.excel', ['kib' => 'B_EKSTRA']) }}" class="btn btn-sm btn-outline-success rounded-3 fw-semibold flex-fill">
                        <i class="bi bi-file-earmark-excel me-1"></i> Excel
                    </a>
                    <a href="{{ route('reports.pdf', ['kib' => 'B_EKSTRA']) }}" target="_blank" class="btn btn-sm btn-apple-primary rounded-3 flex-fill">
                        <i class="bi bi-printer me-1"></i> PDF
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Kartu Prasarana KIB A, C, D, F -->
    <div class="row g-3">
        @foreach(['A', 'C', 'D', 'F'] as $code)
            <div class="col-md-6 col-xl-3">
                <div class="ios-card p-3 h-100 d-flex flex-column justify-content-between gap-3">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="badge rounded-pill text-bg-info">KIB {{ $code }} · Prasarana</span>
                            <span class="font-mono-tabular small fw-bold">{{ $counts[$code] ?? 0 }} Entri</span>
                        </div>
                        <h2 class="h6 fw-bold mb-1">{{ $kibMeta[$code]['title'] }}</h2>
                        <p class="small mb-0" style="color: var(--ios-muted);">{{ $kibMeta[$code]['desc'] }}</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('reports.excel', ['kib' => $code]) }}" class="btn btn-sm btn-outline-success rounded-3 fw-semibold flex-fill">
                            <i class="bi bi-file-earmark-excel me-1"></i> Excel
                        </a>
                        <a href="{{ route('reports.pdf', ['kib' => $code]) }}" target="_blank" class="btn btn-sm btn-apple-primary rounded-3 flex-fill">
                            <i class="bi bi-printer me-1"></i> PDF
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pengaturan Penandatangan Laporan -->
    <div class="ios-card p-4">
        <h2 class="h6 fw-bold mb-1">Identitas Sekolah &amp; Penandatangan Laporan Resmi</h2>
        <p class="small mb-3" style="color: var(--ios-muted);">
            Nama Kepala Sekolah, NIP, dan Pengelola Barang di bawah ini akan otomatis dicetak pada bagian bawah file Excel maupun PDF.
        </p>

        <form method="POST" action="{{ route('reports.settings.update') }}" class="row g-3">
            @csrf
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Nama Satuan Pendidikan</label>
                <input type="text" name="nama_sekolah" value="{{ $signer['nama_sekolah'] }}" {{ $canManageSettings ? '' : 'readonly' }} class="form-control rounded-3">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Tahun Anggaran</label>
                <input type="text" name="tahun_anggaran" value="{{ $signer['tahun'] }}" {{ $canManageSettings ? '' : 'readonly' }} class="form-control rounded-3 font-mono-tabular">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Tempat &amp; Tanggal Laporan</label>
                <input type="text" name="tanggal_laporan" value="{{ $signer['tanggal_laporan'] }}" {{ $canManageSettings ? '' : 'readonly' }} class="form-control rounded-3">
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold">Nama Kepala Sekolah</label>
                <input type="text" name="nama_kepala_sekolah" value="{{ $signer['nama_kepsek'] }}" {{ $canManageSettings ? '' : 'readonly' }} class="form-control rounded-3">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">NIP Kepala Sekolah</label>
                <input type="text" name="nip_kepala_sekolah" value="{{ $signer['nip_kepsek'] }}" {{ $canManageSettings ? '' : 'readonly' }} class="form-control rounded-3 font-mono-tabular">
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold">Nama Pengelola Barang</label>
                <input type="text" name="nama_pengelola_barang" value="{{ $signer['nama_pengelola'] }}" {{ $canManageSettings ? '' : 'readonly' }} class="form-control rounded-3">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">NIP Pengelola Barang</label>
                <input type="text" name="nip_pengelola_barang" value="{{ $signer['nip_pengelola'] }}" {{ $canManageSettings ? '' : 'readonly' }} class="form-control rounded-3 font-mono-tabular">
            </div>

            @if($canManageSettings)
                <div class="col-12 d-flex justify-content-end">
                    <button type="submit" class="btn btn-apple-primary px-4">
                        <i class="bi bi-save me-1"></i> Simpan Penandatangan Laporan
                    </button>
                </div>
            @endif
        </form>
    </div>
</div>
@endsection