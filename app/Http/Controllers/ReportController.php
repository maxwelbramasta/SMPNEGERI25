<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\SchoolSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(): View
    {
        $allItems = Inventory::orderBy('kib_type')->orderBy('nomor_register')->get();

        $counts = [];
        foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $code) {
            $counts[$code] = $allItems->where('kib_type', $code)->count();
        }

        $kibBItems = $allItems->where('kib_type', 'B');
        $countBIntra = $kibBItems->filter(fn ($i) => ($i->details['klasifikasiKibB'] ?? ($i->harga_satuan >= 1000000 ? 'INTRA' : 'EKSTRA')) === 'INTRA')->count();
        $countBEkstra = $kibBItems->filter(fn ($i) => ($i->details['klasifikasiKibB'] ?? ($i->harga_satuan >= 1000000 ? 'INTRA' : 'EKSTRA')) === 'EKSTRA')->count();

        return view('reports.index', [
            'kibMeta' => Inventory::kibMeta(),
            'counts' => $counts,
            'countBIntra' => $countBIntra,
            'countBEkstra' => $countBEkstra,
            'settings' => SchoolSetting::current(),
            'signer' => $this->resolveSchoolSigners(),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $settings = SchoolSetting::current();
        $attrs = $settings->getAttributes();

        $fillableUpdates = [];
        $mapping = [
            'nama_sekolah' => $request->input('nama_sekolah'),
            'school_name' => $request->input('nama_sekolah'),
            'alamat_sekolah' => $request->input('alamat_sekolah'),
            'school_address' => $request->input('alamat_sekolah'),
            'nama_kepala_sekolah' => $request->input('nama_kepala_sekolah'),
            'principal_name' => $request->input('nama_kepala_sekolah'),
            'nip_kepala_sekolah' => $request->input('nip_kepala_sekolah'),
            'principal_nip' => $request->input('nip_kepala_sekolah'),
            'nama_pengelola_barang' => $request->input('nama_pengelola_barang'),
            'manager_name' => $request->input('nama_pengelola_barang'),
            'nip_pengelola_barang' => $request->input('nip_pengelola_barang'),
            'manager_nip' => $request->input('nip_pengelola_barang'),
            'tanggal_laporan' => $request->input('tanggal_laporan'),
            'report_date' => $request->input('tanggal_laporan'),
            'tahun_anggaran' => $request->input('tahun_anggaran'),
            'fiscal_year' => $request->input('tahun_anggaran'),
        ];

        foreach ($mapping as $col => $val) {
            if ($val !== null && array_key_exists($col, $attrs)) {
                $fillableUpdates[$col] = trim((string) $val);
            }
        }

        if (! empty($fillableUpdates)) {
            $settings->update($fillableUpdates);
        }

        return back()->with('success', 'Identitas sekolah & penandatangan laporan berhasil diperbarui.');
    }

    /**
     * Cetak PDF Landscape Persis Format Excel Sekolah (KIB E, KIB B, KIB B INTRA, KIB B EKSTRA, A, C, D, F).
     */
    public function pdf(Request $request, string $kib): Response
    {
        $code = strtoupper($kib);
        $validCodes = ['A', 'B', 'B_INTRA', 'B_EKSTRA', 'C', 'D', 'E', 'F'];
        if (! in_array($code, $validCodes, true)) {
            abort(404);
        }

        $items = $this->queryItemsForExport($code);
        $signer = $this->resolveSchoolSigners();

        $pdf = Pdf::loadView('reports.pdf', [
            'code' => $code,
            'items' => $items,
            'signer' => $signer,
            'kibMeta' => Inventory::kibMeta(),
        ])->setPaper('folio', 'landscape');

        $filename = 'Laporan_' . $code . '_SMPN_25_Kota_Jambi.pdf';
        return $pdf->stream($filename);
    }

    /**
     * Export File Excel (.xlsx) Persis Format KIB TW III SMPN 25 Kota Jambi.xlsx.
     */
    public function excel(Request $request, string $kib = 'ALL'): StreamedResponse
    {
        $code = strtoupper($kib);
        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);

        $signer = $this->resolveSchoolSigners();

        if ($code === 'ALL' || $code === 'TEMPLATE') {
            $this->buildKibESheet($spreadsheet, $this->queryItemsForExport('E'), $signer);
            $this->buildKibBSheet($spreadsheet, 'KIB B', '', $this->queryItemsForExport('B'), $signer);
            $this->buildKibBSheet($spreadsheet, 'KIB B EKSTRA', 'KIB EKSTRA', $this->queryItemsForExport('B_EKSTRA'), $signer);
            $this->buildKibBSheet($spreadsheet, 'KIB B INTRA', 'KIB INTRA', $this->queryItemsForExport('B_INTRA'), $signer);

            foreach (['A', 'C', 'D', 'F'] as $extraKib) {
                $extraItems = $this->queryItemsForExport($extraKib);
                if ($extraItems->isNotEmpty()) {
                    $this->buildGenericKibSheet($spreadsheet, $extraKib, $extraItems, $signer);
                }
            }
        } elseif ($code === 'E') {
            $this->buildKibESheet($spreadsheet, $this->queryItemsForExport('E'), $signer);
        } elseif ($code === 'B') {
            $this->buildKibBSheet($spreadsheet, 'KIB B', '', $this->queryItemsForExport('B'), $signer);
        } elseif ($code === 'B_EKSTRA') {
            $this->buildKibBSheet($spreadsheet, 'KIB B EKSTRA', 'KIB EKSTRA', $this->queryItemsForExport('B_EKSTRA'), $signer);
        } elseif ($code === 'B_INTRA') {
            $this->buildKibBSheet($spreadsheet, 'KIB B INTRA', 'KIB INTRA', $this->queryItemsForExport('B_INTRA'), $signer);
        } else {
            $this->buildGenericKibSheet($spreadsheet, $code, $this->queryItemsForExport($code), $signer);
        }

        $spreadsheet->setActiveSheetIndex(0);
        $writer = new Xlsx($spreadsheet);

        $filename = $code === 'ALL'
            ? 'KIB_SMPN_25_Kota_Jambi_' . $signer['tahun'] . '.xlsx'
            : "KIB_{$code}_SMPN_25_Kota_Jambi_" . $signer['tahun'] . '.xlsx';

        return response()->streamDownload(function () use ($writer): void {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function queryItemsForExport(string $code): Collection
    {
        if ($code === 'B_INTRA' || $code === 'B_EKSTRA') {
            $target = $code === 'B_INTRA' ? 'INTRA' : 'EKSTRA';
            return Inventory::where('kib_type', 'B')
                ->orderBy('id')
                ->get()
                ->filter(function (Inventory $item) use ($target): bool {
                    $klasifikasi = $item->details['klasifikasiKibB']
                        ?? ($item->harga_satuan >= 1000000 ? 'INTRA' : 'EKSTRA');
                    return strtoupper((string) $klasifikasi) === $target;
                })
                ->values();
        }

        return Inventory::where('kib_type', $code)
            ->orderBy('id')
            ->get();
    }

    /**
     * Bangun Worksheet KIB E persis format KIB TW III SMPN 025 Jambi.xlsx.
     */
    private function buildKibESheet(Spreadsheet $spreadsheet, Collection $items, array $signer): void
    {
        $ws = new Worksheet($spreadsheet, 'KIB E');
        $spreadsheet->addSheet($ws);

        $ws->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
        $ws->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_FOLIO);
        $ws->getPageSetup()->setFitToWidth(1);
        $ws->getPageSetup()->setFitToHeight(0);

        $ws->mergeCells('A2:R2')->setCellValue('A2', 'KARTU INVENTARIS BARANG (KIB)');
        $ws->mergeCells('A3:R3')->setCellValue('A3', '( E ). ASET TETAP LAINNYA');
        $ws->mergeCells('A4:R4')->setCellValue('A4', 'TAHUN ' . $signer['tahun']);
        $ws->setCellValue('A6', 'NAMA SEKOLAH  :  ' . strtoupper($signer['nama_sekolah']));

        $ws->getStyle('A2:A4')->applyFromArray([
            'font' => ['name' => 'Calibri', 'size' => 12, 'bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $ws->getStyle('A6')->applyFromArray([
            'font' => ['name' => 'Calibri', 'size' => 12, 'bold' => true],
        ]);

        // Header Tabel (Baris 8 & 9)
        $ws->mergeCells('A8:A9')->setCellValue('A8', 'Nama Barang/ Jenis Barang');
        $ws->mergeCells('B8:C8')->setCellValue('B8', 'Nomor');
        $ws->setCellValue('B9', 'Kode Barang');
        $ws->setCellValue('C9', 'Register');

        $ws->mergeCells('D8:E8')->setCellValue('D8', 'Buku/Perpustakaan');
        $ws->setCellValue('D9', 'Judul/ Pencipta');
        $ws->setCellValue('E9', 'Spesifikasi');

        $ws->mergeCells('F8:H8')->setCellValue('F8', 'Barang Bercorak Kesenian/Kebudayaan');
        $ws->setCellValue('F9', 'Asal Daerah');
        $ws->setCellValue('G9', 'Pencipta');
        $ws->setCellValue('H9', 'Bahan');

        $ws->mergeCells('I8:J8')->setCellValue('I8', 'Hewan/Ternak dan Tumbuhan');
        $ws->setCellValue('I9', 'Jenis');
        $ws->setCellValue('J9', 'Ukuran');

        $ws->mergeCells('K8:K9')->setCellValue('K8', 'Jumlah');
        $ws->mergeCells('L8:L9')->setCellValue('L8', 'Tahun Cetak/ Pembelian');
        $ws->mergeCells('M8:M9')->setCellValue('M8', 'Asal Usul Cara Perolehan');
        $ws->mergeCells('N8:N9')->setCellValue('N8', 'Harga Satuan');
        $ws->mergeCells('O8:O9')->setCellValue('O8', 'Harga (Rp)');
        $ws->mergeCells('P8:P9')->setCellValue('P8', 'NO,SPL');
        $ws->mergeCells('Q8:Q9')->setCellValue('Q8', 'TGL');
        $ws->setCellValue('R8', 'KODE.REK');
        $ws->setCellValue('R9', 'DI BKU');

        $ws->getStyle('A8:R9')->applyFromArray($this->headerStyleArray(10, true));
        $ws->getRowDimension(8)->setRowHeight(24);
        $ws->getRowDimension(9)->setRowHeight(24);

        $rowIdx = 10;
        if ($items->isEmpty()) {
            $ws->setCellValue("A{$rowIdx}", '-');
            $rowIdx++;
        } else {
            foreach ($items as $item) {
                $d = $item->details ?? [];
                $ws->setCellValue("A{$rowIdx}", $item->nama_barang);
                $ws->setCellValue("B{$rowIdx}", $item->kode_barang);
                $ws->setCellValue("C{$rowIdx}", is_numeric($item->nomor_register) ? (int) $item->nomor_register : $item->nomor_register);
                $ws->setCellValue("D{$rowIdx}", $d['judulPencipta'] ?? $item->nama_barang);
                $ws->setCellValue("E{$rowIdx}", $d['spesifikasi'] ?? '');
                $ws->setCellValue("F{$rowIdx}", $d['asalDaerah'] ?? '');
                $ws->setCellValue("G{$rowIdx}", $d['pencipta'] ?? '');
                $ws->setCellValue("H{$rowIdx}", $d['bahan'] ?? '');
                $ws->setCellValue("I{$rowIdx}", '');
                $ws->setCellValue("J{$rowIdx}", $d['ukuran'] ?? '');
                $ws->setCellValue("K{$rowIdx}", (int) $item->jumlah);
                $ws->setCellValue("L{$rowIdx}", (int) $item->tahun_perolehan);
                $ws->setCellValue("M{$rowIdx}", $item->asal_usul);
                $ws->setCellValue("N{$rowIdx}", (int) $item->harga_satuan);
                $ws->setCellValue("O{$rowIdx}", (int) $item->total_harga);
                $ws->setCellValue("P{$rowIdx}", $item->nomor_spl);

                if ($item->tanggal_spl) {
                    $ws->setCellValue("Q{$rowIdx}", ExcelDate::PHPToExcel($item->tanggal_spl->toDateTime()));
                    $ws->getStyle("Q{$rowIdx}")->getNumberFormat()->setFormatCode('mm-dd-yy');
                }
                $ws->setCellValue("R{$rowIdx}", $item->kode_rekening_belanja);

                $ws->getStyle("N{$rowIdx}:O{$rowIdx}")->getNumberFormat()->setFormatCode('#,##0');
                $rowIdx++;
            }
        }

        $lastDataRow = max(10, $rowIdx - 1);
        $totalRow = $lastDataRow + 1;

        $ws->mergeCells("A{$totalRow}:M{$totalRow}")->setCellValue("A{$totalRow}", 'Jumlah Total');
        $ws->setCellValue("N{$totalRow}", "=SUM(N10:N{$lastDataRow})");
        $ws->setCellValue("O{$totalRow}", "=SUM(O10:O{$lastDataRow})");

        $ws->getStyle("A10:R{$totalRow}")->applyFromArray($this->bodyBorderStyleArray(10));
        $ws->getStyle("C10:C{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $ws->getStyle("K10:M{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $ws->getStyle("P10:R{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $ws->getStyle("A{$totalRow}:R{$totalRow}")->getFont()->setBold(true);
        $ws->getStyle("A{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $ws->getStyle("N{$totalRow}:O{$totalRow}")->getNumberFormat()->setFormatCode('#,##0');

        // Blok Tanda Tangan
        $sigRow = $totalRow + 1;
        $ws->setCellValue("P{$sigRow}", $signer['tanggal_laporan']);
        $ws->setCellValue('A' . ($sigRow + 1), '                           Mengetahui  :');
        $ws->setCellValue('A' . ($sigRow + 2), '                           Kepala Sekolah,');
        $ws->setCellValue('P' . ($sigRow + 2), 'Pengelola Barang');
        $ws->setCellValue('A' . ($sigRow + 4), '                           ' . $signer['nama_kepsek']);
        $ws->setCellValue('A' . ($sigRow + 5), '                           NIP. ' . $signer['nip_kepsek']);
        $ws->setCellValue('P' . ($sigRow + 5), $signer['nama_pengelola']);
        $ws->setCellValue('P' . ($sigRow + 6), 'NIP.  ' . $signer['nip_pengelola']);

        $ws->getStyle("A{$sigRow}:R" . ($sigRow + 6))->getFont()->setName('Calibri')->setSize(11);
        $ws->getStyle('A' . ($sigRow + 4))->getFont()->setBold(true);
        $ws->getStyle('P' . ($sigRow + 5))->getFont()->setBold(true);

        $widths = [
            'A' => 42, 'B' => 24, 'C' => 9, 'D' => 20, 'E' => 14,
            'F' => 10, 'G' => 10, 'H' => 10, 'I' => 8, 'J' => 10,
            'K' => 9, 'L' => 12, 'M' => 12, 'N' => 13, 'O' => 15,
            'P' => 18, 'Q' => 12, 'R' => 22,
        ];
        foreach ($widths as $col => $w) {
            $ws->getColumnDimension($col)->setWidth($w);
        }
    }

    /**
     * Bangun Worksheet KIB B / KIB B EKSTRA / KIB B INTRA persis format sekolah.
     */
    private function buildKibBSheet(Spreadsheet $spreadsheet, string $sheetTitle, string $subLabel, Collection $items, array $signer): void
    {
        $ws = new Worksheet($spreadsheet, $sheetTitle);
        $spreadsheet->addSheet($ws);

        $ws->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
        $ws->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_LEGAL);
        $ws->getPageSetup()->setFitToWidth(1);
        $ws->getPageSetup()->setFitToHeight(0);

        $subTitle = '(PERALATAN DAN MESIN)' . ($subLabel !== '' ? ' ' . $subLabel : '');

        $ws->mergeCells('A1:U1')->setCellValue('A1', 'KARTU INVENTARIS BARANG (KIB) B');
        $ws->mergeCells('A2:U2')->setCellValue('A2', $subTitle);
        $ws->mergeCells('A3:U3')->setCellValue('A3', 'TAHUN ' . $signer['tahun']);
        $ws->setCellValue('B5', 'Nama Satuan Pendidikan    :  ' . $signer['nama_sekolah']);

        $ws->getStyle('A1:A3')->applyFromArray([
            'font' => ['name' => 'Calibri', 'size' => 14, 'bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $ws->getStyle('B5')->applyFromArray([
            'font' => ['name' => 'Calibri', 'size' => 12, 'bold' => true],
        ]);

        // Header 4 Baris (Baris 6 s.d. 9) + Baris Nomor Kolom 1..20 (Baris 10)
        $ws->mergeCells('A6:A9')->setCellValue('A6', 'No');
        $ws->mergeCells('B7:B9')->setCellValue('B7', "Kode\nBarang");
        $ws->mergeCells('C7:C9')->setCellValue('C7', "Nama Barang /\nJenis Barang");
        $ws->mergeCells('D7:D9')->setCellValue('D7', "Nomor\nRegister");
        $ws->mergeCells('E7:E9')->setCellValue('E7', 'Merk / Type');
        $ws->mergeCells('F7:F9')->setCellValue('F7', "Ukuran /\nCC");
        $ws->mergeCells('G7:G9')->setCellValue('G7', 'Bahan');
        $ws->mergeCells('H7:H9')->setCellValue('H7', "Tahun\nPembelian");

        $ws->mergeCells('I6:M7')->setCellValue('I6', 'N o m o r');
        $ws->mergeCells('I8:I9')->setCellValue('I8', 'Pabrik');
        $ws->mergeCells('J8:J9')->setCellValue('J8', 'Rangka');
        $ws->mergeCells('K8:K9')->setCellValue('K8', 'Mesin');
        $ws->mergeCells('L8:L9')->setCellValue('L8', 'Polisi');
        $ws->mergeCells('M8:M9')->setCellValue('M8', 'BPKB');

        $ws->mergeCells('N7:N9')->setCellValue('N7', "Asal Usul -\nCara Perolehan");
        $ws->mergeCells('O7:O9')->setCellValue('O7', "Jumlah -\nBarang / Unit");

        $ws->mergeCells('P6:Q7')->setCellValue('P6', 'Harga ( Rp )');
        $ws->mergeCells('P8:P9')->setCellValue('P8', 'Satuan');
        $ws->mergeCells('Q8:Q9')->setCellValue('Q8', 'Jumlah');

        $ws->mergeCells('R6:R9')->setCellValue('R6', 'Tgl SPL');
        $ws->mergeCells('S6:S9')->setCellValue('S6', 'No SPL');
        $ws->mergeCells('T6:T9')->setCellValue('T6', 'Kode Rekening Belanja');
        $ws->mergeCells('U6:U9')->setCellValue('U6', 'SEKOLAH');

        // Baris 10: Nomor Kolom 1..20 (sesuai file asli: N=14, O kosong, P=15 .. U=20)
        $colNums = [
            'A' => 1, 'B' => 2, 'C' => 3, 'D' => 4, 'E' => 5, 'F' => 6, 'G' => 7,
            'H' => 8, 'I' => 9, 'J' => 10, 'K' => 11, 'L' => 12, 'M' => 13, 'N' => 14,
            'P' => 15, 'Q' => 16, 'R' => 17, 'S' => 18, 'T' => 19, 'U' => 20,
        ];
        foreach ($colNums as $colLetter => $num) {
            $ws->setCellValue("{$colLetter}10", $num);
        }

        $ws->getStyle('A6:U10')->applyFromArray($this->headerStyleArray(10, true));

        $rowIdx = 11;
        $no = 1;
        if ($items->isEmpty()) {
            $ws->setCellValue("A{$rowIdx}", '-');
            $rowIdx++;
        } else {
            foreach ($items as $item) {
                $d = $item->details ?? [];
                $ws->setCellValue("A{$rowIdx}", $no++);
                $ws->setCellValue("B{$rowIdx}", $item->kode_barang);
                $ws->setCellValue("C{$rowIdx}", $item->nama_barang);
                $ws->setCellValue("D{$rowIdx}", is_numeric($item->nomor_register) ? (int) $item->nomor_register : $item->nomor_register);
                $ws->setCellValue("E{$rowIdx}", ($d['merkType'] ?? '-') !== '-' ? $d['merkType'] : '');
                $ws->setCellValue("F{$rowIdx}", ($d['ukuranCc'] ?? '-') !== '-' ? $d['ukuranCc'] : '');
                $ws->setCellValue("G{$rowIdx}", ($d['bahan'] ?? '-') !== '-' ? $d['bahan'] : '');
                $ws->setCellValue("H{$rowIdx}", (int) $item->tahun_perolehan);
                $ws->setCellValue("I{$rowIdx}", ($d['nomorPabrik'] ?? '-') !== '-' ? $d['nomorPabrik'] : '');
                $ws->setCellValue("J{$rowIdx}", ($d['nomorRangka'] ?? '-') !== '-' ? $d['nomorRangka'] : '');
                $ws->setCellValue("K{$rowIdx}", ($d['nomorMesin'] ?? '-') !== '-' ? $d['nomorMesin'] : '');
                $ws->setCellValue("L{$rowIdx}", ($d['nomorPolisi'] ?? '-') !== '-' ? $d['nomorPolisi'] : '');
                $ws->setCellValue("M{$rowIdx}", ($d['nomorBpkb'] ?? '-') !== '-' ? $d['nomorBpkb'] : '');
                $ws->setCellValue("N{$rowIdx}", $item->asal_usul);
                $ws->setCellValue("O{$rowIdx}", (int) $item->jumlah);
                $ws->setCellValue("P{$rowIdx}", (int) $item->harga_satuan);
                $ws->setCellValue("Q{$rowIdx}", (int) $item->total_harga);

                if ($item->tanggal_spl) {
                    $ws->setCellValue("R{$rowIdx}", ExcelDate::PHPToExcel($item->tanggal_spl->toDateTime()));
                    $ws->getStyle("R{$rowIdx}")->getNumberFormat()->setFormatCode('mm-dd-yy');
                }
                $ws->setCellValue("S{$rowIdx}", $item->nomor_spl);
                $ws->setCellValue("T{$rowIdx}", $item->kode_rekening_belanja);
                $ws->setCellValue("U{$rowIdx}", $subLabel === '' ? 'SMP Negeri 25' : 'SMPN 25');

                $ws->getStyle("P{$rowIdx}:Q{$rowIdx}")->getNumberFormat()->setFormatCode('#,##0');
                $rowIdx++;
            }
        }

        $lastDataRow = max(11, $rowIdx - 1);
        $totalRow = $lastDataRow + 1;

        $ws->mergeCells("A{$totalRow}:N{$totalRow}")->setCellValue("A{$totalRow}", $subLabel === '' ? 'Jumlah Total' : 'JUMLAH SMP 25');
        $ws->setCellValue("P{$totalRow}", "=SUM(P11:P{$lastDataRow})");
        $ws->setCellValue("Q{$totalRow}", "=SUM(Q11:Q{$lastDataRow})");

        $ws->getStyle("A11:U{$totalRow}")->applyFromArray($this->bodyBorderStyleArray(10));
        $ws->getStyle("A11:A{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $ws->getStyle("D11:D{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $ws->getStyle("H11:H{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $ws->getStyle("N11:O{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $ws->getStyle("R11:U{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $ws->getStyle("A{$totalRow}:U{$totalRow}")->getFont()->setBold(true);
        $ws->getStyle("A{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $ws->getStyle("P{$totalRow}:Q{$totalRow}")->getNumberFormat()->setFormatCode('#,##0');

        // Blok Tanda Tangan
        $sigRow = $totalRow + 3;
        $ws->setCellValue("C{$sigRow}", 'Mengetahui  :');
        $ws->setCellValue("R{$sigRow}", $signer['tanggal_laporan']);
        $ws->setCellValue('C' . ($sigRow + 1), 'Kepala Sekolah,');
        $ws->setCellValue('R' . ($sigRow + 2), 'Pengelola Barang');
        $ws->setCellValue('C' . ($sigRow + 5), $signer['nama_kepsek']);
        $ws->setCellValue('C' . ($sigRow + 6), 'NIP. ' . $signer['nip_kepsek']);
        $ws->setCellValue('R' . ($sigRow + 6), $signer['nama_pengelola']);
        $ws->setCellValue('R' . ($sigRow + 7), 'NIP.  ' . $signer['nip_pengelola']);

        $ws->getStyle("C{$sigRow}:U" . ($sigRow + 7))->getFont()->setName('Calibri')->setSize(11);
        $ws->getStyle('C' . ($sigRow + 5))->getFont()->setBold(true);
        $ws->getStyle('R' . ($sigRow + 6))->getFont()->setBold(true);

        $widths = [
            'A' => 5, 'B' => 26, 'C' => 28, 'D' => 9, 'E' => 16,
            'F' => 9, 'G' => 9, 'H' => 11, 'I' => 8, 'J' => 8,
            'K' => 8, 'L' => 8, 'M' => 8, 'N' => 12, 'O' => 9,
            'P' => 13, 'Q' => 14, 'R' => 12, 'S' => 24, 'T' => 22, 'U' => 16,
        ];
        foreach ($widths as $col => $w) {
            $ws->getColumnDimension($col)->setWidth($w);
        }
    }

    /**
     * Worksheet KIB A, C, D, F mengikuti standar resmi sekolah.
     */
    private function buildGenericKibSheet(Spreadsheet $spreadsheet, string $kibCode, Collection $items, array $signer): void
    {
        $meta = Inventory::kibMeta()[$kibCode] ?? ['short' => 'KIB ' . $kibCode, 'title' => 'Aset Tetap', 'official' => 'KARTU INVENTARIS BARANG'];
        $ws = new Worksheet($spreadsheet, 'KIB ' . $kibCode);
        $spreadsheet->addSheet($ws);

        $ws->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
        $ws->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_FOLIO);

        $ws->mergeCells('A1:L1')->setCellValue('A1', $meta['official']);
        $ws->mergeCells('A2:L2')->setCellValue('A2', 'TAHUN ' . $signer['tahun']);
        $ws->setCellValue('A4', 'NAMA SEKOLAH : ' . strtoupper($signer['nama_sekolah']));

        $ws->getStyle('A1:A2')->applyFromArray([
            'font' => ['name' => 'Calibri', 'size' => 13, 'bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $headers = [
            'No', 'Kode Barang', 'Nama Barang / Jenis Barang', 'Nomor Register',
            'Spesifikasi / Konstruksi', 'Lokasi / Letak', 'Tahun', 'Asal Usul',
            'Jumlah', 'Harga Satuan', 'Jumlah Harga (Rp)', 'No & Tgl SPL / Rek',
        ];
        $ws->fromArray([$headers], null, 'A6');
        $ws->getStyle('A6:L6')->applyFromArray($this->headerStyleArray(10, true));

        $rowIdx = 7;
        $no = 1;
        foreach ($items as $item) {
            $ws->fromArray([[
                $no++,
                $item->kode_barang,
                $item->nama_barang,
                $item->nomor_register,
                $item->spesifikasiRingkas(),
                $item->lokasi ?: '-',
                $item->tahun_perolehan,
                $item->asal_usul,
                $item->jumlah,
                $item->harga_satuan,
                $item->total_harga,
                $item->nomor_spl . ' (' . ($item->tanggal_spl?->format('d/m/Y') ?? '-') . ') / ' . $item->kode_rekening_belanja,
            ]], null, "A{$rowIdx}");
            $ws->getStyle("J{$rowIdx}:K{$rowIdx}")->getNumberFormat()->setFormatCode('#,##0');
            $rowIdx++;
        }

        $lastRow = max(7, $rowIdx - 1);
        $totalRow = $lastRow + 1;
        $ws->mergeCells("A{$totalRow}:I{$totalRow}")->setCellValue("A{$totalRow}", 'Jumlah Total');
        $ws->setCellValue("J{$totalRow}", "=SUM(J7:J{$lastRow})");
        $ws->setCellValue("K{$totalRow}", "=SUM(K7:K{$lastRow})");
        $ws->getStyle("A7:L{$totalRow}")->applyFromArray($this->bodyBorderStyleArray(10));
        $ws->getStyle("A{$totalRow}:L{$totalRow}")->getFont()->setBold(true);
        $ws->getStyle("J{$totalRow}:K{$totalRow}")->getNumberFormat()->setFormatCode('#,##0');

        foreach (range('A', 'L') as $col) {
            $ws->getColumnDimension($col)->setAutoSize(true);
        }
    }

    private function resolveSchoolSigners(): array
    {
        $s = SchoolSetting::current();
        $raw = $s ? $s->getAttributes() : [];

        return [
            'nama_sekolah' => $raw['nama_sekolah'] ?? $raw['school_name'] ?? 'SMP Negeri 25 Kota Jambi',
            'alamat_sekolah' => $raw['alamat_sekolah'] ?? $raw['school_address'] ?? 'Jl. Kopral Sardi RT. 25 Kel. Paal Lima Kec. Kota Baru, Kota Jambi',
            'nama_kepsek' => $raw['nama_kepala_sekolah'] ?? $raw['principal_name'] ?? 'Elvira, S.Pd',
            'nip_kepsek' => $raw['nip_kepala_sekolah'] ?? $raw['principal_nip'] ?? '19750912 200604 2 011',
            'nama_pengelola' => $raw['nama_pengelola_barang'] ?? $raw['manager_name'] ?? 'Sefti Reza',
            'nip_pengelola' => $raw['nip_pengelola_barang'] ?? $raw['manager_nip'] ?? '19830907 200903 2 007',
            'tanggal_laporan' => $raw['tanggal_laporan'] ?? $raw['report_date'] ?? 'Jambi, ' . now()->translatedFormat('d F Y'),
            'tahun' => $raw['tahun_anggaran'] ?? $raw['fiscal_year'] ?? date('Y'),
        ];
    }

    private function headerStyleArray(int $fontSize = 10, bool $bold = true): array
    {
        return [
            'font' => ['name' => 'Calibri', 'size' => $fontSize, 'bold' => $bold],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F1F5F9'],
            ],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '000000']],
            ],
        ];
    }

    private function bodyBorderStyleArray(int $fontSize = 10): array
    {
        return [
            'font' => ['name' => 'Calibri', 'size' => $fontSize],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '000000']],
            ],
        ];
    }
}