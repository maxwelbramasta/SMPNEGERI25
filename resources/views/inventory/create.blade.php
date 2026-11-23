@extends('layouts.app')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h2 class="fw-bold mb-1">Tambah Data Inventaris</h2>
        <p class="text-secondary mb-0">Masukkan data aset baru untuk KIB {{ $selectedKib !== 'ALL' ?$selectedKib : '' }}</p>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="{{ route('inventaris.index', ['tab' => $selectedKib]) }}" class="btn btn-light glass-card rounded-pill px-4 py-2 shadow-sm border">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-12">
        <div class="glass-card p-4 p-md-5 rounded-4 border-0">
            <form action="{{ route('inventaris.store') }}" method="POST">
                @csrf
                
                <h5 class="fw-bold text-primary mb-4"><i class="bi bi-info-circle me-2"></i>Informasi Umum Aset</h5>
                
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary">Periode Tahun Ajaran</label>
                        <select name="periode_ajaran" class="form-select rounded-3 py-2" required>
                            <option value="2024/2025" {{ old('periode_ajaran') == '2024/2025' ? 'selected' : '' }}>2024/2025</option>
                            <option value="2025/2026" {{ old('periode_ajaran', '2025/2026') == '2025/2026' ? 'selected' : '' }}>2025/2026</option>
                            <option value="2026/2027" {{ old('periode_ajaran') == '2026/2027' ? 'selected' : '' }}>2026/2027</option>
                            <option value="2027/2028" {{ old('periode_ajaran') == '2027/2028' ? 'selected' : '' }}>2027/2028</option>
                        </select>
                        @error('periode_ajaran') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary">Jenis KIB</label>
                        <select name="kib_type" class="form-select rounded-3 py-2" required>
                            <option value="A" {{ (old('kib_type', $selectedKib) == 'A') ? 'selected' : '' }}>KIB A - Tanah</option>
                            <option value="B" {{ (old('kib_type', $selectedKib) == 'B') ? 'selected' : '' }}>KIB B - Peralatan & Mesin</option>
                            <option value="C" {{ (old('kib_type', $selectedKib) == 'C') ? 'selected' : '' }}>KIB C - Gedung & Bangunan</option>
                            <option value="D" {{ (old('kib_type', $selectedKib) == 'D') ? 'selected' : '' }}>KIB D - Jalan, Irigasi & Jaringan</option>
                            <option value="E" {{ (old('kib_type', $selectedKib) == 'E') ? 'selected' : '' }}>KIB E - Aset Tetap Lainnya</option>
                            <option value="F" {{ (old('kib_type', $selectedKib) == 'F') ? 'selected' : '' }}>KIB F - Konstruksi Dalam Pengerjaan</option>
                        </select>
                        @error('kib_type') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control rounded-3 py-2" value="{{ old('nama_barang') }}" placeholder="Contoh: Laptop Asus / Meja Guru" required>
                        @error('nama_barang') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary">Kode Barang</label>
                        <input type="text" name="kode_barang" class="form-control rounded-3 py-2" value="{{ old('kode_barang') }}" placeholder="Contoh: 02.06.01.03.002" required>
                        @error('kode_barang') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary">Nomor Register</label>
                        <input type="text" name="nomor_register" class="form-control rounded-3 py-2" value="{{ old('nomor_register') }}" placeholder="Contoh: 0001">
                        @error('nomor_register') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary">Tahun Pengadaan / Cetak</label>
                        <input type="number" name="tahun_pengadaan" class="form-control rounded-3 py-2" value="{{ old('tahun_pengadaan') }}" placeholder="Contoh: 2024" required>
                        @error('tahun_pengadaan') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary">Asal Usul / Cara Perolehan</label>
                        <input type="text" name="asal_usul" class="form-control rounded-3 py-2" value="{{ old('asal_usul') }}" placeholder="Contoh: APBD / Bantuan BOS" required>
                        @error('asal_usul') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary">Kondisi Barang</label>
                        <select name="kondisi" class="form-select rounded-3 py-2" required>
                            <option value="B" {{ old('kondisi') == 'B' ? 'selected' : '' }}>Baik (B)</option>
                            <option value="KB" {{ old('kondisi') == 'KB' ? 'selected' : '' }}>Kurang Baik (KB)</option>
                            <option value="RB" {{ old('kondisi') == 'RB' ? 'selected' : '' }}>Rusak Berat (RB)</option>
                        </select>
                        @error('kondisi') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-bold small text-secondary">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control rounded-3 py-2" value="{{ old('jumlah', 1) }}" min="1" required>
                        @error('jumlah') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary">Harga Satuan (Rp)</label>
                        <input type="number" name="harga_satuan" class="form-control rounded-3 py-2" value="{{ old('harga_satuan') }}" placeholder="Contoh: 5000000" required>
                        @error('harga_satuan') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>

                <h5 class="fw-bold text-primary mt-5 mb-4"><i class="bi bi-journal-text me-2"></i>Atribut Tambahan (Khusus KIB E & Dokumen)</h5>
                
                <div class="card p-4 bg-light bg-opacity-50 border-0 rounded-4 mb-4">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-secondary">Judul / Pencipta Buku</label>
                            <input type="text" name="buku_judul_pencipta" class="form-control rounded-3 py-2" value="{{ old('buku_judul_pencipta') }}" placeholder="Diisi jika aset berupa buku">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-secondary">Spesifikasi Buku</label>
                            <input type="text" name="buku_spesifikasi" class="form-control rounded