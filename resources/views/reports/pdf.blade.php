<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Cetak Laporan {{ $code }} — {{ $signer['nama_sekolah'] }}</title>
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
            font-size: 9.5px;
            margin-bottom: 6px;
        }
        table.kib-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        table.kib-table th,
        table.kib-table td {
            border: 1px solid #000;
            padding: 3px 4px;
            word-wrap: break-word;
            vertical-align: middle;
        }
        table.kib-table th {
            background-color: #f1f5f9;
            font-weight: bold;
            text-align: center;
            font-size: 7.5px;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .fw-bold { font-weight: bold; }
        .total-row td {
            font-weight: bold;
            background-color: #f8fafc;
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

@if($code === 'E')
    {{-- FORMAT RESMI KIB E (ASET TETAP LAINNYA) --}}
    <div class="doc-header">
        KARTU INVENTARIS BARANG (KIB)<br>
        ( E ). ASET TETAP LAINNYA<br>
        TAHUN {{ $signer['tahun'] }}
    </div>
    <div class="school-meta">NAMA SEKOLAH : {{ strtoupper($signer['nama_sekolah']) }}</div>

    <table class="kib-table">
        <thead>
            <tr>
                <th rowspan="2" style="width: 14%;">Nama Barang / Jenis Barang</th>
                <th colspan="2" style="width: 12%;">Nomor</th>
                <th colspan="2" style="width: 13%;">Buku / Perpustakaan</th>
                <th colspan="3" style="width: 12%;">Barang Bercorak Kesenian / Kebudayaan</th>
                <th colspan="2" style="width: 7%;">Hewan / Ternak &amp; Tumbuhan</th>
                <th rowspan="2" style="width: 4%;">Jumlah</th>
                <th rowspan="2" style="width: 5%;">Tahun Cetak / Beli</th>
                <th rowspan="2" style="width: 5%;">Asal Usul</th>
                <th rowspan="2" style="width: 6%;">Harga Satuan</th>
                <th rowspan="2" style="width: 7%;">Harga (Rp)</th>
                <th rowspan="2" style="width: 6%;">NO. SPL</th>
                <th rowspan="2" style="width: 4%;">TGL</th>
                <th rowspan="2" style="width: 5%;">KODE REK DI BKU</th>
            </tr>
            <tr>
                <th>Kode Barang</th>
                <th>Register</th>
                <th>Judul / Pencipta</th>
                <th>Spesifikasi</th>
                <th>Asal Daerah</th>
                <th>Pencipta</th>
                <th>Bahan</th>
                <th>Jenis</th>
                <th>Ukuran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                @php $d = $item->details ?? []; @endphp
                <tr>
                    <td>{{ $item->nama_barang }}</td>
                    <td class="text-center">{{ $item->kode_barang }}</td>
                    <td class="text-center">{{ $item->nomor_register }}</td>
                    <td>{{ $d['judulPencipta'] ?? $item->nama_barang }}</td>
                    <td>{{ $d['spesifikasi'] ?? '' }}</td>
                    <td>{{ $d['asalDaerah'] ?? '' }}</td>
                    <td>{{ $d['pencipta'] ?? '' }}</td>
                    <td>{{ $d['bahan'] ?? '' }}</td>
                    <td></td>
                    <td>{{ $d['ukuran'] ?? '' }}</td>
                    <td class="text-center">{{ number_format($item->jumlah, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $item->tahun_perolehan }}</td>
                    <td class="text-center">{{ $item->asal_usul }}</td>
                    <td class="text-right">{{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($item->total_harga, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $item->nomor_spl }}</td>
                    <td class="text-center">{{ $item->tanggal_spl?->format('d/m/y') }}</td>
                    <td class="text-center">{{ $item->kode_rekening_belanja }}</td>
                </tr>
            @empty
                <tr><td colspan="18" class="text-center">Belum ada data KIB E.</td></tr>
            @endforelse
            <tr class="total-row">
                <td colspan="13" class="text-center">Jumlah Total</td>
                <td class="text-right">{{ number_format($items->sum('harga_satuan'), 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($items->sum('total_harga'), 0, ',', '.') }}</td>
                <td colspan="3"></td>
            </tr>
        </tbody>
    </table>

@elseif(in_array($code, ['B', 'B_INTRA', 'B_EKSTRA'], true))
    {{-- FORMAT RESMI KIB B / KIB B INTRA / KIB B EKSTRA --}}
    @php
        $subLabel = $code === 'B_INTRA' ? 'KIB INTRA' : ($code === 'B_EKSTRA' ? 'KIB EKSTRA' : '');
    @endphp
    <div class="doc-header">
        KARTU INVENTARIS BARANG (KIB) B<br>
        (PERALATAN DAN MESIN) {{ $subLabel }}<br>
        TAHUN {{ $signer['tahun'] }}
    </div>
    <div class="school-meta">Nama Satuan Pendidikan : {{ $signer['nama_sekolah'] }}</div>

    <table class="kib-table">
        <thead>
            <tr>
                <th rowspan="3" style="width: 2.5%;">No</th>
                <th rowspan="3" style="width: 10%;">Kode Barang</th>
                <th rowspan="3" style="width: 11%;">Nama Barang / Jenis Barang</th>
                <th rowspan="3" style="width: 3.5%;">Nomor Register</th>
                <th rowspan="3" style="width: 6%;">Merk / Type</th>
                <th rowspan="3" style="width: 4%;">Ukuran / CC</th>
                <th rowspan="3" style="width: 4%;">Bahan</th>
                <th rowspan="3" style="width: 4%;">Tahun Pembelian</th>
                <th colspan="5" style="width: 14%;">N o m o r</th>
                <th rowspan="3" style="width: 4.5%;">Asal Usul - Cara Perolehan</th>
                <th rowspan="3" style="width: 4%;">Jumlah Barang / Unit</th>
                <th colspan="2" style="width: 11%;">Harga ( Rp )</th>
                <th rowspan="3" style="width: 4.5%;">Tgl SPL</th>
                <th rowspan="3" style="width: 7%;">No SPL</th>
                <th rowspan="3" style="width: 6%;">Kode Rekening Belanja</th>
                <th rowspan="3" style="width: 4%;">SEKOLAH</th>
            </tr>
            <tr>
                <th rowspan="2">Pabrik</th>
                <th rowspan="2">Rangka</th>
                <th rowspan="2">Mesin</th>
                <th rowspan="2">Polisi</th>
                <th rowspan="2">BPKB</th>
                <th rowspan="2">Satuan</th>
                <th rowspan="2">Jumlah</th>
            </tr>
            <tr></tr>
            <tr>
                <th>1</th><th>2</th><th>3</th><th>4</th><th>5</th><th>6</th><th>7</th>
                <th>8</th><th>9</th><th>10</th><th>11</th><th>12</th><th>13</th><th>14</th>
                <th></th><th>15</th><th>16</th><th>17</th><th>18</th><th>19</th><th>20</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $idx => $item)
                @php $d = $item->details ?? []; @endphp
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ $item->kode_barang }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td class="text-center">{{ $item->nomor_register }}</td>
                    <td>{{ ($d['merkType'] ?? '-') !== '-' ? $d['merkType'] : '' }}</td>
                    <td>{{ ($d['ukuranCc'] ?? '-') !== '-' ? $d['ukuranCc'] : '' }}</td>
                    <td>{{ ($d['bahan'] ?? '-') !== '-' ? $d['bahan'] : '' }}</td>
                    <td class="text-center">{{ $item->tahun_perolehan }}</td>
                    <td>{{ ($d['nomorPabrik'] ?? '-') !== '-' ? $d['nomorPabrik'] : '' }}</td>
                    <td>{{ ($d['nomorRangka'] ?? '-') !== '-' ? $d['nomorRangka'] : '' }}</td>
                    <td>{{ ($d['nomorMesin'] ?? '-') !== '-' ? $d['nomorMesin'] : '' }}</td>
                    <td>{{ ($d['nomorPolisi'] ?? '-') !== '-' ? $d['nomorPolisi'] : '' }}</td>
                    <td>{{ ($d['nomorBpkb'] ?? '-') !== '-' ? $d['nomorBpkb'] : '' }}</td>
                    <td class="text-center">{{ $item->asal_usul }}</td>
                    <td class="text-center">{{ number_format($item->jumlah, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($item->total_harga, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $item->tanggal_spl?->format('d/m/y') }}</td>
                    <td>{{ $item->nomor_spl }}</td>
                    <td>{{ $item->kode_rekening_belanja }}</td>
                    <td class="text-center">SMPN 25</td>
                </tr>
            @empty
                <tr><td colspan="21" class="text-center">Belum ada data pada golongan ini.</td></tr>
            @endforelse
            <tr class="total-row">
                <td colspan="14" class="text-center">{{ $subLabel === '' ? 'Jumlah Total' : 'JUMLAH SMP 25' }}</td>
                <td class="text-center">{{ number_format($items->sum('jumlah'), 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($items->sum('harga_satuan'), 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($items->sum('total_harga'), 0, ',', '.') }}</td>
                <td colspan="4"></td>
            </tr>
        </tbody>
    </table>

@else
    {{-- FORMAT RESMI KIB A, C, D, F --}}
    <div class="doc-header">
        {{ $kibMeta[$code]['official'] ?? 'KARTU INVENTARIS BARANG' }}<br>
        TAHUN {{ $signer['tahun'] }}
    </div>
    <div class="school-meta">NAMA SEKOLAH : {{ strtoupper($signer['nama_sekolah']) }}</div>

    <table class="kib-table">
        <thead>
            <tr>
                <th style="width: 3%;">No</th>
                <th style="width: 11%;">Kode Barang</th>
                <th style="width: 16%;">Nama Barang / Jenis Barang</th>
                <th style="width: 5%;">Register</th>
                <th style="width: 18%;">Spesifikasi / Konstruksi</th>
                <th style="width: 14%;">Lokasi / Alamat</th>
                <th style="width: 5%;">Tahun</th>
                <th style="width: 6%;">Asal Usul</th>
                <th style="width: 5%;">Jumlah</th>
                <th style="width: 8%;">Harga (Rp)</th>
                <th style="width: 9%;">No &amp; Tgl SPL</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $idx => $item)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ $item->kode_barang }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td class="text-center">{{ $item->nomor_register }}</td>
                    <td>{{ $item->spesifikasiRingkas() }}</td>
                    <td>{{ $item->lokasi ?: '-' }}</td>
                    <td class="text-center">{{ $item->tahun_perolehan }}</td>
                    <td class="text-center">{{ $item->asal_usul }}</td>
                    <td class="text-center">{{ number_format($item->jumlah, 0, ',', '.') }} {{ $item->satuan }}</td>
                    <td class="text-right">{{ number_format($item->total_harga, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $item->nomor_spl }}<br>{{ $item->tanggal_spl?->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="11" class="text-center">Belum ada data KIB {{ $code }}.</td></tr>
            @endforelse
            <tr class="total-row">
                <td colspan="9" class="text-center">Jumlah Total</td>
                <td class="text-right">{{ number_format($items->sum('total_harga'), 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>
@endif

{{-- BLOK TANDA TANGAN RESMI --}}
<table class="sig-table">
    <tr>
        <td style="width: 12%;"></td>
        <td style="width: 38%;">
            Mengetahui :<br>
            Kepala Sekolah,<br><br><br><br>
            <strong>{{ $signer['nama_kepsek'] }}</strong><br>
            NIP. {{ $signer['nip_kepsek'] }}
        </td>
        <td style="width: 22%;"></td>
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