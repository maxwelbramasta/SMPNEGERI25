@php
    $canEdit = auth()->user()?->canEditInventory() ?? false;
    $canDelete = auth()->user()?->canDeleteInventory() ?? false;
@endphp

@if($items->isEmpty())
    <div class="p-5 text-center">
        <h2 class="h6 fw-bold mb-2">
            @if($search !== '' || $kondisi !== 'ALL' || $tahun !== 'ALL')
                Tidak ada data yang sesuai di {{ $activeTab === 'ALL' ? 'daftar inventaris' : 'KIB ' . $activeTab }}
            @else
                Belum ada data aset pada {{ $activeTab === 'ALL' ? 'daftar inventaris' : 'KIB ' . $activeTab }}
            @endif
        </h2>
        <p class="small mx-auto mb-3" style="max-width: 480px; color: var(--ios-muted);">
            @if(($search !== '' || $kondisi !== 'ALL' || $tahun !== 'ALL') && $activeTab !== 'ALL' && ($countsByKib['ALL'] ?? 0) > 0)
                Ditemukan {{ $countsByKib['ALL'] }} aset yang cocok pada golongan KIB lain. Pilih golongan KIB di bawah ini atau tampilkan Semua Data.
            @elseif($search !== '' || $kondisi !== 'ALL' || $tahun !== 'ALL')
                Ubah kata kunci pencarian di header atau atur ulang filter kondisi dan tahun.
            @else
                @if($canEdit)
                    Silakan tambahkan data inventaris baru untuk {{ $activeTab === 'ALL' ? 'KIB A–F' : 'KIB ' . $activeTab }}.
                @else
                    Belum tersedia catatan aset untuk golongan ini.
                @endif
            @endif
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            @if($search !== '' || $kondisi !== 'ALL' || $tahun !== 'ALL')
                @if($activeTab !== 'ALL' && ($countsByKib['ALL'] ?? 0) > 0)
                    @foreach(['A', 'B', 'C', 'D', 'E', 'F'] as $kCode)
                        @if($kCode !== $activeTab && ($countsByKib[$kCode] ?? 0) > 0)
                            <a href="{{ route('inventory.index', ['kib' => $kCode, 'q' => $search, 'kondisi' => $kondisi, 'tahun' => $tahun]) }}" class="btn btn-apple-primary">
                                Lihat KIB {{ $kCode }} ({{ $countsByKib[$kCode] }})
                            </a>
                        @endif
                    @endforeach
                    <a href="{{ route('inventory.index', ['kib' => 'ALL', 'q' => $search, 'kondisi' => $kondisi, 'tahun' => $tahun]) }}" class="btn btn-sm btn-outline-secondary rounded-3 px-3 py-2 fw-semibold">
                        Semua Data ({{ $countsByKib['ALL'] }})
                    </a>
                @endif
                <a href="{{ route('inventory.index', ['kib' => $activeTab]) }}" class="btn btn-sm btn-outline-secondary rounded-3 px-3 py-2 fw-semibold">
                    Atur Ulang Filter
                </a>
            @elseif($canEdit)
                <a href="{{ route('inventory.create', ['kib' => $activeTab === 'ALL' ? 'B' : $activeTab]) }}" class="btn btn-apple-primary">
                    Tambah Data {{ $activeTab === 'ALL' ? 'Inventaris' : 'KIB ' . $activeTab }}
                </a>
            @endif
        </div>
    </div>
@else
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead style="background-color: var(--ios-surface-alt);">
                <tr class="text-uppercase" style="font-size: 11px; color: var(--ios-muted);">
                    @if($activeTab === 'ALL')
                        <th class="py-3 px-3">KIB</th>
                    @endif
                    <th class="py-3 px-3">Reg / Kode</th>
                    <th class="py-3 px-3">Nama Barang &amp; Rek. Belanja</th>
                    <th class="py-3 px-3">{{ $activeTab === 'ALL' ? 'Spesifikasi & Lokasi' : 'Atribut Khusus KIB ' . $activeTab }}</th>
                    <th class="py-3 px-3">SPL &amp; Tahun</th>
                    <th class="py-3 px-3 text-end">Nilai Perolehan</th>
                    <th class="py-3 px-3">Kondisi</th>
                    @if($canEdit || $canDelete)
                        <th class="py-3 px-3 text-end">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    <tr>
                        @if($activeTab === 'ALL')
                            <td class="px-3 fw-bold text-primary">KIB {{ $item->kib_type }}</td>
                        @endif
                        <td class="px-3 font-mono-tabular">
                            <div class="fw-semibold">Reg. {{ $item->nomor_register }}</div>
                            <div style="font-size: 11px; color: var(--ios-muted);">{{ $item->kode_barang }}</div>
                        </td>
                        <td class="px-3" style="max-width: 230px;">
                            <div class="fw-semibold">{{ $item->nama_barang }}</div>
                            <div class="font-mono-tabular text-truncate" style="font-size: 11px; color: var(--ios-muted);">
                                Rek: {{ $item->kode_rekening_belanja }} · {{ $item->asal_usul }}
                            </div>
                        </td>
                        <td class="px-3" style="max-width: 230px;">
                            <div class="text-truncate fw-medium">{{ $item->spesifikasiRingkas() }}</div>
                            <div class="text-truncate" style="font-size: 11px; color: var(--ios-muted);">
                                Lokasi: {{ $item->lokasi ?: '-' }}
                            </div>
                        </td>
                        <td class="px-3 font-mono-tabular">
                            <div>{{ $item->nomor_spl }}</div>
                            <div style="font-size: 11px; color: var(--ios-muted);">
                                {{ $item->tanggal_spl?->format('d/m/Y') }} · {{ $item->tahun_perolehan }}
                            </div>
                        </td>
                        <td class="px-3 text-end font-mono-tabular">
                            <div class="fw-bold">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</div>
                            <div style="font-size: 11px; color: var(--ios-muted);">
                                {{ number_format($item->jumlah, 0, ',', '.') }} {{ $item->satuan }} × Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                            </div>
                        </td>
                        <td class="px-3 fw-semibold {{ $item->kondisi === 'B' ? 'text-success' : ($item->kondisi === 'KB' ? 'text-warning' : 'text-danger') }}">
                            {{ $item->kondisiLabel() }}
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
@endif