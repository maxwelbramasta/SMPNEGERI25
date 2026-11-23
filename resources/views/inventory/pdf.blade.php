<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan KIB {{ $activeTab }} - SMP Negeri 25 Kota Jambi</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 8px;
            color: #000;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
        }
        .header h3 {
            margin: 2px 0;
            font-size: 11px;
            text-transform: uppercase;
        }
        .header p {
            margin: 2px 0;
            font-size: 9px;
        }
        table.table-report {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        table.table-report th, table.table-report td {
            border: 1px solid #000;
            padding: 4px 3px;
            word-wrap: break-word;
            vertical-align: middle;
        }
        table.table-report th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
        }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .fw-bold { font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <h3>PEMERINTAH KOTA JAMBI - DINAS PENDIDIKAN</h3>
        <h3>KARTU INVENTARIS BARANG (KIB)</h3>
        <h3>KIB {{ $activeTab !== 'ALL' ? $activeTab : 'KESELURUHAN' }} - ASET TETAP SEKOLAH</h3>
        <p>SEKOLAH: SMP NEGERI 25 KOTA JAMBI &bull; TAHUN AJARAN: <strong>{{ $periode !== 'ALL' ? $periode : 'SEMUA PERIODE' }}</strong></p>
    </div>

    @if($activeTab == 'E')
        <table class="table-report">
            <thead>
                <tr>
                    <th rowspan="3" style="width: 25px;">No</th>
                    <th rowspan="3" style="width: 100px;">Nama Barang / Jenis Barang</th>
                    <th colspan="2">Nomor</th>
                    <th colspan="3">Buku Perpustakaan</th>
                    <th colspan="4">Barang Bercorak Kesenian / Kebudayaan</th>
                    <th rowspan="3" style="width: 45px;">Tahun Cetak / Pembelian</th>
                    <th rowspan="3" style="width: 65px;">Asal Usul Cara Perolehan</th>
                    <th colspan="3">Jumlah Harga Satuan (Rp)</th>
                    <th rowspan="3" style="width: 65px;">Total Harga (Rp)</th>
                    <th colspan="2">SPL</th>
                    <th rowspan="3" style="width: 55px;">Kode Rekening Belanja</th>
                    <th rowspan="3" style="width: 50px;">Ket.</th>
                </tr>
                <tr>
                    <th rowspan="2" style="width: 60px;">Kode Barang</th>
                    <th rowspan="2" style="width: 30px;">Registrasi</th>
                    <th rowspan="2" style="width: 65px;">Judul / Pencipta</th>
                    <th rowspan="2" style="width: 55px;">Spesifikasi</th>
                    <th rowspan="2" style="width: 30px;">Jml Buku</th>
                    <th rowspan="2" style="width: 45px;">Asal Daerah</th>
                    <th rowspan="2" style="width: 45px;">Pencipta</th>
                    <th rowspan="2" style="width: 40px;">Bahan</th>
                    <th rowspan="2" style="width: 30px;">Jml Brg</th>
                    <th rowspan="2" style="width: 45px;">Buku</th>
                    <th rowspan="2" style="width: 45px;">Kesenian</th>
                    <th rowspan="2" style="width: 45px;">Hewan/ Tumbu-han</th>
                    <th rowspan="2" style="width: 45px;">Tanggal</th>
                    <th rowspan="2" style="width: 45px;">Nomor</th>
                </tr>
                <tr></tr>
                <!-- Nomor Kolom Acuan Excel -->
                <tr style="background-color: #e6e6e6; font-size: 7px;">
                    <th>1</th><th>2</th><th>3</th><th>4</th><th>5</th><th>6</th><th>7</th>
                    <th>8</th><th>9</th><th>10</th><th>11</th><th>12</th><th>13</th>
                    <th>14</th><th>15</th><th>16</th><th>17</th><th>18</th><th>19</th><th>20</th><th>21</th>
                </tr>
            </thead>
            <tbody>
                @forelse($inventaris as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $item->nama_barang }}</td>
                        <td class="text-center">{{ $item->kode_barang }}</td>
                        <td class="text-center">{{ $item->nomor_register ?? '-' }}</td>
                        <td>{{ $item->buku_judul_pencipta ?? '-' }}</td>
                        <td>{{ $item->buku_spesifikasi ?? '-' }}</td>
                        <td class="text-center">{{ $item->buku_jumlah ?? '-' }}</td>
                        <td>{{ $item->seni_asal_daerah ?? '-' }}</td>
                        <td>{{ $item->seni_pencipta ?? '-' }}</td>
                        <td>{{ $item->seni_bahan ?? '-' }}</td>
                        <td class="text-center">{{ $item->seni_jumlah ?? '-' }}</td>
                        <td class="text-center">{{ $item->tahun_pengadaan }}</td>
                        <td>{{ $item->asal_usul }}</td>
                        <td class="text-end">{{ $item->buku_jumlah ? number_format($item->harga_satuan, 0, ',', '.') : '-' }}</td>
                        <td class="text-end">{{ $item->seni_jumlah ? number_format($item->harga_satuan, 0, ',', '.') : '-' }}</td>
                        <td class="text-end">-</td>
                        <td class="text-end fw-bold">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                        <td class="text-center">{{ $item->tanggal_spl ? \Carbon\Carbon::parse($item->tanggal_spl)->format('d/m/Y') : '-' }}</td>
                        <td class="text-center">{{ $item->nomor_spl ?? '-' }}</td>
                        <td class="text-center">{{ $item->no_rekening ?? '-' }}</td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="21" class="text-center" style="padding: 15px;">Tidak ada data untuk KIB E pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @else
        <!-- Fallback untuk KIB selain E -->
        <table class="table-report">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Kode Barang</th>
                    <th>No. Reg</th>
                    <th>Tahun</th>
                    <th>Asal Usul</th>
                    <th>Kondisi</th>
                    <th>Jumlah</th>
                    <th>Harga Satuan</th>
                    <th>Total Harga</th>
                    <th>Lokasi/Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($inventaris as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $item->nama_barang }}</td>
                        <td class="text-center">{{ $item->kode_barang }}</td>
                        <td class="text-center">{{ $item->nomor_register ?? '-' }}</td>
                        <td class="text-center">{{ $item->tahun_pengadaan }}</td>
                        <td>{{ $item->asal_usul }}</td>
                        <td class="text-center">{{ $item->kondisi }}</td>
                        <td class="text-center">{{ $item->jumlah }}</td>
                        <td class="text-end">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="text-center" style="padding: 15px;">Tidak ada data inventaris pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endif

</body>
</html>