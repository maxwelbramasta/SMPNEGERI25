<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $meta['official'] }}</title>
    <style>
        @page { margin: 10mm 12mm; }
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 8.5px;
            color: #111827;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2.5px solid #000000;
            padding-bottom: 6px;
            margin-bottom: 8px;
        }
        .kop-table td {
            vertical-align: middle;
        }
        .kop-logo-cell {
            width: 65px;
            text-align: left;
            padding-bottom: 6px;
        }
        .kop-logo {
            width: 52px;
            height: 52px;
            object-fit: contain;
        }
        .kop-text-cell {
            text-align: center;
            padding-bottom: 6px;
            padding-right: 65px;
        }
        .kop-instansi { font-size: 11px; font-weight: bold; letter-spacing: 0.3px; }
        .kop-judul { font-size: 10px; font-weight: bold; margin-top: 2px; }
        .kop-sub { font-size: 8.5px; margin-top: 2px; }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
            font-size: 8.5px;
        }
        .meta-table td { padding: 1.5px 4px; }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 7.5px;
        }
        .data-table th, .data-table td {
            border: 1px solid #1f2937;
            padding: 4px 5px;
            vertical-align: top;
        }
        .data-table th {
            background-color: #e5e7eb;
            text-align: center;
            font-weight: bold;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .sign-table {
            width: 100%;
            margin-top: 18px;
            border-collapse: collapse;
            font-size: 8.5px;
        }
        .sign-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
        }
    </style>
</head>
<body>
<table class="kop-table">
    <tr>
        <td class="kop-logo-cell">
            <img src="{{ public_path('images/logo-smp.png') }}" alt="Logo Sekolah" class="kop-logo">
        </td>
        <td class="kop-text-cell">
            <div class="kop-instansi">PEMERINTAH KOTA JAMBI · DINAS PENDIDIKAN</div>
            <div class="kop-judul">{{ $meta['official'] }}</div>
            <div class="kop-sub">{{ $settings->nama_sekolah }} (NPSN: {{ $settings->npsn }}) — {{ $settings->alamat_sekolah }}</div>
        </td>
    </tr>
</table>

<table class="meta-table">
    <tr>
        <td style="width: 14%;">Provinsi / Kota</td>
        <td style="width: 36%;">: {{ $settings->provinsi }} / {{ $settings->kota }}</td>
        <td style="width: 14%;">Kode Lokasi</td>
        <td style="width: 36%;">: {{ $settings->kode_lokasi }}</td>
    </tr>
    <tr>
        <td>Kecamatan / Kel.</td>
        <td>: {{ $settings->kecamatan }} / {{ $settings->kelurahan }}</td>
        <td>Golongan Aset</td>
        <td>: {{ $meta['short'] }} ({{ $meta['title'] }})</td>
    </tr>
    @if(!empty($dateFrom) || !empty($dateTo))
        <tr>
            <td>Periode Perolehan</td>
            <td colspan="3">: <strong>{{ $periodLabel }}</strong></td>
        </tr>
    @endif
</table>

<table class="data-table">
    <thead>
        <tr>
            <th style="width: 3%;">No</th>
            <th style="width: 13%;">Nama / Jenis Barang</th>
            <th style="width: 9%;">Kode Barang</th>
            <th style="width: 5%;">No. Reg</th>
            <th style="width: 9%;">Kode Rek. Belanja</th>
            <th style="width: 4%;">Thn</th>
            <th style="width: 8%;">Asal Usul</th>
            <th style="width: 16%;">Spesifikasi &amp; Lokasi Khusus KIB {{ $kib }}</th>
            <th style="width: 5%;">Jml / Sat</th>
            <th style="width: 8%;">Harga Satuan</th>
            <th style="width: 8%;">Total Harga</th>
            <th style="width: 8%;">No. &amp; Tgl SPL</th>
            <th style="width: 4%;">Kond.</th>
        </tr>
    </thead>
    <tbody>
        @forelse($items as $idx => $item)
            <tr>
                <td class="text-center">{{ $idx + 1 }}</td>
                <td><strong>{{ $item->nama_barang }}</strong></td>
                <td>{{ $item->kode_barang }}</td>
                <td class="text-center">{{ $item->nomor_register }}</td>
                <td>{{ $item->kode_rekening_belanja }}</td>
                <td class="text-center">{{ $item->tahun_perolehan }}</td>
                <td>{{ $item->asal_usul }}</td>
                <td>
                    {{ $item->spesifikasiRingkas() }}
                    @if($item->lokasi)
                        <br>Lokasi: {{ $item->lokasi }}
                    @endif
                </td>
                <td class="text-right">{{ $item->jumlah }} {{ $item->satuan }}</td>
                <td class="text-right">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                <td class="text-right"><strong>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</strong></td>
                <td>{{ $item->nomor_spl }}<br>{{ $item->tanggal_spl?->format('d/m/Y') }}</td>
                <td class="text-center">{{ $item->kondisi }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="13" class="text-center">Tidak ada data inventaris pada KIB {{ $kib }} untuk periode yang dipilih.</td>
            </tr>
        @endforelse
        <tr>
            <td colspan="8" class="text-right"><strong>JUMLAH TOTAL KIB {{ $kib }}</strong></td>
            <td class="text-right"><strong>{{ number_format($totalUnit, 0, ',', '.') }}</strong></td>
            <td></td>
            <td class="text-right"><strong>Rp {{ number_format($totalNilai, 0, ',', '.') }}</strong></td>
            <td colspan="2"></td>
        </tr>
    </tbody>
</table>

<table class="sign-table">
    <tr>
        <td>
            Mengetahui,<br>
            Kepala {{ $settings->nama_sekolah }}
            <br><br><br><br>
            <u><strong>{{ $settings->kepala_sekolah_nama }}</strong></u><br>
            NIP. {{ $settings->kepala_sekolah_nip }}
        </td>
        <td>
            Kota Jambi, {{ $printedAt }}<br>
            Pengurus Barang Sekolah
            <br><br><br><br>
            <u><strong>{{ $settings->pengurus_barang_nama }}</strong></u><br>
            NIP. {{ $settings->pengurus_barang_nip }}
        </td>
    </tr>
</table>
</body>
</html>