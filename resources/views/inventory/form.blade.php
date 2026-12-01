@extends('layouts.app')

@section('title', ($isEdit ? 'Edit' : 'Tambah') . ' Data Inventaris — SIP SMP Negeri 25 Kota Jambi')
@section('page_title', $isEdit ? 'Edit Data KIB ' . $item->kib_type : 'Kelola Data Inventaris')

@section('content')
<div class="d-flex flex-column gap-4 w-100">
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
        <div>
            <h1 class="h4 fw-bold mb-1">
                {{ $isEdit ? 'Edit Data Inventaris KIB ' . $item->kib_type : 'Entri Data Sarana & Prasarana (KIB A–F)' }}
            </h1>
            <p class="small mb-0" style="color: var(--ios-muted);">
                Setiap unit yang diinput akan otomatis mendapatkan kode unik unit tersendiri untuk pelacakan kondisi dan peminjaman.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-shrink-0">
            @if(! $isEdit)
                <button type="button" class="btn btn-sm btn-outline-success rounded-3 px-3 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#importExcelModalForm">
                    <i class="bi bi-file-earmark-excel me-1"></i> Import Excel
                </button>
            @endif
            <a href="{{ route('inventory.index', ['kib' => old('kib_type', $item->kib_type)]) }}" class="btn btn-sm btn-outline-secondary rounded-3 px-3 py-2 fw-semibold">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
            </a>
        </div>
    </div>

    <form method="POST" action="{{ $isEdit ? route('inventory.update', $item) : route('inventory.store') }}" class="d-flex flex-column gap-4">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <!-- Pemilih Golongan KIB & Kategori Sarana/Prasarana -->
        <div class="ios-card p-4">
            <div class="row g-3">
                <div class="col-md-8">
                    <label for="kibTypeSelect" class="form-label small fw-bold">1. Golongan Kartu Inventaris Barang (KIB) *</label>
                    <select name="kib_type" id="kibTypeSelect" class="form-select rounded-3 fw-semibold" required>
                        @foreach($kibMeta as $code => $meta)
                            <option value="{{ $code }}" {{ old('kib_type', $item->kib_type) === $code ? 'selected' : '' }}>
                                {{ $meta['short'] }} — {{ $meta['title'] }} ({{ $meta['kategori'] }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="kategoriAsetSelect" class="form-label small fw-bold">Klasifikasi Sarana / Prasarana *</label>
                    <select name="kategori_aset" id="kategoriAsetSelect" class="form-select rounded-3 fw-semibold" required>
                        <option value="Sarana" {{ old('kategori_aset', $item->kategori_aset) === 'Sarana' ? 'selected' : '' }}>Sarana (Peralatan / Perlengkapan)</option>
                        <option value="Prasarana" {{ old('kategori_aset', $item->kategori_aset) === 'Prasarana' ? 'selected' : '' }}>Prasarana (Tanah / Gedung / Infrastruktur)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Identitas Umum & Administrasi -->
        <div class="ios-card p-4">
            <h2 class="h6 fw-bold mb-3">2. Identitas Umum, Masa Aus &amp; Administrasi Aset</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nama_barang" class="form-label small fw-semibold">Nama / Jenis Barang *</label>
                    <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $item->nama_barang) }}" required class="form-control rounded-3">
                </div>
                <div class="col-md-3">
                    <label for="kode_barang" class="form-label small fw-semibold">Kode Barang BMD *</label>
                    <input type="text" id="kode_barang" name="kode_barang" value="{{ old('kode_barang', $item->kode_barang) }}" required class="form-control rounded-3 font-mono-tabular">
                </div>
                <div class="col-md-3">
                    <label for="nomor_register" class="form-label small fw-semibold">Nomor Register *</label>
                    <input type="text" id="nomor_register" name="nomor_register" value="{{ old('nomor_register', $item->nomor_register) }}" required class="form-control rounded-3 font-mono-tabular" placeholder="0001">
                </div>

                <div class="col-md-6">
                    <label for="kode_rekening_belanja" class="form-label small fw-semibold">Kode Rekening Belanja *</label>
                    <input type="text" id="kode_rekening_belanja" name="kode_rekening_belanja" value="{{ old('kode_rekening_belanja', $item->kode_rekening_belanja) }}" required class="form-control rounded-3 font-mono-tabular">
                </div>
                <div class="col-md-6">
                    <label for="asal_usul" class="form-label small fw-semibold">Asal Usul / Sumber Dana *</label>
                    <input type="text" id="asal_usul" name="asal_usul" value="{{ old('asal_usul', $item->asal_usul ?? 'BOS Pusat') }}" required class="form-control rounded-3">
                </div>

                <div class="col-md-3">
                    <label for="nomor_spl" class="form-label small fw-semibold">Nomor SPL / Kontrak *</label>
                    <input type="text" id="nomor_spl" name="nomor_spl" value="{{ old('nomor_spl', $item->nomor_spl) }}" required class="form-control rounded-3 font-mono-tabular">
                </div>
                <div class="col-md-3">
                    <label for="tanggal_spl" class="form-label small fw-semibold">Tanggal SPL *</label>
                    <input type="date" id="tanggal_spl" name="tanggal_spl" value="{{ old('tanggal_spl', $item->tanggal_spl?->format('Y-m-d')) }}" required class="form-control rounded-3">
                </div>
                <div class="col-md-3">
                    <label for="tahun_perolehan" class="form-label small fw-semibold">Tahun Perolehan *</label>
                    <input type="number" id="tahun_perolehan" name="tahun_perolehan" value="{{ old('tahun_perolehan', $item->tahun_perolehan ?? date('Y')) }}" min="1950" max="2100" required class="form-control rounded-3 font-mono-tabular">
                </div>
                <div class="col-md-3">
                    <label for="masa_aus" class="form-label small fw-semibold">Masa Aus / Umur Pakai (Tahun) *</label>
                    <input type="number" id="masa_aus" name="masa_aus" value="{{ old('masa_aus', $item->masa_aus ?? 5) }}" min="1" max="100" required class="form-control rounded-3 font-mono-tabular">
                </div>

                <div class="col-md-2">
                    <label for="jumlah" class="form-label small fw-semibold">Jumlah Unit *</label>
                    <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah', $item->jumlah ?? 1) }}" min="1" required class="form-control rounded-3 font-mono-tabular">
                </div>
                <div class="col-md-2">
                    <label for="satuan" class="form-label small fw-semibold">Satuan *</label>
                    <input type="text" id="satuan" name="satuan" value="{{ old('satuan', $item->satuan ?? 'Unit') }}" required class="form-control rounded-3">
                </div>
                <div class="col-md-3">
                    <label for="harga_satuan" class="form-label small fw-semibold">Harga Satuan (Rp) *</label>
                    <input type="number" id="harga_satuan" name="harga_satuan" value="{{ old('harga_satuan', $item->harga_satuan ?? 0) }}" min="0" required class="form-control rounded-3 font-mono-tabular">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Total Harga (Tersimpan)</label>
                    <div id="totalHargaPreview" class="form-control rounded-3 font-mono-tabular fw-bold text-primary" style="background-color: var(--ios-surface-alt);">
                        Rp {{ number_format((int) old('jumlah', $item->jumlah ?? 1) * (int) old('harga_satuan', $item->harga_satuan ?? 0), 0, ',', '.') }}
                    </div>
                </div>
                <div class="col-md-2">
                    <label for="kondisi" class="form-label small fw-semibold">Kondisi Awal *</label>
                    <select id="kondisi" name="kondisi" required class="form-select rounded-3">
                        <option value="B" {{ old('kondisi', $item->kondisi) === 'B' ? 'selected' : '' }}>Baik (B)</option>
                        <option value="KB" {{ old('kondisi', $item->kondisi) === 'KB' ? 'selected' : '' }}>Kurang Baik (KB)</option>
                        <option value="RB" {{ old('kondisi', $item->kondisi) === 'RB' ? 'selected' : '' }}>Rusak Berat (RB)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Atribut Dinamis Khusus KIB -->
        <div class="ios-card p-4">
            <h2 class="h6 fw-bold mb-1" id="dynamicSectionTitle">3. Atribut Khusus KIB {{ old('kib_type', $item->kib_type) }}</h2>
            <p class="small mb-3" style="color: var(--ios-muted);">Kolom di bawah ini menyesuaikan golongan KIB yang dipilih secara otomatis.</p>
            <div class="row g-3" id="dynamicFieldsContainer"></div>

            <div class="mt-3">
                <label for="keterangan" class="form-label small fw-semibold">Keterangan Tambahan</label>
                <textarea id="keterangan" name="keterangan" rows="2" class="form-control rounded-3">{{ old('keterangan', $item->keterangan) }}</textarea>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('inventory.index', ['kib' => old('kib_type', $item->kib_type)]) }}" class="btn btn-outline-secondary rounded-3 px-4 fw-semibold">Batal</a>
            <button type="submit" class="btn btn-apple-primary px-4 py-2">
                <i class="bi bi-check2-circle me-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Data & Generate Kode Unit' }}
            </button>
        </div>
    </form>
</div>

@if(! $isEdit)
    <div class="modal fade" id="importExcelModalForm" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('inventory.import') }}" enctype="multipart/form-data" class="modal-content p-2">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title h6 fw-bold"><i class="bi bi-file-earmark-excel text-success me-2"></i>Import Data Aset dari Excel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body d-flex flex-column gap-3">
                    <p class="small text-muted mb-0">
                        Unggah file Excel (<strong>.xlsx</strong>, <strong>.xls</strong>, atau <strong>.csv</strong>) sesuai format template resmi.
                    </p>
                    <div>
                        <a href="{{ route('inventory.template') }}" class="btn btn-sm btn-outline-primary rounded-3 fw-semibold">
                            <i class="bi bi-download me-1"></i> Unduh Template Excel (.xlsx)
                        </a>
                    </div>
                    <div>
                        <label for="file_excel_form" class="form-label small fw-semibold">Pilih File Excel *</label>
                        <input type="file" id="file_excel_form" name="file_excel" accept=".xlsx,.xls,.csv" required class="form-control">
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

@push('scripts')
<script>
    (function () {
        const dynamicFieldsMap = @json($dynamicFields);
        const kibMeta = @json($kibMeta);
        const initialDetails = @json(old('details', $item->details ?? []));
        const isEdit = @json($isEdit);

        const kibSelect = document.getElementById('kibTypeSelect');
        const kategoriSelect = document.getElementById('kategoriAsetSelect');
        const masaAusInput = document.getElementById('masa_aus');
        const container = document.getElementById('dynamicFieldsContainer');
        const titleEl = document.getElementById('dynamicSectionTitle');
        const jumlahInput = document.getElementById('jumlah');
        const hargaInput = document.getElementById('harga_satuan');
        const totalPreview = document.getElementById('totalHargaPreview');
        const satuanInput = document.getElementById('satuan');
        const kodeRekInput = document.getElementById('kode_rekening_belanja');
        const kodeBarangInput = document.getElementById('kode_barang');
        const tanggalSplInput = document.getElementById('tanggal_spl');
        const tahunPerolehanInput = document.getElementById('tahun_perolehan');

        function renderDynamicFields(kib) {
            const specs = dynamicFieldsMap[kib] || [];
            titleEl.textContent = `3. Atribut Khusus KIB ${kib} (${kibMeta[kib]?.title || ''})`;
            container.innerHTML = '';

            specs.forEach(function (spec) {
                const col = document.createElement('div');
                col.className = `col-md-${spec.col || 6}`;

                const label = document.createElement('label');
                label.className = 'form-label small fw-semibold';
                label.setAttribute('for', `detail_${spec.key}`);
                label.textContent = spec.label + (spec.required ? ' *' : '');

                const currentVal = initialDetails[spec.key] ?? '';
                let inputEl;

                if (spec.type === 'select') {
                    inputEl = document.createElement('select');
                    inputEl.className = 'form-select rounded-3';
                    (spec.options || []).forEach(function (opt) {
                        const o = document.createElement('option');
                        o.value = opt;
                        o.textContent = opt;
                        if (String(currentVal) === String(opt)) o.selected = true;
                        inputEl.appendChild(o);
                    });
                } else {
                    inputEl = document.createElement('input');
                    inputEl.type = spec.type;
                    inputEl.className = 'form-control rounded-3';
                    inputEl.value = currentVal;
                    if (spec.placeholder) inputEl.placeholder = spec.placeholder;
                    if (spec.type === 'number') {
                        inputEl.min = '0';
                        if (spec.key === 'persentaseProgres') inputEl.max = '100';
                    }
                }

                inputEl.id = `detail_${spec.key}`;
                inputEl.name = `details[${spec.key}]`;
                if (spec.required) inputEl.required = true;

                col.appendChild(label);
                col.appendChild(inputEl);
                container.appendChild(col);
            });
        }

        function updateTotal() {
            const jml = Math.max(0, Number(jumlahInput.value || 0));
            const hrg = Math.max(0, Number(hargaInput.value || 0));
            totalPreview.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(jml * hrg);
        }

        function syncTahunFromSpl() {
            if (!tanggalSplInput || !tahunPerolehanInput) return;
            const val = tanggalSplInput.value;
            if (val && val.length >= 4) {
                const year = parseInt(val.substring(0, 4), 10);
                if (!isNaN(year) && year >= 1950 && year <= 2100) {
                    tahunPerolehanInput.value = year;
                }
            }
        }

        kibSelect.addEventListener('change', function () {
            const k = kibSelect.value;
            renderDynamicFields(k);
            if (kibMeta[k]) {
                if (kategoriSelect) kategoriSelect.value = kibMeta[k].kategori;
                if (!isEdit) {
                    satuanInput.value = kibMeta[k].satuan;
                    if (masaAusInput) masaAusInput.value = kibMeta[k].masa_aus;
                    if (!kodeRekInput.value) kodeRekInput.value = kibMeta[k].rekening;
                    if (!kodeBarangInput.value) kodeBarangInput.value = kibMeta[k].kode_prefix + '.001';
                }
            }
        });

        if (tanggalSplInput) {
            tanggalSplInput.addEventListener('change', syncTahunFromSpl);
        }

        jumlahInput.addEventListener('input', updateTotal);
        hargaInput.addEventListener('input', updateTotal);

        renderDynamicFields(kibSelect.value);
        updateTotal();
    })();
</script>
@endpush