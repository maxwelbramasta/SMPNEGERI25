@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <!-- Header Navigasi & Aksi -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="d-flex align-items-center">
                <a href="{{ route('inventaris.index', ['tab' => $inventaris->kib_type]) }}" class="btn btn-outline-secondary rounded-circle me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h2 class="fw-bold mb-1">Detail Aset Inventaris</h2>
                    <p class="text-secondary mb-0">Informasi lengkap Kartu Inventaris Barang (KIB {{ $inventaris->kib_type }}) &bull; SMP Negeri 25 Kota Jambi</p>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('inventaris.edit', $inventaris->id) }}" class="btn btn-apple-primary px-3 py-2">
                    <i class="bi bi-pencil-square me-1"></i> Edit Aset
                </a>
            </div>
        </div>

        <!-- Kartu Informasi Utama -->
        <div class="glass-card p-4 p-md-5 rounded-4 mb-4">
            <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
                <div>
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-2">
                        KIB {{ $inventaris->kib_type }} - {{ 
                            $inventaris->kib_type == 'A' ? 'Tanah' : 
                            ($inventaris->kib_type == 'B' ? 'Peralatan & Mesin' : 
                            ($inventaris->kib_type == 'C' ? 'Gedung & Bangunan' : 
                            ($inventaris->kib_type == 'D' ? 'Jalan, Irigasi & Jaringan' : 
                            ($inventaris->kib_type == 'E' ? 'Aset Tetap Lainnya' : 'Konstruksi Dalam Pengerjaan')))) 
                        }}
                    </span>
                    <h3 class="fw-bold text-body mb-1">{{ $inventaris->nama_barang }}</h3>
                    <p class="text-secondary mb-0">Kode Barang: <code>{{ $inventaris->kode_barang }}</code> &bull; No. Register: {{ $inventaris->nomor_register ?? '-' }}</p>
                </div>
                <div class="text-end">
                    <span class="badge {{ $inventaris->kondisi == 'B' ? 'bg-success' : ($inventaris->kondisi == 'KB' ? 'bg-warning text-dark' : 'bg-danger') }} px-3 py-2 rounded-pill">
                        Kondisi: {{ $inventaris->kondisi == 'B' ? 'Baik (B)' : ($inventaris->kondisi == 'KB' ? 'Kurang Baik (KB)' : 'Rusak Berat (RB)') }}
                    </span>
                </div>
            </div>

            <!-- Tabel Informasi Umum -->
            <h5 class="fw-bold mb-3 text-primary"><i class="bi bi-info-circle me-2"></i>Informasi Umum & Keuangan</h5>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <small class="text-secondary d-block">Tahun Pengadaan</small>
                    <span class="fw-semibold">{{ $inventaris->tahun_pengadaan ?? '-' }}</span>
                </div>
                <div class="col-md-4">
                    <small class="text-secondary d-block">Asal Usul Perolehan</small>
                    <span class="fw-semibold">{{ $inventaris->asal_usul ?? '-' }}</span>
                </div>
                <div class="col-md-4">
                    <small class="text-secondary d-block">Nomor Rekening Belanja</small>
                    <span class="fw-semibold">{{ $inventaris->no_rekening ?? '-' }}</span>
                </div>
                <div class="col-md-4">
                    <small class="text-secondary d-block">Jumlah Satuan</small>
                    <span class="fw-semibold">{{ number_format($inventaris->jumlah, 0, ',', '.') }} Unit</span>
                </div>
                <div class="col-md-4">
                    <small class="text-secondary d-block">Harga Satuan</small>
                    <span class="fw-semibold">Rp {{ number_format($inventaris->harga_satuan, 0, ',', '.') }}</span>
                </div>
                <div class="col-md-4">
                    <small class="text-secondary d-block">Total Harga Keseluruhan</small>
                    <span class="fw-bold text-success fs-5">Rp {{ number_format($inventaris->total_harga, 0, ',', '.') }}</span>
                </div>
            </div>

            <hr class="my-4 opacity-10">

            <!-- ATRIBUT SPESIFIK BERDASARKAN KIB -->
            @if($inventaris->kib_type == 'A')
                <h5 class="fw-bold mb-3 text-success"><i class="bi bi-geo-alt me-2"></i>Atribut Spesifik KIB A (Tanah)</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <small class="text-secondary d-block">Luas Tanah</small>
                        <span class="fw-semibold">{{ $inventaris->luas_m2 ? number_format($inventaris->luas_m2, 2, ',', '.') . ' M²' : '-' }}</span>
                    </div>
                    <div class="col-md-4">
                        <small class="text-secondary d-block">Status Hak Kepemilikan</small>
                        <span class="fw-semibold">{{ $inventaris->status_hak ?? '-' }}</span>
                    </div>
                    <div class="col-md-4">
                        <small class="text-secondary d-block">Nomor & Tanggal Sertifikat</small>
                        <span class="fw-semibold">{{ $inventaris->sertifikat_nomor ?? '-' }} {{ $inventaris->sertifikat_tanggal ? '(' . $inventaris->sertifikat_tanggal->format('d-m-Y') . ')' : '' }}</span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-secondary d-block">Penggunaan Aset</small>
                        <span class="fw-semibold">{{ $inventaris->penggunaan ?? '-' }}</span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-secondary d-block">Letak / Alamat Lengkap</small>
                        <span class="fw-semibold">{{ $inventaris->letak_alamat ?? '-' }}</span>
                    </div>
                </div>
            @elseif($inventaris->kib_type == 'B')
                <h5 class="fw-bold mb-3 text-success"><i class="bi bi-laptop me-2"></i>Atribut Spesifik KIB B (Peralatan & Mesin)</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <small class="text-secondary d-block">Merk / Type</small>
                        <span class="fw-semibold">{{ $inventaris->merk_type ?? '-' }}</span>
                    </div>
                    <div class="col-md-4">
                        <small class="text-secondary d-block">Ukuran / CC</small>
                        <span class="fw-semibold">{{ $inventaris->ukuran_cc ?? '-' }}</span>
                    </div>
                    <div class="col-md-4">
                        <small class="text-secondary d-block">Bahan / Material</small>
                        <span class="fw-semibold">{{ $inventaris->material ?? '-' }}</span>
                    </div>
                    <div class="col-md-3">
                        <small class="text-secondary d-block">Nomor Pabrik</small>
                        <span class="fw-semibold">{{ $inventaris->nomor_pabrik ?? '-' }}</span>
                    </div>
                    <div class="col-md-3">
                        <small class="text-secondary d-block">Nomor Rangka</small>
                        <span class="fw-semibold">{{ $inventaris->nomor_rangka ?? '-' }}</span>
                    </div>
                    <div class="col-md-3">
                        <small class="text-secondary d-block">Nomor Mesin</small>
                        <span class="fw-semibold">{{ $inventaris->nomor_mesin ?? '-' }}</span>
                    </div>
                    <div class="col-md-3">
                        <small class="text-secondary d-block">Nomor Polisi</small>
                        <span class="fw-semibold">{{ $inventaris->nomor_polisi ?? '-' }}</span>
                    </div>
                </div>
            @elseif($inventaris->kib_type == 'C')
                <h5 class="fw-bold mb-3 text-success"><i class="bi bi-building me-2"></i>Atribut Spesifik KIB C (Gedung & Bangunan)</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <small class="text-secondary d-block">Kondisi Bangunan</small>
                        <span class="fw-semibold">{{ $inventaris->kondisi_bangunan ?? '-' }}</span>
                    </div>
                    <div class="col-md-4">
                        <small class="text-secondary d-block">Luas Lantai</small>
                        <span class="fw-semibold">{{ $inventaris->luas_lantai_m2 ? number_format($inventaris->luas_lantai_m2, 2, ',', '.') . ' M²' : '-' }}</span>
                    </div>
                    <div class="col-md-4">
                        <small class="text-secondary d-block">Status Tanah</small>
                        <span class="fw-semibold">{{ $inventaris->status_tanah ?? '-' }}</span>
                    </div>
                </div>
            @elseif($inventaris->kib_type == 'D')
                <h5 class="fw-bold mb-3 text-success"><i class="bi bi-signpost-split me-2"></i>Atribut Spesifik KIB D (Jalan, Irigasi & Jaringan)</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <small class="text-secondary d-block">Panjang</small>
                        <span class="fw-semibold">{{ $inventaris->panjang_km ? number_format($inventaris->panjang_km, 2, ',', '.') . ' KM' : '-' }}</span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-secondary d-block">Lebar</small>
                        <span class="fw-semibold">{{ $inventaris->lebar_m ? number_format($inventaris->lebar_m, 2, ',', '.') . ' Meter' : '-' }}</span>
                    </div>
                </div>
            @elseif($inventaris->kib_type == 'E')
                <h5 class="fw-bold mb-3 text-success"><i class="bi bi-book me-2"></i>Atribut Spesifik KIB E (Aset Tetap Lainnya)</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <small class="text-secondary d-block">Judul Buku / Pencipta</small>
                        <span class="fw-semibold">{{ $inventaris->buku_judul_pencipta ?? '-' }}</span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-secondary d-block">Spesifikasi / Asal Daerah Kesenian</small>
                        <span class="fw-semibold">{{ $inventaris->seni_asal_daerah ?? '-' }}</span>
                    </div>
                </div>
            @elseif($inventaris->kib_type == 'F')
                <h5 class="fw-bold mb-3 text-success"><i class="bi bi-tools me-2"></i>Atribut Spesifik KIB F (Konstruksi Dalam Pengerjaan)</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <small class="text-secondary d-block">Tanggal Mulai Pengerjaan</small>
                        <span class="fw-semibold">{{ $inventaris->tanggal_mulai_pengerjaan ? $inventaris->tanggal_mulai_pengerjaan->format('d-m-Y') : '-' }}</span>
                    </div>
                    <div class="col-md-4">
                        <small class="text-secondary d-block">Status KDP</small>
                        <span class="fw-semibold">{{ $inventaris->status_kdp ?? '-' }}</span>
                    </div>
                    <div class="col-md-4">
                        <small class="text-secondary d-block">Struktur Bangunan</small>
                        <span class="fw-semibold">{{ $inventaris->bertingkat ? 'Bertingkat' : 'Tidak Bertingkat' }} &bull; {{ $inventaris->beton ? 'Beton' : 'Non-Beton' }}</span>
                    </div>
                </div>
            @endif

            <hr class="my-4 opacity-10">

            <!-- DOKUMEN & KETERANGAN -->
            <h5 class="fw-bold mb-3 text-primary"><i class="bi bi-receipt me-2"></i>Dokumen & Catatan</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <small class="text-secondary d-block">Nomor SPL (Surat Perintah Langsung / SP2D)</small>
                    <span class="fw-semibold">{{ $inventaris->nomor_spl ?? '-' }}</span>
                </div>
                <div class="col-md-6">
                    <small class="text-secondary d-block">Tanggal SPL</small>
                    <span class="fw-semibold">{{ $inventaris->tanggal_spl ? $inventaris->tanggal_spl->format('d-m-Y') : '-' }}</span>
                </div>
                <div class="col-12">
                    <small class="text-secondary d-block">Keterangan / Catatan Tambahan</small>
                    <p class="text-body bg-light dark:bg-dark p-3 rounded-4 mt-1 mb-0">{{ $inventaris->keterangan ?? 'Tidak ada keterangan tambahan.' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 