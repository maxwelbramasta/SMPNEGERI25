@extends('layouts.app')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h2 class="fw-bold mb-1">Edit Data Inventaris</h2>
        <p class="text-secondary mb-0">Perbarui informasi aset KIB {{ $inventaris->kib_type }} - {{$inventaris->nama_barang }}</p>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="{{ route('inventaris.index', ['tab' => $inventaris->kib_type]) }}" class="btn btn-light glass-card rounded-pill px-4 py-2 shadow-sm border">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-12">
        <div class="glass-card p-4 p-md-5 rounded-4 border-0">
            <form action="{{ route('inventaris.update', $inventaris->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <h5 class="fw-bold text-primary mb-4"><i class="bi bi-info-circle me-2"></i>Informasi Umum Aset</h5>
                
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary">Periode Tahun Ajaran</label>
                        <select name="periode_ajaran" class="form-select rounded-3 py-2" required>
                            <option value="2024/2025" {{ old('periode_ajaran', $inventaris->periode_ajaran) == '2024/2025' ? 'selected' : '' }}>2024/2025</option>
                            <option value="2025/2026" {{ old('periode_ajaran', $inventaris->periode_ajaran) == '2025/2026' ? 'selected' : '' }}>2025/2026</option>
                            <option value="2026/2027" {{ old('periode_ajaran', $inventaris->periode_ajaran) == '2026/2027' ? 'selected' : '' }}>2026/2027</option>
                            <option value="2027/2028" {{ old('periode_ajaran', $inventaris->periode_ajaran) == '2027/2028' ? 'selected' : '' }}>2027/2028</option>
                        </select>
                        @error('periode_ajaran') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary">Jenis KIB</label>
                        <select name="kib_type" class="form-select rounded-3 py-2" required>
                            <option value="A" {{ (old('kib_type', $inventaris->kib_type) == 'A') ? 'selected' : '' }}>KIB A - Tanah</option>
                            <option value="B" {{ (old('kib_type', $inventaris->kib_type) == 'B') ? 'selected' : '' }}>KIB B - Peralatan & Mesin</option>
                            <option value="C" {{ (old('kib_type', $inventaris->kib_type) == 'C') ? 'selected' : '' }}>KIB C - Gedung & Bangunan</option>
                            <option value="D" {{ (old('kib_type', $inventaris->kib_type) == 'D') ? 'selected' : '' }}>KIB D - Jalan, Irigasi & Jaringan</option>
                            <option value="E" {{ (old('kib_type', $inventaris->kib_type) == 'E') ? 'selected' : '' }}>KIB E - Aset Tetap Lainnya</option>
                            <option value="F" {{ (old('kib_type', $inventaris->kib_type) == 'F') ? 'selected' : '' }}>KIB F - Konstruksi Dalam Pengerjaan</option>
                        </select>
                        @error('kib_type') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control rounded-3 py-2" value="{{ old('nama_barang', $inventaris->nama_barang) }}" required>
                        @error('nama_barang') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary">Kode Barang</label>
                        <input type="text" name="kode_barang" class="form-control rounded-3 py-2" value="{{ old('kode_barang', $inventaris->kode_barang) }}" required>
                        @error('kode_barang') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary">Nomor Register</label>
                        <input type="text" name="nomor_register" class="form-control rounded-3 py-2" value="{{ old('nomor_register', $inventaris->nomor_register) }}">
                        @error('nomor_register') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary">Tahun Pengadaan / Cetak</label>
                        <input type="number" name="tahun_pengadaan" class="form-control rounded-3 py-2" value="{{ old('tahun_pengadaan', $inventaris->tahun_pengadaan) }}" required>
                        @error('tahun_pengadaan') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary">Asal Usul / Cara Perolehan</label>
                        <input type="text" name="asal_usul" class="form-control rounded-3 py-2" value="{{ old('asal_usul', $inventaris->asal_usul) }}" required>
                        @error('asal_usul') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary">Kondisi Barang</label>
                        <select name="kondisi" class="form-select rounded-3 py-2" required>
                            <option value="B" {{ old('kondisi', $inventaris->kondisi) == 'B' ? 'selected' : '' }}>Baik (B)</option>
                            <option value="KB" {{ old('kondisi', $inventaris->kondisi) == 'KB' ? 'selected' : '' }}>Kurang Baik (KB)</option>
                            <option value="RB" {{ old('kondisi', $inventaris->kondisi) == 'RB' ? 'selected' : '' }}>Rusak Berat (RB)</option>
                        </select>
                        @error('kondisi') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-bold small text-secondary">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control rounded-3 py-2" value="{{ old('jumlah', $inventaris->jumlah) }}" min="1" required>
                        @error('jumlah') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-secondary">Harga Satuan (Rp)</label>
                        <input type="number" name="harga_satuan" class="form-control rounded-3 py-2" value="{{ old('harga_satuan', $inventaris->harga_satuan) }}" required>
                        @error('harga_satuan') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>

                <h5 class="fw-bold text-primary mt-5 mb-4"><i class="bi bi-journal-text me-2"></i>Atribut Tambahan (Khusus KIB E & Dokumen)</h5>
                
                <div class="card p-4 bg-light bg-opacity-50 border-0 rounded-4 mb-4">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-secondary">Judul / Pencipta Buku</label>
                            <input type="text" name="buku_judul_pencipta" class="form-control rounded-3 py-2" value="{{ old('buku_judul_pencipta', $inventaris->buku_judul_pencipta) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-secondary">Spesifikasi Buku</label>
                            <input type="text" name="buku_spesifikasi" class="form-control rounded-3 py-2" value="{{ old('buku_spesifikasi', $inventaris->buku_spesifikasi) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-secondary">Jumlah Buku</label>
                            <input type="number" name="buku_jumlah" class="form-control rounded-3 py-2" value="{{ old('buku_jumlah', $inventaris->buku_jumlah) }}">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold small text-secondary">Asal Kesenian</label>
                            <input type="text" name="seni_asal_daerah" class="form-control rounded-3 py-2" value="{{ old('seni_asal_daerah', $inventaris->seni_asal_daerah) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold small text-secondary">Pencipta Kesenian</label>
                            <input type="text" name="seni_pencipta" class="form-control rounded-3 py-2" value="{{ old('seni_pencipta', $inventaris->seni_pencipta) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold small text-secondary">Bahan Kesenian</label>
                            <input type="text" name="seni_bahan" class="form-control rounded-3 py-2" value="{{ old('seni_bahan', $inventaris->seni_bahan) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold small text-secondary">Jumlah Kesenian</label>
                            <input type="number" name="seni_jumlah" class="form-control rounded-3 py-2" value="{{ old('seni_jumlah', $inventaris->seni_jumlah) }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-secondary">Kode Rekening Belanja</label>
                            <input type="text" name="no_rekening" class="form-control rounded-3 py-2" value="{{ old('no_rekening', $inventaris->no_rekening) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-secondary">Nomor SPL</label>
                            <input type="text" name="nomor_spl" class="form-control rounded-3 py-2" value="{{ old('nomor_spl', $inventaris->nomor_spl) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-secondary">Tanggal SPL</label>
                            <input type="date" name="tanggal_spl" class="form-control rounded-3 py-2" value="{{ old('tanggal_spl', $inventaris->tanggal_spl ? \Carbon\Carbon::parse($inventaris->tanggal_spl)->format('Y-m-d') : '') }}">
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small text-secondary">Keterangan / Lokasi Ruangan</label>
                    <textarea name="keterangan" rows="3" class="form-control rounded-3">{{ old('keterangan', $inventaris->keterangan) }}</textarea>
                </div>

                <hr class="my-4 opacity-25">
                
                <div class="d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-apple-primary rounded-pill px-4 py-2"><i class="bi bi-save me-1"></i> Perbarui Data Inventaris</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection