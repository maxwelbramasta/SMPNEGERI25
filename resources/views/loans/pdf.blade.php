<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman Aset — {{ $signer['nama_sekolah'] }}</title>
    <style>
        @page {
            margin: 12mm 10mm;
        }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 8.5px;
            color: #000;
            margin: 0;
            padding: 0;
        }
        .doc-header {
            text-align: center;
            font-weight: bold;
            font-size: 11px;
            line-height: 1.35;
            margin-bottom: 8px;
        }
        .school-meta {
            font-weight: bold;
            font-size: 9px;
            margin-bottom: 6px;
        }
        table.loan-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        table.loan-table th,
        table.loan-table td {
            border: 1px solid #000;
            padding: 4px 5px;
            word-wrap: break-word;
            vertical-align: top;
        }
        table.loan-table th {
            background-color: #f1f5f9;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
            font-size: 8px;
        }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .text-success { color: #15803d; font-weight: bold; }
        .text-danger { color: #b91c1c; font-weight: bold; }
        .text-warning { color: #b45309; font-weight: bold; }
        .item-block {
            margin-bottom: 3px;
        }
        .item-block:last-child {
            margin-bottom: 0;
        }
        table.sig-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
            font-size: 9px;
        }
        table.sig-table td {
            border: none;
            vertical-align: top;
            padding: 2px 12px;
        }
    </style>
</head>
<body>

@php
    $filterTitle = match ($statusFilter) {
        'Dipinjam' => 'STATUS: SEDANG DIPINJAM',
        'Dikembalikan' => 'STATUS: SUDAH DIKEMBALIKAN',
        default => 'STATUS: SEMUA TRANSAKSI PEMINJAMAN',
    };
    $totalUnitsAll = $loanGroups->sum('total_units');
@endphp

<div class="doc-header">
    LAPORAN PEMINJAMAN DAN PENGEMBALIAN SARANA / INVENTARIS BARANG<br>
    {{ strtoupper($signer['nama_sekolah']) }}<br>
    TAHUN {{ $signer['tahun'] }}
</div>

<div class="school-meta">
    NAMA SEKOLAH : {{ strtoupper($signer['nama_sekolah']) }} &nbsp;&nbsp;|&nbsp;&nbsp;
    {{ $filterTitle }} &nbsp;&nbsp;|&nbsp;&nbsp;
    TOTAL : {{ $loanGroups->count() }} TRANSAKSI ({{ $totalUnitsAll }} UNIT)
</div>

<table class="loan-table">
    <thead>
        <tr>
            <th style="width: 3%;">No</th>
            <th style="width: 13%;">Peminjam &amp; Jabatan/Kelas</th>
            <th style="width: 12%;">Keperluan</th>
            <th style="width: 24%;">Barang &amp; Kode Unit Dipinjam</th>
            <th style="width: 9%;">Waktu Pinjam</th>
            <th style="width: 9%;">Rencana Kembali</th>
            <th style="width: 9%;">Aktual Kembali</th>
            <th style="width: 10%;">Kondisi<br>(Sebelum → Sesudah)</th>
            <th style="width: 11%;">Status &amp; Ketepatan Waktu</th>
        </tr>
    </thead>
    <tbody>
        @forelse($loanGroups as $idx => $group)
            @php $hariTelat = $group['hari_terlambat']; @endphp
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td>
                    <strong>{{ $group['nama_peminjam'] }}</strong><br>
                    <span>{{ $group['jabatan_peminjam'] ?: 'Warga Sekolah' }}</span>
                </td>
                <td>{{ $group['keperluan'] ?: '-' }}</td>
                <td>
                    @foreach($group['items_breakdown'] as $itemGroup)
                        <div class="item-block">
                            <strong>{{ $itemGroup['inventory']?->nama_barang ?? '-' }}</strong> ({{ $itemGroup['count'] }} unit):<br>
                            <span>{{ $itemGroup['loans']->map(fn ($l) => $l->unit?->kode_unit ?? '-')->implode(', ') }}</span>
                        </div>
                    @endforeach
                </td>
                <td class="text-center">{{ $group['tanggal_pinjam']?->format('d/m/Y H:i:s') ?? '-' }}</td>
                <td class="text-center">{{ $group['rencana_kembali'] ? $group['rencana_kembali']->format('d/m/Y H:i') : '-' }}</td>
                <td class="text-center">
                    {{ $group['tanggal_kembali'] ? $group['tanggal_kembali']->format('d/m/Y H:i:s') : 'Belum Dikembalikan' }}
                </td>
                <td>
                    Sebelum: <strong>{{ $group['kondisi_sebelum_summary'] }}</strong><br>
                    Sesudah: <strong>{{ $group['kondisi_sesudah_summary'] ?? '-' }}</strong>
                </td>
                <td class="text-center">
                    <div><strong>{{ $group['status'] }}</strong> ({{ $group['total_units'] }} Unit)</div>
                    @if($group['status'] === 'Dikembalikan')
                        <div class="{{ $hariTelat > 0 ? 'text-danger' : 'text-success' }}">
                            {{ $hariTelat > 0 ? "Telat {$hariTelat} Hari" : 'Tepat Waktu' }}
                        </div>
                    @else
                        <div class="{{ $hariTelat > 0 ? 'text-danger' : 'text-warning' }}">
                            {{ $hariTelat > 0 ? "Telat {$hariTelat} Hari" : 'Dalam Masa Pinjam' }}
                        </div>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9" class="text-center">Belum ada data peminjaman dan pengembalian aset.</td>
            </tr>
        @endforelse
    </tbody>
</table>

{{-- BLOK TANDA TANGAN RESMI --}}
<table class="sig-table">
    <tr>
        <td style="width: 10%;"></td>
        <td style="width: 38%;">
            Mengetahui :<br>
            Kepala Sekolah,<br><br><br><br>
            <strong>{{ $signer['nama_kepsek'] }}</strong><br>
            NIP. {{ $signer['nip_kepsek'] }}
        </td>
        <td style="width: 24%;"></td>
        <td style="width: 28%;">
            {{ $signer['tanggal_laporan'] }}<br>
            Pengelola Barang,<br><br><br><br>
            <strong>{{ $signer['nama_pengelola'] }}</strong><br>
            NIP. {{ $signer['nip_pengelola'] }}
        </td>
    </tr>
</table>

</body>
</html>