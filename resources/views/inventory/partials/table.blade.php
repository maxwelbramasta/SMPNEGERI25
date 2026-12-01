@php
    $canEdit = auth()->user()?->canEditInventory() ?? false;
    $canDelete = auth()->user()?->canDeleteInventory() ?? false;
@endphp

@if($items->isEmpty())
    <div class="p-5 text-center">
        <h2 class="h6 fw-bold mb-2">Tidak ada data aset yang sesuai</h2>
        <p class="small mx-auto mb-3" style="max-width: 480px; color: var(--ios-muted);">
            Ubah filter Sarana/Prasarana, kondisi, tahun, atau tambahkan data inventaris baru.
        </p>
        @if($canEdit)
            <a href="{{ route('inventory.create', ['kib' => $activeTab === 'ALL' ? 'B' : $activeTab]) }}" class="btn btn-apple-primary">
                Tambah Data {{ $activeTab === 'ALL' ? 'Inventaris' : 'KIB ' . $activeTab }}
            </a>
        @endif
    </div>
@else
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead style="background-color: var(--ios-surface-alt);">
                <tr class="text-uppercase" style="font-size: 11px; color: var(--ios-muted);">
                    <th class="py-3 px-3">Jenis / Kode</th>
                    <th class="py-3 px-3">Nama Barang &amp; Lokasi</th>
                    <th class="py-3 px-3">Atribut &amp; Masa Aus</th>
                    <th class="py-3 px-3">Jumlah &amp; Kode Unit</th>
                    <th class="py-3 px-3">Kondisi &amp; Status</th>
                    @if($canEdit || $canDelete)
                        <th class="py-3 px-3 text-end">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    @php
                        $ausInfo = $item->statusMasaAus();
                        $dipinjamCount = $item->units->where('status_pinjam', 'Dipinjam')->count();
                        $rusakCount = $item->units->whereIn('kondisi', ['KB', 'RB'])->count();
                    @endphp
                    <tr>
                        <td class="px-3 font-mono-tabular">
                            <div class="d-flex align-items-center gap-1 mb-1">
                                <span class="badge rounded-pill {{ $item->kategori_aset === 'Sarana' ? 'text-bg-primary' : 'text-bg-info' }}" style="font-size: 10px;">
                                    {{ $item->kategori_aset }}
                                </span>
                                <span class="badge rounded-pill text-bg-secondary" style="font-size: 10px;">
                                    KIB {{ $item->kib_type }}
                                </span>
                            </div>
                            <div class="fw-semibold">Reg. {{ $item->nomor_register }}</div>
                            <div style="font-size: 11px; color: var(--ios-muted);">{{ $item->kode_barang }}</div>
                        </td>
                        <td class="px-3" style="max-width: 240px;">
                            <div class="fw-semibold">{{ $item->nama_barang }}</div>
                            <div class="text-truncate" style="font-size: 11px; color: var(--ios-muted);">
                                Lokasi: {{ $item->lokasi ?: '-' }}
                            </div>
                            <div class="font-mono-tabular" style="font-size: 11px; color: var(--ios-muted);">
                                Perolehan: {{ $item->tahun_perolehan }} ({{ $item->asal_usul }})
                            </div>
                        </td>
                        <td class="px-3" style="max-width: 230px;">
                            <div class="text-truncate fw-medium">{{ $item->spesifikasiRingkas() }}</div>
                            <div class="mt-1 fw-semibold {{ $ausInfo['badge_class'] }}" style="font-size: 11px;">
                                <i class="bi bi-hourglass-split me-1"></i>Masa Aus {{ $item->masa_aus }} Thn · {{ $ausInfo['label'] }}
                            </div>
                        </td>
                        <td class="px-3 font-mono-tabular">
                            <div class="fw-bold">{{ number_format($item->jumlah, 0, ',', '.') }} {{ $item->satuan }}</div>
                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-0 mt-1" style="font-size: 11px;" data-bs-toggle="modal" data-bs-target="#unitsModal{{ $item->id }}">
                                <i class="bi bi-upc-scan me-1"></i>Lihat {{ $item->units->count() }} Kode Unit
                            </button>
                        </td>
                        <td class="px-3">
                            <div class="fw-semibold {{ $item->kondisi === 'B' ? 'text-success' : ($item->kondisi === 'KB' ? 'text-warning' : 'text-danger') }}">
                                {{ $item->kondisiLabel() }}
                                @if($rusakCount > 0)
                                    <span class="small fw-normal">({{ $rusakCount }} unit bermasalah)</span>
                                @endif
                            </div>
                            @if($dipinjamCount > 0)
                                <span class="badge rounded-pill text-bg-warning mt-1" style="font-size: 10px;">
                                    <i class="bi bi-arrow-left-right me-1"></i>{{ $dipinjamCount }} Unit Sedang Dipinjam
                                </span>
                            @else
                                <div style="font-size: 11px; color: var(--ios-muted);">Semua unit tersedia</div>
                            @endif
                        </td>
                        @if($canEdit || $canDelete)
                            <td class="px-3 text-end text-nowrap">
                                @if($canEdit)
                                    <a href="{{ route('inventory.edit', $item) }}" class="btn btn-sm btn-outline-primary rounded-3" aria-label="Edit {{ $item->nama_barang }}">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                @endif
                                @if($canDelete)
                                    <form method="POST" action="{{ route('inventory.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Hapus {{ addslashes($item->nama_barang) }} dari KIB {{ $item->kib_type }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" aria-label="Hapus {{ $item->nama_barang }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal Daftar Kode Unik per Unit untuk masing-masing barang -->
    @foreach($items as $item)
        <div class="modal fade" id="unitsModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content p-2">
                    <div class="modal-header border-0 pb-1">
                        <div>
                            <h5 class="modal-title h6 fw-bold mb-0">Daftar Kode Unik Unit — {{ $item->nama_barang }}</h5>
                            <div class="small text-muted">{{ $item->kategori_aset }} · KIB {{ $item->kib_type }} · Total {{ $item->units->count() }} {{ $item->satuan }}</div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table class="table table-sm align-middle small mb-0">
                                <thead>
                                    <tr class="text-muted" style="font-size: 11px;">
                                        <th>Unit</th>
                                        <th>Kode Unik Unit</th>
                                        <th>Status</th>
                                        <th>Kondisi Fisik</th>
                                        @if($canEdit)
                                            <th>Update Kondisi Unit</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($item->units as $u)
                                        <tr>
                                            <td class="font-mono-tabular">#{{ $u->unit_number }}</td>
                                            <td class="font-mono-tabular fw-bold text-primary">{{ $u->kode_unit }}</td>
                                            <td>
                                                @if($u->status_pinjam === 'Dipinjam')
                                                    <span class="badge rounded-pill text-bg-warning">
                                                        Dipinjam ({{ $u->activeLoan?->nama_peminjam ?? '-' }})
                                                    </span>
                                                @else
                                                    <span class="badge rounded-pill text-bg-success">Tersedia</span>
                                                @endif
                                            </td>
                                            <td class="fw-semibold {{ $u->kondisi === 'B' ? 'text-success' : ($u->kondisi === 'KB' ? 'text-warning' : 'text-danger') }}">
                                                {{ $u->kondisiLabel() }}
                                            </td>
                                            @if($canEdit)
                                                <td>
                                                    <form method="POST" action="{{ route('inventory.unit.update', $u) }}" class="d-flex align-items-center gap-1">
                                                        @csrf
                                                        @method('PUT')
                                                        <select name="kondisi" class="form-select form-select-sm py-1" style="width: 145px;">
                                                            <option value="B" {{ $u->kondisi === 'B' ? 'selected' : '' }}>Baik (B)</option>
                                                            <option value="KB" {{ $u->kondisi === 'KB' ? 'selected' : '' }}>Kurang Baik (KB)</option>
                                                            <option value="RB" {{ $u->kondisi === 'RB' ? 'selected' : '' }}>Rusak Berat (RB)</option>
                                                        </select>
                                                        <button type="submit" class="btn btn-sm btn-apple-primary py-1 px-2">Simpan</button>
                                                    </form>
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endif