@extends('layouts.app')

@section('title', 'Cetak Laporan KIB ' . $selectedKib . ' — SIP SMP Negeri 25 Kota Jambi')
@section('page_title', 'Cetak Laporan Resmi KIB ' . $selectedKib)

@section('content')
<div class="d-flex flex-column gap-4">
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
        <div>
            <h1 class="h4 fw-bold mb-1">Cetak Laporan PDF</h1>
            <p class="small mb-0" style="color: var(--ios-muted);">
                Laporan tercetak murni terfilter per KIB &amp; rentang tanggal perolehan (SPL) sesuai blangko resmi pemerintah.
            </p>
        </div>
        <div class="d-flex gap-2 flex-shrink-0">
            <a href="{{ route('reports.pdf', array_filter(['kib' => $selectedKib, 'date_from' => $dateFrom, 'date_to' => $dateTo, 'stream' => 1])) }}" target="_blank" class="btn btn-sm border rounded-3 fw-semibold px-3 py-2" style="background-color: var(--ios-surface); border-color: var(--ios-border) !important;">
                <i class="bi bi-eye me-1"></i> Pratinjau PDF
            </a>
            <a href="{{ route('reports.pdf', array_filter(['kib' => $selectedKib, 'date_from' => $dateFrom, 'date_to' => $dateTo])) }}" class="btn btn-apple-primary">
                <i class="bi bi-file-earmark-pdf me-1"></i> Unduh PDF KIB {{ $selectedKib }}
            </a>
        </div>
    </div>

    <!-- Pemilih KIB Murni (Mempertahankan filter tanggal saat pindah tab KIB) -->
    <div class="ios-tab-bar d-flex flex-wrap align-items-center gap-1">
        @foreach($kibMeta as $code => $meta)
            <a href="{{ route('reports.index', array_filter(['kib' => $code, 'date_from' => $dateFrom, 'date_to' => $dateTo])) }}" class="ios-tab-btn {{ $selectedKib === $code ? 'active' : '' }}">
                {{ $meta['short'] }} — {{ $meta['title'] }}
            </a>
        @endforeach
    </div>

    <!-- Filter Rentang Tanggal Perolehan / SPL -->
    <div class="ios-card p-3 p-md-4">
        <form method="GET" action="{{ route('reports.index') }}" class="row g-3 align-items-end">
            <input type="hidden" name="kib" value="{{ $selectedKib }}">

            <div class="col-sm-6 col-md-4">
                <label for="date_from" class="form-label small fw-semibold mb-1">Dari Tanggal SPL / Perolehan</label>
                <input type="date" id="date_from" name="date_from" value="{{ $dateFrom }}" class="form-control form-control-sm rounded-3 font-mono-tabular">
            </div>

            <div class="col-sm-6 col-md-4">
                <label for="date_to" class="form-label small fw-semibold mb-1">Sampai Tanggal SPL / Perolehan</label>
                <input type="date" id="date_to" name="date_to" value="{{ $dateTo }}" class="form-control form-control-sm rounded-3 font-mono-tabular">
            </div>

            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-apple-primary btn-sm flex-grow-1">
                    <i class="bi bi-funnel me-1"></i> Terapkan Filter Tanggal
                </button>
                @if($dateFrom || $dateTo)
                    <a href="{{ route('reports.index', ['kib' => $selectedKib]) }}" class="btn btn-sm btn-outline-secondary rounded-3 fw-semibold" title="Reset Filter Tanggal">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Pratinjau Data yang Akan Dicetak -->
    <div class="ios-card p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-3">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('images/logo-smp.png') }}" alt="Logo {{ $settings->nama_sekolah }}" style="width: 44px; height: 44px; object-fit: contain;" class="flex-shrink-0">
                <div>
                    <h2 class="h6 fw-bold mb-0">{{ $kibMeta[$selectedKib]['official'] }}</h2>
                    <div class="small" style="color: var(--ios-muted);">
                        {{ $settings->nama_sekolah }} · Kode Lokasi: {{ $settings->kode_lokasi }} · {{ $items->count() }} entri · Total: Rp {{ number_format($totalNilai, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            @if($dateFrom || $dateTo)
                <span class="badge rounded-pill text-bg-primary px-3 py-2 fw-semibold">
                    <i class="bi bi-calendar-range me-1"></i>
                    Periode: {{ $dateFrom ? \Illuminate\Support\Carbon::parse($dateFrom)->format('d/m/Y') : 'Awal' }} s.d. {{ $dateTo ? \Illuminate\Support\Carbon::parse($dateTo)->format('d/m/Y') : 'Sekarang' }}
                </span>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle mb-0 small">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Kode Barang</th>
                        <th>No. Reg</th>
                        <th>Kode Rek. Belanja</th>
                        <th>Tahun</th>
                        <th>Spesifikasi Khusus KIB {{ $selectedKib }}</th>
                        <th class="text-end">Jumlah</th>
                        <th class="text-end">Harga Satuan</th>
                        <th class="text-end">Total Harga</th>
                        <th>No &amp; Tgl SPL</th>
                        <th>Kondisi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $idx => $item)
                        <tr>
                            <td class="text-center font-mono-tabular">{{ $idx + 1 }}</td>
                            <td class="fw-semibold">{{ $item->nama_barang }}</td>
                            <td class="font-mono-tabular">{{ $item->kode_barang }}</td>
                            <td class="font-mono-tabular">{{ $item->nomor_register }}</td>
                            <td class="font-mono-tabular">{{ $item->kode_rekening_belanja }}</td>
                            <td class="text-center font-mono-tabular">{{ $item->tahun_perolehan }}</td>
                            <td>{{ $item->spesifikasiRingkas() }}</td>
                            <td class="text-end font-mono-tabular">{{ $item->jumlah }} {{ $item->satuan }}</td>
                            <td class="text-end font-mono-tabular">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                            <td class="text-end font-mono-tabular fw-bold">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                            <td class="font-mono-tabular">{{ $item->nomor_spl }} ({{ $item->tanggal_spl?->format('d/m/Y') }})</td>
                            <td>{{ $item->kondisi }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center py-4 text-secondary">
                                Tidak ada data pada KIB {{ $selectedKib }} untuk rentang tanggal yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if(auth()->user()->canManageUsers())
        <!-- Pengaturan Penandatangan Kepala Sekolah & Pengurus Barang -->
        <div class="ios-card p-4">
            <h2 class="h6 fw-bold mb-3">Pengaturan Identitas &amp; Penandatangan Laporan</h2>
            <form method="POST" action="{{ route('reports.settings.update') }}" class="row g-3">
                @csrf
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Nama Sekolah</label>
                    <input type="text" name="nama_sekolah" value="{{ $settings->nama_sekolah }}" required class="form-control form-control-sm rounded-3">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">NPSN</label>
                    <input type="text" name="npsn" value="{{ $settings->npsn }}" required class="form-control form-control-sm rounded-3">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Kode Lokasi BMD</label>
                    <input type="text" name="kode_lokasi" value="{{ $settings->kode_lokasi }}" required class="form-control form-control-sm rounded-3">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Alamat Sekolah</label>
                    <input type="text" name="alamat_sekolah" value="{{ $settings->alamat_sekolah }}" required class="form-control form-control-sm rounded-3">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Kelurahan</label>
                    <input type="text" name="kelurahan" value="{{ $settings->kelurahan }}" required class="form-control form-control-sm rounded-3">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Kecamatan</label>
                    <input type="text" name="kecamatan" value="{{ $settings->kecamatan }}" required class="form-control form-control-sm rounded-3">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Kota</label>
                    <input type="text" name="kota" value="{{ $settings->kota }}" required class="form-control form-control-sm rounded-3">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Provinsi</label>
                    <input type="text" name="provinsi" value="{{ $settings->provinsi }}" required class="form-control form-control-sm rounded-3">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Nama Kepala Sekolah</label>
                    <input type="text" name="kepala_sekolah_nama" value="{{ $settings->kepala_sekolah_nama }}" required class="form-control form-control-sm rounded-3">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">NIP Kepala Sekolah</label>
                    <input type="text" name="kepala_sekolah_nip" value="{{ $settings->kepala_sekolah_nip }}" required class="form-control form-control-sm rounded-3">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Nama Pengurus Barang</label>
                    <input type="text" name="pengurus_barang_nama" value="{{ $settings->pengurus_barang_nama }}" required class="form-control form-control-sm rounded-3">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">NIP Pengurus Barang</label>
                    <input type="text" name="pengurus_barang_nip" value="{{ $settings->pengurus_barang_nip }}" required class="form-control form-control-sm rounded-3">
                </div>
                <div class="col-12 d-flex justify-content-end">
                    <button type="submit" class="btn btn-apple-primary">Simpan Pengaturan Sekolah</button>
                </div>
            </form>
        </div>
    @endif
</div>
@endsection