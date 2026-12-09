@extends('layouts.app')

@section('title', 'Peminjaman & Pengembalian Aset — SIP SMP Negeri 25 Kota Jambi')
@section('page_title', 'Peminjaman & Sirkulasi Aset')

@section('content')
@php
    $canLoan = auth()->user()?->canManageLoans() ?? false;
    $inventoriesForJs = $loanableInventories->map(fn ($inv) => [
        'id' => $inv->id,
        'kib_type' => $inv->kib_type,
        'nama_barang' => $inv->nama_barang,
        'lokasi' => $inv->lokasi ?: '-',
        'units' => $inv->units->map(fn ($u) => [
            'id' => $u->id,
            'unit_number' => $u->unit_number,
            'kode_unit' => $u->kode_unit,
            'kondisi' => $u->kondisi,
            'kondisi_label' => $u->kondisiLabel(),
        ])->values(),
    ])->values();
@endphp
<div class="d-flex flex-column gap-4">
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
        <div>
            <h1 class="h4 fw-bold mb-1">Peminjaman &amp; Pengembalian Unit Aset</h1>
            <p class="small mb-0" style="color: var(--ios-muted);">
                Catat peminjaman unit sarana (otomatis waktu saat ini + rencana tanggal kembali), pantau keterlambatan (hitungan hari), dan cetak laporan peminjaman.
            </p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
            <a href="{{ route('loans.excel', ['status' => $statusFilter]) }}" class="btn btn-outline-success rounded-pill px-3 fw-semibold">
                <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
            </a>
            <a href="{{ route('loans.pdf', ['status' => $statusFilter]) }}" target="_blank" class="btn btn-outline-primary rounded-pill px-3 fw-semibold">
                <i class="bi bi-printer me-1"></i> Cetak Laporan PDF
            </a>
            @if($canLoan)
                <button type="button" class="btn btn-apple-primary" data-bs-toggle="modal" data-bs-target="#createLoanModal">
                    <i class="bi bi-plus-lg me-1"></i> Catat Peminjaman Baru
                </button>
            @endif
        </div>
    </div>

    <!-- KPI Ringkasan Peminjaman -->
    <div class="row g-3">
        <div class="col-6 col-md-3">
            <div class="ios-card p-3">
                <div class="small" style="color: var(--ios-muted);">Sedang Dipinjam</div>
                <div class="h4 fw-bold font-mono-tabular text-warning mb-0 mt-1">
                    {{ $countDipinjam }} Unit
                    <span class="fs-6 fw-normal text-muted">({{ $activeGroupsCount }})</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="ios-card p-3">
                <div class="small" style="color: var(--ios-muted);">Terlambat Dikembalikan</div>
                <div class="h4 fw-bold font-mono-tabular {{ $overdueGroupsCount > 0 ? 'text-danger' : 'text-muted' }} mb-0 mt-1">
                    {{ $overdueGroupsCount }} Transaksi
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="ios-card p-3">
                <div class="small" style="color: var(--ios-muted);">Sudah Dikembalikan</div>
                <div class="h4 fw-bold font-mono-tabular text-success mb-0 mt-1">
                    {{ $returnedGroupsCount }} Transaksi
                    <span class="fs-6 fw-normal text-muted">({{ $countDikembalikan }})</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="ios-card p-3">
                <div class="small" style="color: var(--ios-muted);">Unit Sarana Siap Dipinjam</div>
                <div class="h4 fw-bold font-mono-tabular text-primary mb-0 mt-1">{{ $totalAvailableUnits }} Unit</div>
            </div>
        </div>
    </div>

    <!-- Filter Status -->
    <div class="ios-tab-bar d-inline-flex align-items-center gap-1 align-self-start">
        <a href="{{ route('loans.index', ['status' => 'ALL']) }}" class="ios-tab-btn {{ $statusFilter === 'ALL' ? 'active' : '' }}">
            Semua Transaksi ({{ $allGroupsCount }})
        </a>
        <a href="{{ route('loans.index', ['status' => 'Dipinjam']) }}" class="ios-tab-btn {{ $statusFilter === 'Dipinjam' ? 'active' : '' }}">
            Sedang Dipinjam ({{ $activeGroupsCount }})
        </a>
        <a href="{{ route('loans.index', ['status' => 'Dikembalikan']) }}" class="ios-tab-btn {{ $statusFilter === 'Dikembalikan' ? 'active' : '' }}">
            Sudah Dikembalikan ({{ $returnedGroupsCount }})
        </a>
    </div>

    <!-- Tabel Riwayat Peminjaman (Tergabung per Transaksi Serempak) -->
    <div class="ios-card overflow-hidden">
        @if($loanGroups->isEmpty())
            <div class="p-5 text-center">
                <h2 class="h6 fw-bold mb-1">Belum ada catatan peminjaman aset</h2>
                <p class="small text-muted mb-0">Klik tombol <strong>Catat Peminjaman Baru</strong> saat ada guru, staf, atau kegiatan yang meminjam unit barang.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead style="background-color: var(--ios-surface-alt);">
                        <tr class="text-uppercase" style="font-size: 11px; color: var(--ios-muted);">
                            <th class="py-3 px-3" style="min-width: 260px;">Daftar Barang &amp; Kode Unit</th>
                            <th class="py-3 px-3">Peminjam &amp; Keperluan</th>
                            <th class="py-3 px-3">Jadwal Pinjam, Rencana &amp; Kembali</th>
                            <th class="py-3 px-3">Kondisi Sebelum → Sesudah</th>
                            <th class="py-3 px-3">Status &amp; Ketepatan Waktu</th>
                            @if($canLoan)
                                <th class="py-3 px-3 text-end">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($loanGroups as $group)
                            @php
                                /** @var \App\Models\InventoryLoan $anchorLoan */
                                $anchorLoan = $group['anchor_loan'];
                                $modalId = 'returnBatchModal' . $anchorLoan->id;
                                $hariTelat = $group['hari_terlambat'];
                            @endphp
                            <tr>
                                <td class="px-3 py-3">
                                    <div class="d-flex flex-column gap-2">
                                        @foreach($group['items_breakdown'] as $itemIdx => $itemGroup)
                                            @php
                                                $inv = $itemGroup['inventory'];
                                                $itemLoans = $itemGroup['loans'];
                                                $collapseId = 'unitList_' . $anchorLoan->id . '_' . $itemIdx;
                                            @endphp
                                            <div class="{{ !$loop->last ? 'pb-2 border-bottom border-opacity-10' : '' }}">
                                                <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                                    <span class="fw-bold">{{ $inv?->nama_barang ?? '-' }}</span>
                                                    <span class="badge rounded-pill text-bg-secondary font-mono-tabular">
                                                        {{ $itemGroup['count'] }} Unit
                                                    </span>
                                                </div>

                                                <div class="d-flex flex-wrap gap-1 font-mono-tabular">
                                                    @foreach($itemLoans->take(4) as $uLoan)
                                                        <span class="badge rounded-3 text-bg-light border text-primary fw-semibold" style="font-size: 11px;">
                                                            {{ $uLoan->unit?->kode_unit ?? '-' }}
                                                        </span>
                                                    @endforeach

                                                    @if($itemLoans->count() > 4)
                                                        <button type="button"
                                                                class="badge rounded-3 text-bg-primary border-0"
                                                                style="font-size: 11px; cursor: pointer;"
                                                                data-bs-toggle="collapse"
                                                                data-bs-target="#{{ $collapseId }}">
                                                            +{{ $itemLoans->count() - 4 }} unit lainnya
                                                        </button>
                                                    @endif
                                                </div>

                                                @if($itemLoans->count() > 4)
                                                    <div class="collapse mt-1" id="{{ $collapseId }}">
                                                        <div class="d-flex flex-wrap gap-1 font-mono-tabular pt-1">
                                                            @foreach($itemLoans->slice(4) as $uLoan)
                                                                <span class="badge rounded-3 text-bg-light border text-primary fw-semibold" style="font-size: 11px;">
                                                                    {{ $uLoan->unit?->kode_unit ?? '-' }}
                                                                </span>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </td>

                                <td class="px-3">
                                    <div class="fw-semibold">{{ $group['nama_peminjam'] }}</div>
                                    <div style="font-size: 11px; color: var(--ios-muted);">
                                        {{ $group['jabatan_peminjam'] ?: 'Warga Sekolah' }}
                                        @if($group['keperluan']) · {{ $group['keperluan'] }} @endif
                                    </div>
                                    @if($group['catatan'])
                                        <div class="mt-1 fst-italic" style="font-size: 11px; color: var(--ios-muted);">
                                            "{{ $group['catatan'] }}"
                                        </div>
                                    @endif
                                </td>

                                <td class="px-3 font-mono-tabular">
                                    <div>
                                        <span class="text-muted">Pinjam:</span>
                                        {{ $group['tanggal_pinjam']?->format('d/m/Y H:i:s') }}
                                    </div>
                                    <div>
                                        <span class="text-muted">Rencana Kembali:</span>
                                        <strong class="{{ $group['status'] === 'Dipinjam' && $hariTelat > 0 ? 'text-danger' : '' }}">
                                            {{ $group['rencana_kembali'] ? $group['rencana_kembali']->format('d/m/Y H:i') : '-' }}
                                        </strong>
                                    </div>
                                    <div>
                                        <span class="text-muted">Aktual Kembali:</span>
                                        {{ $group['tanggal_kembali'] ? $group['tanggal_kembali']->format('d/m/Y H:i:s') : 'Belum dikembalikan' }}
                                    </div>
                                </td>

                                <td class="px-3">
                                    <div>
                                        <span class="text-muted">Sebelum:</span>
                                        <strong>{{ $group['kondisi_sebelum_summary'] }}</strong>
                                    </div>
                                    <div>
                                        <span class="text-muted">Sesudah:</span>
                                        @if($group['kondisi_sesudah_summary'])
                                            <strong class="text-success">{{ $group['kondisi_sesudah_summary'] }}</strong>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </div>
                                </td>

                                <td class="px-3">
                                    <div class="d-flex flex-column align-items-start gap-1">
                                        @if($group['status'] === 'Dipinjam')
                                            <span class="badge rounded-pill text-bg-warning">
                                                Sedang Dipinjam ({{ $group['total_units'] }} Unit)
                                            </span>
                                            @if($hariTelat > 0)
                                                <span class="badge rounded-pill text-bg-danger">
                                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                                    Telat {{ $hariTelat }} Hari — Perlu Ditagih
                                                </span>
                                            @elseif($group['rencana_kembali'] && $group['rencana_kembali']->isToday())
                                                <span class="badge rounded-pill text-bg-info">
                                                    Jatuh Tempo Hari Ini
                                                </span>
                                            @endif
                                        @else
                                            <span class="badge rounded-pill text-bg-success">
                                                Dikembalikan ({{ $group['total_units'] }} Unit)
                                            </span>
                                            @if($hariTelat > 0)
                                                <span class="badge rounded-pill text-bg-danger">
                                                    Telat {{ $hariTelat }} Hari
                                                </span>
                                            @else
                                                <span class="badge rounded-pill text-bg-light border text-success">
                                                    <i class="bi bi-check-circle-fill me-1"></i>Tepat Waktu
                                                </span>
                                            @endif
                                        @endif
                                    </div>
                                </td>

                                @if($canLoan)
                                    <td class="px-3 text-end">
                                        @if($group['status'] === 'Dipinjam')
                                            <button type="button" class="btn btn-sm btn-apple-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#{{ $modalId }}">
                                                <i class="bi bi-box-arrow-in-left me-1"></i>
                                                {{ $group['total_units'] > 1 ? "Kembalikan Semua ({$group['total_units']})" : 'Kembalikan' }}
                                            </button>
                                        @else
                                            <span class="small text-muted">Selesai</span>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@if($canLoan)
    <!-- Modal Catat Peminjaman Baru -->
    <div class="modal fade" id="createLoanModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <form method="POST" action="{{ route('loans.store') }}" id="createLoanForm" class="modal-content p-2">
                @csrf
                <div class="modal-header border-0 pb-1">
                    <div>
                        <h5 class="modal-title h6 fw-bold mb-0">Catat Peminjaman Unit Aset</h5>
                        <div class="small text-muted">Waktu pinjam otomatis mengikuti waktu saat ini (real-time), dan tentukan rencana tanggal &amp; jam pengembalian.</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body d-flex flex-column gap-3">
                    <!-- Container Daftar Jenis Barang yang Dipinjam -->
                    <div id="loanItemBlocksContainer" class="d-flex flex-column gap-3"></div>

                    <div class="d-flex align-items-center justify-content-between">
                        <button type="button" id="addLoanItemBlockBtn" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Jenis Barang Lain
                        </button>
                        <span class="small text-muted" id="loanGrandTotalBadge">Total: <strong>0 Unit</strong></span>
                    </div>

                    <!-- Hidden inputs untuk dikirim ke InventoryLoanController@store -->
                    <div id="selectedUnitsHiddenInputs"></div>

                    <hr class="my-1 opacity-25">

                    <!-- Data Peminjam -->
                    <div class="row g-2">
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold mb-1">Nama Peminjam *</label>
                            <input type="text" name="nama_peminjam" required class="form-control" placeholder="Contoh: Drs. Hendra / Ketua Kelas VII A">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold mb-1">Jabatan / Kelas</label>
                            <input type="text" name="jabatan_peminjam" class="form-control" placeholder="Guru Mapel / Siswa / Staf">
                        </div>
                    </div>

                    <!-- Waktu Pinjam Otomatis (Detik Ini Juga) & Rencana Kembali -->
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">
                                Waktu Peminjaman (Otomatis Saat Ini)
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-body-secondary text-primary">
                                    <i class="bi bi-clock-fill"></i>
                                </span>
                                <input type="text" id="livePinjamClockDisplay" readonly
                                       class="form-control font-mono-tabular fw-bold bg-body-secondary"
                                       value="{{ now()->format('d/m/Y H:i:s') }}">
                            </div>
                            <input type="hidden" name="tanggal_pinjam" id="livePinjamHiddenInput" value="{{ now()->format('Y-m-d H:i:s') }}">
                            <div class="form-text" style="font-size: 11px;">Berjalan otomatis mengikuti waktu saat ini hingga detik disimpan.</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">
                                Rencana / Batas Pengembalian (Tgl &amp; Jam) *
                            </label>
                            <input type="datetime-local" name="rencana_kembali" id="rencanaKembaliInput"
                                   value="{{ now()->addDay()->setTime(14, 0)->format('Y-m-d\TH:i') }}"
                                   required class="form-control font-mono-tabular">
                            <div class="form-text" style="font-size: 11px;">Dipakai untuk memantau batas pengembalian &amp; menghitung keterlambatan (hari).</div>
                        </div>
                    </div>

                    <div>
                        <label class="form-label small fw-semibold mb-1">Keperluan Peminjaman</label>
                        <input type="text" name="keperluan" class="form-control" placeholder="Contoh: Pembelajaran Mapel Prakarya Kelas VII / Rapat Guru">
                    </div>

                    <div>
                        <label class="form-label small fw-semibold mb-1">Catatan Tambahan</label>
                        <textarea name="catatan" rows="2" class="form-control" placeholder="Opsional: keterangan tambahan peminjaman"></textarea>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-1 d-flex align-items-center justify-content-between">
                    <div class="small text-muted" id="loanSubmitSummary">Pilih barang untuk melanjutkan</div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" id="submitCreateLoanBtn" class="btn btn-sm btn-apple-primary rounded-pill px-4" disabled>
                            Simpan Peminjaman
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Pengembalian Serempak untuk setiap Transaksi Peminjaman Aktif -->
    @foreach($loanGroups->where('status', 'Dipinjam') as $group)
        @php
            /** @var \App\Models\InventoryLoan $anchorLoan */
            $anchorLoan = $group['anchor_loan'];
            $modalId = 'returnBatchModal' . $anchorLoan->id;
        @endphp
        <div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <form method="POST" action="{{ route('loans.return', $anchorLoan) }}" class="modal-content p-2">
                    @csrf
                    @method('PUT')
                    <div class="modal-header border-0 pb-1">
                        <div>
                            <h5 class="modal-title h6 fw-bold mb-0">
                                Pengembalian Serempak ({{ $group['total_units'] }} Unit · {{ $group['total_item_types'] }} Jenis Barang)
                            </h5>
                            <div class="small text-muted">
                                Peminjam: <strong>{{ $group['nama_peminjam'] }}</strong>
                                @if($group['jabatan_peminjam']) ({{ $group['jabatan_peminjam'] }}) @endif
                                · Rencana Kembali: <strong>{{ $group['rencana_kembali'] ? $group['rencana_kembali']->format('d/m/Y H:i') : '-' }}</strong>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body d-flex flex-column gap-3">
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold mb-1">
                                    Waktu Pengembalian (Otomatis Saat Ini)
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-body-secondary text-success">
                                        <i class="bi bi-clock-fill"></i>
                                    </span>
                                    <input type="text" readonly
                                           class="form-control font-mono-tabular fw-bold bg-body-secondary live-kembali-clock-display"
                                           value="{{ now()->format('d/m/Y H:i:s') }}">
                                </div>
                                <input type="hidden" name="tanggal_kembali" class="live-kembali-hidden-input" value="{{ now()->format('Y-m-d H:i:s') }}">
                                <div class="form-text" style="font-size: 11px;">Otomatis mengikuti waktu saat ini hingga detik dikonfirmasi.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold mb-1">Set Cepat Kondisi Semua Unit</label>
                                <select name="default_kondisi_sesudah" class="form-select bulk-kondisi-selector" data-target-modal="{{ $modalId }}">
                                    <option value="B" selected>Semua Baik (B)</option>
                                    <option value="KB">Semua Kurang Baik (KB)</option>
                                    <option value="RB">Semua Rusak Berat (RB)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Daftar Rincian Barang & Unit yang Dikembalikan Serempak -->
                        <div class="p-3 rounded-4" style="background-color: var(--ios-surface-alt); border: 1px solid var(--ios-border);">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="small fw-bold">Rincian Unit yang Dikembalikan Serempak</span>
                                <span class="small text-muted">Ubah kondisi per unit jika ada yang rusak/kurang baik</span>
                            </div>

                            <div class="d-flex flex-column gap-2" style="max-height: 250px; overflow-y: auto;">
                                @foreach($group['items_breakdown'] as $itemGroup)
                                    <div class="p-2 rounded-3 bg-body border">
                                        <div class="small fw-bold text-primary mb-1">
                                            {{ $itemGroup['inventory']?->nama_barang ?? '-' }}
                                            <span class="text-muted fw-normal">({{ $itemGroup['count'] }} unit)</span>
                                        </div>

                                        <div class="d-flex flex-column gap-1">
                                            @foreach($itemGroup['loans'] as $uLoan)
                                                <div class="row g-2 align-items-center py-1 {{ !$loop->last ? 'border-bottom border-opacity-10' : '' }}">
                                                    <div class="col-7 col-sm-8 font-mono-tabular small">
                                                        <span class="fw-semibold">{{ $uLoan->unit?->kode_unit ?? '-' }}</span>
                                                        <span class="text-muted d-block d-sm-inline ms-sm-2" style="font-size: 11px;">
                                                            (Awal: {{ $uLoan->kondisi_sebelum }})
                                                        </span>
                                                    </div>
                                                    <div class="col-5 col-sm-4">
                                                        <select name="unit_conditions[{{ $uLoan->id }}]" required class="form-select form-select-sm unit-kondisi-select">
                                                            <option value="B" {{ $uLoan->kondisi_sebelum === 'B' ? 'selected' : '' }}>Baik (B)</option>
                                                            <option value="KB" {{ $uLoan->kondisi_sebelum === 'KB' ? 'selected' : '' }}>Kurang Baik (KB)</option>
                                                            <option value="RB" {{ $uLoan->kondisi_sebelum === 'RB' ? 'selected' : '' }}>Rusak Berat (RB)</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label class="form-label small fw-semibold mb-1">Catatan Pengembalian</label>
                            <textarea name="catatan" rows="2" class="form-control" placeholder="Misal: Seluruh proyektor dan buku paket kembali lengkap">{{ $group['catatan'] }}</textarea>
                        </div>
                    </div>

                    <div class="modal-footer border-0 pt-1">
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-apple-primary rounded-pill px-4">
                            <i class="bi bi-check2-circle me-1"></i>
                            Konfirmasi Pengembalian ({{ $group['total_units'] }} Unit)
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endif

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Jam Real-Time Detik demi Detik untuk Waktu Peminjaman & Konfirmasi Pengembalian
        const clockPinjamDisplay = document.getElementById('livePinjamClockDisplay');
        const clockPinjamHidden = document.getElementById('livePinjamHiddenInput');
        const rencanaInput = document.getElementById('rencanaKembaliInput');
        const kembaliDisplays = document.querySelectorAll('.live-kembali-clock-display');
        const kembaliHiddens = document.querySelectorAll('.live-kembali-hidden-input');

        function pad2(n) {
            return String(n).padStart(2, '0');
        }

        function updateLiveClocks() {
            const now = new Date();
            const d = pad2(now.getDate());
            const m = pad2(now.getMonth() + 1);
            const y = now.getFullYear();
            const h = pad2(now.getHours());
            const min = pad2(now.getMinutes());
            const s = pad2(now.getSeconds());

            const displayStr = `${d}/${m}/${y} ${h}:${min}:${s}`;
            const hiddenStr = `${y}-${m}-${d} ${h}:${min}:${s}`;

            if (clockPinjamDisplay) {
                clockPinjamDisplay.value = displayStr;
            }
            if (clockPinjamHidden) {
                clockPinjamHidden.value = hiddenStr;
            }
            if (rencanaInput) {
                rencanaInput.min = `${y}-${m}-${d}T${h}:${min}`;
            }

            kembaliDisplays.forEach(function (el) {
                el.value = displayStr;
            });
            kembaliHiddens.forEach(function (el) {
                el.value = hiddenStr;
            });
        }

        updateLiveClocks();
        setInterval(updateLiveClocks, 1000);

        document.querySelectorAll('.modal').forEach(function (modalEl) {
            modalEl.addEventListener('show.bs.modal', updateLiveClocks);
        });

        // Handler "Set Cepat Kondisi Semua Unit" pada modal pengembalian serempak
        document.querySelectorAll('.bulk-kondisi-selector').forEach(function (bulkSelect) {
            bulkSelect.addEventListener('change', function () {
                const modalId = this.getAttribute('data-target-modal');
                const modalEl = document.getElementById(modalId);
                if (!modalEl) return;
                const val = this.value;
                modalEl.querySelectorAll('.unit-kondisi-select').forEach(function (unitSelect) {
                    unitSelect.value = val;
                });
            });
        });

        // Form Peminjaman Baru (Auto-Pilih Unit Tersedia + Tukar Unit + Multi-Barang)
        const inventories = @json($inventoriesForJs);
        const blocksContainer = document.getElementById('loanItemBlocksContainer');
        const addBlockBtn = document.getElementById('addLoanItemBlockBtn');
        const hiddenContainer = document.getElementById('selectedUnitsHiddenInputs');
        const grandTotalBadge = document.getElementById('loanGrandTotalBadge');
        const submitSummary = document.getElementById('loanSubmitSummary');
        const submitBtn = document.getElementById('submitCreateLoanBtn');

        if (!blocksContainer || !addBlockBtn || !hiddenContainer) return;

        let blocks = [];
        let blockSeq = 1;

        function getInventoryById(invId) {
            return inventories.find(inv => String(inv.id) === String(invId)) || null;
        }

        function createBlockState() {
            return {
                uid: blockSeq++,
                kibFilter: 'ALL',
                searchQuery: '',
                inventoryId: '',
                qty: 1,
                slots: [],
                isCustomOpen: false,
            };
        }

        function syncSlotsForBlock(block) {
            const inv = getInventoryById(block.inventoryId);
            if (!inv || inv.units.length === 0) {
                block.slots = [];
                block.qty = 1;
                return;
            }

            const maxAvailable = inv.units.length;
            let desiredQty = parseInt(block.qty, 10);
            if (isNaN(desiredQty) || desiredQty < 1) desiredQty = 1;
            if (desiredQty > maxAvailable) desiredQty = maxAvailable;
            block.qty = desiredQty;

            const keptSlots = [];
            const usedIds = new Set();

            for (let i = 0; i < Math.min(block.slots.length, desiredQty); i++) {
                const candidate = block.slots[i];
                const foundUnit = inv.units.find(u => String(u.id) === String(candidate.unitId));
                if (foundUnit && !usedIds.has(String(foundUnit.id))) {
                    usedIds.add(String(foundUnit.id));
                    keptSlots.push({
                        unitId: foundUnit.id,
                        kondisi: candidate.kondisi || foundUnit.kondisi || 'B',
                        search: candidate.search || '',
                    });
                }
            }

            for (let i = 0; i < inv.units.length && keptSlots.length < desiredQty; i++) {
                const u = inv.units[i];
                if (!usedIds.has(String(u.id))) {
                    usedIds.add(String(u.id));
                    keptSlots.push({
                        unitId: u.id,
                        kondisi: u.kondisi || 'B',
                        search: '',
                    });
                }
            }

            block.slots = keptSlots;
        }

        function syncHiddenInputsAndSummary() {
            hiddenContainer.innerHTML = '';
            let globalIndex = 0;
            let activeItemTypes = 0;

            blocks.forEach(function (block) {
                if (block.slots.length > 0) {
                    activeItemTypes++;
                }
                block.slots.forEach(function (slot) {
                    const inputId = document.createElement('input');
                    inputId.type = 'hidden';
                    inputId.name = `selected_units[${globalIndex}][unit_id]`;
                    inputId.value = slot.unitId;

                    const inputKondisi = document.createElement('input');
                    inputKondisi.type = 'hidden';
                    inputKondisi.name = `selected_units[${globalIndex}][kondisi_sebelum]`;
                    inputKondisi.value = slot.kondisi;

                    hiddenContainer.appendChild(inputId);
                    hiddenContainer.appendChild(inputKondisi);
                    globalIndex++;
                });
            });

            if (grandTotalBadge) {
                grandTotalBadge.innerHTML = `Total akan dipinjam: <strong class="text-primary font-mono-tabular">${globalIndex} Unit</strong> (${activeItemTypes} jenis barang)`;
            }
            if (submitSummary) {
                submitSummary.textContent = globalIndex > 0
                    ? `Siap mencatat ${globalIndex} unit (${activeItemTypes} jenis barang)`
                    : 'Pilih minimal 1 jenis barang terlebih dahulu';
            }
            if (submitBtn) {
                submitBtn.disabled = globalIndex === 0;
            }
        }

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function renderAllBlocks() {
            blocksContainer.innerHTML = '';

            blocks.forEach(function (block, blockIdx) {
                const inv = getInventoryById(block.inventoryId);
                const card = document.createElement('div');
                card.className = 'p-3 rounded-4 d-flex flex-column gap-2';
                card.style.backgroundColor = 'var(--ios-surface-alt)';
                card.style.border = '1px solid var(--ios-border)';

                const kw = block.searchQuery.trim().toLowerCase();
                const filteredInventories = inventories.filter(function (item) {
                    const matchKib = block.kibFilter === 'ALL' || item.kib_type === block.kibFilter;
                    const matchText = kw === '' ||
                        item.nama_barang.toLowerCase().includes(kw) ||
                        item.lokasi.toLowerCase().includes(kw);
                    return matchKib && matchText;
                });

                const headerHtml = `
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="badge rounded-pill text-bg-primary">Jenis Barang #${blockIdx + 1}</span>
                        ${blocks.length > 1
                            ? `<button type="button" class="btn btn-sm btn-link text-danger text-decoration-none p-0 small fw-semibold" data-action="remove-block" data-uid="${block.uid}">
                                   <i class="bi bi-trash me-1"></i>Hapus Barang Ini
                               </button>`
                            : '<span class="small text-muted">Otomatis pilih unit tersedia</span>'}
                    </div>
                `;

                const filterHtml = `
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Golongan Sarana</label>
                            <select class="form-select form-select-sm" data-action="kib-filter" data-uid="${block.uid}">
                                <option value="ALL" ${block.kibFilter === 'ALL' ? 'selected' : ''}>Semua Sarana (KIB B &amp; E)</option>
                                <option value="B" ${block.kibFilter === 'B' ? 'selected' : ''}>KIB B — Peralatan &amp; Mesin</option>
                                <option value="E" ${block.kibFilter === 'E' ? 'selected' : ''}>KIB E — Aset Tetap Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold mb-1">Cari Nama Barang / Lokasi</label>
                            <input type="text" class="form-control form-control-sm" data-action="search-item" data-uid="${block.uid}"
                                   value="${escapeHtml(block.searchQuery)}" placeholder="Ketik contoh: Buku Prakarya, Proyektor, Laptop..." autocomplete="off">
                        </div>
                    </div>
                `;

                let invOptionsHtml = `<option value="">${filteredInventories.length > 0 ? `-- Pilih Jenis Barang (${filteredInventories.length} tersedia) --` : '-- Tidak ada barang cocok --'}</option>`;
                filteredInventories.forEach(function (item) {
                    const selected = String(item.id) === String(block.inventoryId) ? 'selected' : '';
                    invOptionsHtml += `<option value="${item.id}" ${selected}>[KIB ${item.kib_type}] ${escapeHtml(item.nama_barang)} — (${item.units.length} tersedia)</option>`;
                });

                const maxUnits = inv ? inv.units.length : 1;
                const qtyHtml = `
                    <div class="row g-2 align-items-end">
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold mb-1">Pilih Jenis Barang *</label>
                            <select class="form-select" data-action="select-inventory" data-uid="${block.uid}">
                                ${invOptionsHtml}
                            </select>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <label class="form-label small fw-semibold mb-0">Jumlah Unit *</label>
                                <span class="small text-muted font-mono-tabular">${inv ? `Maks: ${maxUnits}` : ''}</span>
                            </div>
                            <div class="input-group">
                                <button type="button" class="btn btn-outline-secondary px-2" data-action="dec-qty" data-uid="${block.uid}" ${!inv || block.qty <= 1 ? 'disabled' : ''}>
                                    <i class="bi bi-dash"></i>
                                </button>
                                <input type="number" min="1" max="${maxUnits}" class="form-control text-center font-mono-tabular fw-bold"
                                       data-action="input-qty" data-uid="${block.uid}" value="${block.qty}" ${!inv ? 'disabled' : ''}>
                                <button type="button" class="btn btn-outline-secondary px-2" data-action="inc-qty" data-uid="${block.uid}" ${!inv || block.qty >= maxUnits ? 'disabled' : ''}>
                                    <i class="bi bi-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;

                let unitsSectionHtml = '';
                if (inv && block.slots.length > 0) {
                    const previewLimit = 6;
                    const shownSlots = block.slots.slice(0, previewLimit);
                    const hiddenCount = block.slots.length - shownSlots.length;

                    const badgesHtml = shownSlots.map(function (slot) {
                        const uObj = inv.units.find(u => String(u.id) === String(slot.unitId));
                        if (!uObj) return '';
                        return `<span class="badge rounded-3 text-bg-light border text-dark font-mono-tabular fw-normal">
                            Unit #${uObj.unit_number} · <strong class="text-primary">${escapeHtml(uObj.kode_unit)}</strong> (${slot.kondisi})
                        </span>`;
                    }).join(' ');

                    const extraBadgeHtml = hiddenCount > 0
                        ? `<span class="badge rounded-3 text-bg-primary font-mono-tabular">+${hiddenCount} unit lainnya</span>`
                        : '';

                    let customDrawerHtml = '';
                    if (block.isCustomOpen) {
                        const selectedSet = new Set(block.slots.map(s => String(s.unitId)));
                        const slotRowsHtml = block.slots.map(function (slot, slotIdx) {
                            const qSlot = (slot.search || '').trim();
                            const qLower = qSlot.toLowerCase();
                            const isNum = /^\d+$/.test(qSlot);
                            const exactNum = isNum ? parseInt(qSlot, 10) : null;

                            let candidateUnits = inv.units.filter(function (u) {
                                if (String(u.id) !== String(slot.unitId) && selectedSet.has(String(u.id))) {
                                    return false;
                                }
                                if (qSlot === '') return true;
                                return String(u.unit_number).includes(qSlot) || u.kode_unit.toLowerCase().includes(qLower);
                            });

                            if (exactNum !== null) {
                                candidateUnits.sort((a, b) => (a.unit_number === exactNum ? -1 : (b.unit_number === exactNum ? 1 : a.unit_number - b.unit_number)));
                            }

                            const unitOpts = candidateUnits.map(function (u) {
                                const sel = String(u.id) === String(slot.unitId) ? 'selected' : '';
                                return `<option value="${u.id}" ${sel}>Unit #${u.unit_number} · ${escapeHtml(u.kode_unit)} (${u.kondisi_label})</option>`;
                            }).join('');

                            return `
                                <div class="row g-1 align-items-center py-1 border-bottom border-opacity-10">
                                    <div class="col-2 col-sm-2">
                                        <span class="small fw-semibold font-mono-tabular text-muted">Pinjam #${slotIdx + 1}</span>
                                    </div>
                                    <div class="col-4 col-sm-3">
                                        <input type="text" class="form-control form-control-sm font-mono-tabular"
                                               data-action="slot-search" data-uid="${block.uid}" data-slot="${slotIdx}"
                                               value="${escapeHtml(slot.search || '')}" placeholder="No. unit..." title="Ketik nomor unit untuk mengganti">
                                    </div>
                                    <div class="col-6 col-sm-5">
                                        <select class="form-select form-select-sm font-mono-tabular"
                                                data-action="slot-unit" data-uid="${block.uid}" data-slot="${slotIdx}">
                                            ${unitOpts}
                                        </select>
                                    </div>
                                    <div class="col-12 col-sm-2">
                                        <select class="form-select form-select-sm"
                                                data-action="slot-kondisi" data-uid="${block.uid}" data-slot="${slotIdx}" title="Kondisi sebelum dipinjam">
                                            <option value="B" ${slot.kondisi === 'B' ? 'selected' : ''}>Baik (B)</option>
                                            <option value="KB" ${slot.kondisi === 'KB' ? 'selected' : ''}>Kurang Baik</option>
                                            <option value="RB" ${slot.kondisi === 'RB' ? 'selected' : ''}>Rusak Berat</option>
                                        </select>
                                    </div>
                                </div>
                            `;
                        }).join('');

                        customDrawerHtml = `
                            <div class="mt-2 p-2 rounded-3 bg-body border" style="max-height: 230px; overflow-y: auto;">
                                <div class="small text-muted mb-1">
                                    <i class="bi bi-info-circle me-1"></i>Ketik nomor unit (misal: <strong>9</strong> atau <strong>120</strong>) atau pilih langsung dari daftar untuk menukar unit:
                                </div>
                                ${slotRowsHtml}
                            </div>
                        `;
                    }

                    unitsSectionHtml = `
                        <div class="p-2 rounded-3 mt-1" style="background-color: rgba(37, 99, 235, 0.08); border: 1px dashed rgba(37, 99, 235, 0.35);">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
                                <span class="small fw-semibold text-primary">
                                    <i class="bi bi-check-circle-fill me-1"></i>Otomatis Terpilih (${block.slots.length} Unit Tersedia):
                                </span>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-0" style="font-size: 11px;"
                                        data-action="toggle-custom" data-uid="${block.uid}">
                                    <i class="bi bi-arrow-left-right me-1"></i>${block.isCustomOpen ? 'Tutup Pilihan Unit' : 'Ubah / Tukar Unit Tertentu'}
                                </button>
                            </div>
                            <div class="d-flex flex-wrap gap-1">
                                ${badgesHtml}
                                ${extraBadgeHtml}
                            </div>
                            ${customDrawerHtml}
                        </div>
                    `;
                }

                card.innerHTML = headerHtml + filterHtml + qtyHtml + unitsSectionHtml;
                blocksContainer.appendChild(card);
            });

            syncHiddenInputsAndSummary();
        }

        blocksContainer.addEventListener('change', function (e) {
            const target = e.target;
            const action = target.getAttribute('data-action');
            const uid = parseInt(target.getAttribute('data-uid'), 10);
            const block = blocks.find(b => b.uid === uid);
            if (!block) return;

            if (action === 'kib-filter') {
                block.kibFilter = target.value;
                renderAllBlocks();
            } else if (action === 'select-inventory') {
                block.inventoryId = target.value;
                block.qty = 1;
                block.slots = [];
                syncSlotsForBlock(block);
                renderAllBlocks();
            } else if (action === 'input-qty') {
                block.qty = parseInt(target.value, 10) || 1;
                syncSlotsForBlock(block);
                renderAllBlocks();
            } else if (action === 'slot-unit') {
                const slotIdx = parseInt(target.getAttribute('data-slot'), 10);
                const inv = getInventoryById(block.inventoryId);
                const newUnit = inv ? inv.units.find(u => String(u.id) === String(target.value)) : null;
                if (newUnit && block.slots[slotIdx]) {
                    block.slots[slotIdx].unitId = newUnit.id;
                    block.slots[slotIdx].kondisi = newUnit.kondisi || 'B';
                    renderAllBlocks();
                }
            } else if (action === 'slot-kondisi') {
                const slotIdx = parseInt(target.getAttribute('data-slot'), 10);
                if (block.slots[slotIdx]) {
                    block.slots[slotIdx].kondisi = target.value;
                    renderAllBlocks();
                }
            }
        });

        blocksContainer.addEventListener('input', function (e) {
            const target = e.target;
            const action = target.getAttribute('data-action');
            const uid = parseInt(target.getAttribute('data-uid'), 10);
            const block = blocks.find(b => b.uid === uid);
            if (!block) return;

            if (action === 'search-item') {
                block.searchQuery = target.value;
                const cursorPos = target.selectionStart;
                renderAllBlocks();
                const restored = blocksContainer.querySelector(`input[data-action="search-item"][data-uid="${uid}"]`);
                if (restored) {
                    restored.focus();
                    restored.setSelectionRange(cursorPos, cursorPos);
                }
            } else if (action === 'input-qty') {
                const val = parseInt(target.value, 10);
                if (!isNaN(val) && val >= 1) {
                    block.qty = val;
                    syncSlotsForBlock(block);
                    renderAllBlocks();
                    const restoredQty = blocksContainer.querySelector(`input[data-action="input-qty"][data-uid="${uid}"]`);
                    if (restoredQty) restoredQty.focus();
                }
            } else if (action === 'slot-search') {
                const slotIdx = parseInt(target.getAttribute('data-slot'), 10);
                const inv = getInventoryById(block.inventoryId);
                if (!inv || !block.slots[slotIdx]) return;

                const q = target.value.trim();
                block.slots[slotIdx].search = target.value;

                if (/^\d+$/.test(q)) {
                    const exactNum = parseInt(q, 10);
                    const otherSelected = new Set(
                        block.slots
                            .filter((_, idx) => idx !== slotIdx)
                            .map(s => String(s.unitId))
                    );
                    const exactUnit = inv.units.find(u => u.unit_number === exactNum && !otherSelected.has(String(u.id)));
                    if (exactUnit) {
                        block.slots[slotIdx].unitId = exactUnit.id;
                        block.slots[slotIdx].kondisi = exactUnit.kondisi || 'B';
                    }
                }

                const cursorPos = target.selectionStart;
                renderAllBlocks();
                const restoredSlotInput = blocksContainer.querySelector(`input[data-action="slot-search"][data-uid="${uid}"][data-slot="${slotIdx}"]`);
                if (restoredSlotInput) {
                    restoredSlotInput.focus();
                    restoredSlotInput.setSelectionRange(cursorPos, cursorPos);
                }
            }
        });

        blocksContainer.addEventListener('click', function (e) {
            const btn = e.target.closest('[data-action]');
            if (!btn) return;
            const action = btn.getAttribute('data-action');
            const uid = parseInt(btn.getAttribute('data-uid'), 10);
            const block = blocks.find(b => b.uid === uid);
            if (!block) return;

            if (action === 'remove-block') {
                blocks = blocks.filter(b => b.uid !== uid);
                renderAllBlocks();
            } else if (action === 'dec-qty') {
                block.qty = Math.max(1, (parseInt(block.qty, 10) || 1) - 1);
                syncSlotsForBlock(block);
                renderAllBlocks();
            } else if (action === 'inc-qty') {
                block.qty = (parseInt(block.qty, 10) || 1) + 1;
                syncSlotsForBlock(block);
                renderAllBlocks();
            } else if (action === 'toggle-custom') {
                block.isCustomOpen = !block.isCustomOpen;
                renderAllBlocks();
            }
        });

        addBlockBtn.addEventListener('click', function () {
            blocks.push(createBlockState());
            renderAllBlocks();
        });

        blocks = [createBlockState()];
        renderAllBlocks();
    });
</script>
@endpush
@endsection