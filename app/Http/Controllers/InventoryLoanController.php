<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\InventoryLoan;
use App\Models\InventoryUnit;
use App\Models\SchoolSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InventoryLoanController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = (string)$request->query('status', 'ALL');

        // Pastikan seluruh inventaris sudah memiliki record unit
        Inventory::doesntHave('units')->get()->each(fn (Inventory $inv) =>$inv->syncUnits());

        $allLoans = InventoryLoan::query()
            ->with(['inventory', 'unit', 'creator'])
            ->latest('tanggal_pinjam')
            ->latest('id')
            ->get();

        // Kelompokkan riwayat peminjaman berdasarkan transaksi serempak
        $allGroups = $this->groupLoansIntoBatches($allLoans);

        $activeGroupsCount = $allGroups->where('status', 'Dipinjam')->count();$returnedGroupsCount = $allGroups->where('status', 'Dikembalikan')->count();$overdueGroupsCount = $allGroups->filter(fn (array$g) => $g['status'] === 'Dipinjam' &&$g['hari_terlambat'] > 0)->count();

        $loanGroups = match ($statusFilter) {
            'Dipinjam' => $allGroups->where('status', 'Dipinjam')->values(),
            'Dikembalikan' => $allGroups->where('status', 'Dikembalikan')->values(),
            default => $allGroups->values(),
        };

        // Ambil khusus kategori Sarana (KIB B & E) yang punya unit tersedia & layak pinjam (B / KB)
        $loanableInventories = Inventory::query()
            ->where('kategori_aset', 'Sarana')
            ->whereHas('units', function ($q): void {$q->where('status_pinjam', 'Tersedia')
                  ->whereIn('kondisi', ['B', 'KB']);
            })
            ->with(['units' => function ($q): void {$q->where('status_pinjam', 'Tersedia')
                  ->whereIn('kondisi', ['B', 'KB'])
                  ->orderBy('unit_number');
            }])
            ->orderBy('kib_type')
            ->orderBy('nama_barang')
            ->get();

        $totalAvailableUnits =$loanableInventories->sum(fn (Inventory $inv) =>$inv->units->count());

        return view('loans.index', [
            'loanGroups' => $loanGroups,
            'loanableInventories' => $loanableInventories,
            'totalAvailableUnits' => $totalAvailableUnits,
            'statusFilter' => $statusFilter,
            'countDipinjam' => $allLoans->where('status', 'Dipinjam')->count(),
            'countDikembalikan' => $allLoans->where('status', 'Dikembalikan')->count(),
            'allGroupsCount' => $allGroups->count(),
            'activeGroupsCount' => $activeGroupsCount,
            'returnedGroupsCount' => $returnedGroupsCount,
            'overdueGroupsCount' => $overdueGroupsCount,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated =$request->validate([
            'nama_peminjam' => ['required', 'string', 'max:150'],
            'jabatan_peminjam' => ['nullable', 'string', 'max:120'],
            'keperluan' => ['nullable', 'string', 'max:255'],
            'tanggal_pinjam' => ['nullable', 'date'],
            'rencana_kembali' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'selected_units' => ['required', 'array', 'min:1'],
            'selected_units.*.unit_id' => ['required', 'distinct', 'exists:inventory_units,id'],
            'selected_units.*.kondisi_sebelum' => ['required', Rule::in(['B', 'KB', 'RB'])],
        ], [
            'rencana_kembali.required' => 'Tentukan rencana tanggal & jam pengembalian barang.',
            'selected_units.required' => 'Pilih minimal 1 jenis barang dan unit yang akan dipinjam.',
            'selected_units.*.unit_id.distinct' => 'Terdapat kode unit yang terpilih lebih dari satu kali.',
        ]);

        // Waktu pinjam otomatis saat itu (detik itu juga)
        $waktuPinjam = filled($validated['tanggal_pinjam'] ?? null)
            ? Carbon::parse($validated['tanggal_pinjam'])
            : now();
        $rencanaKembali = Carbon::parse($validated['rencana_kembali']);

        if ($rencanaKembali->lt($waktuPinjam->copy()->startOfMinute())) {
            throw ValidationException::withMessages([
                'rencana_kembali' => 'Rencana tanggal & jam pengembalian tidak boleh lebih awal dari waktu peminjaman.',
            ]);
        }

        $selectedEntries =$validated['selected_units'];
        $unitIds = array_column($selectedEntries, 'unit_id');

        $summaryText = DB::transaction(function () use ($validated, $selectedEntries,$unitIds, $waktuPinjam,$rencanaKembali, $request): string {$units = InventoryUnit::with('inventory')
                ->whereIn('id', $unitIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $affectedInventories = [];$itemNames = [];

            foreach ($selectedEntries as$entry) {
                $unitId = (int)$entry['unit_id'];
                /** @var InventoryUnit|null $unit */$unit = $units->get($unitId);

                if (! $unit || $unit->status_pinjam !== 'Tersedia') {$kode = $unit?->kode_unit ?? "#{$unitId}";
                    throw ValidationException::withMessages([
                        'selected_units' => "Unit {$kode} tidak lagi tersedia atau sedang dipinjam orang lain.",
                    ]);
                }

                InventoryLoan::create([
                    'inventory_id' => $unit->inventory_id,
                    'inventory_unit_id' => $unit->id,
                    'nama_peminjam' => trim($validated['nama_peminjam']),
                    'jabatan_peminjam' => $validated['jabatan_peminjam'] ?? null,
                    'keperluan' => $validated['keperluan'] ?? null,
                    'tanggal_pinjam' => $waktuPinjam,
                    'rencana_kembali' => $rencanaKembali,
                    'kondisi_sebelum' => $entry['kondisi_sebelum'],
                    'status' => 'Dipinjam',
                    'catatan' => $validated['catatan'] ?? null,
                    'created_by' => $request->user()?->id,
                ]);

                $unit->update([
                    'status_pinjam' => 'Dipinjam',
                    'kondisi' => $entry['kondisi_sebelum'],
                ]);

                if ($unit->inventory) {$affectedInventories[$unit->inventory->id] =$unit->inventory;
                    $itemNames[$unit->inventory->id] =$unit->inventory->nama_barang;
                }
            }

            foreach ($affectedInventories as $inventory) {$inventory->refreshAggregateKondisi();
            }

            $totalCount = count($selectedEntries);
            $distinctItems = array_values($itemNames);

            if (count($distinctItems) === 1) {
                return "{$totalCount} unit ({$distinctItems[0]})";
            }

            return "{$totalCount} unit dari " . count($distinctItems) . ' jenis barang';
        });

        return redirect()
            ->route('loans.index')
            ->with('success', "Peminjaman {$summaryText} atas nama {$validated['nama_peminjam']} berhasil dicatat.");
    }

    public function returnUnit(Request $request, InventoryLoan$loan): RedirectResponse
    {
        if ($loan->status === 'Dikembalikan') {
            return back()->withErrors(['loan' => 'Transaksi peminjaman ini sudah dikembalikan sebelumnya.']);
        }

        $validated =$request->validate([
            'tanggal_kembali' => ['nullable', 'date'],
            'default_kondisi_sesudah' => ['nullable', Rule::in(['B', 'KB', 'RB'])],
            'unit_conditions' => ['nullable', 'array'],
            'unit_conditions.*' => ['required', Rule::in(['B', 'KB', 'RB'])],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        // Waktu pengembalian otomatis mengikuti saat konfirmasi (detik itu juga)
        $waktuKembali = filled($validated['tanggal_kembali'] ?? null)
            ? Carbon::parse($validated['tanggal_kembali'])
            : now();

        if ($waktuKembali->lt($loan->tanggal_pinjam)) {$waktuKembali = now();
        }

        $unitConditions =$validated['unit_conditions'] ?? [];
        $fallbackKondisi =$validated['default_kondisi_sesudah'] ?? 'B';

        $returnedCount = DB::transaction(function () use ($validated,$loan, $waktuKembali,$unitConditions, $fallbackKondisi): int {$batchLoans = InventoryLoan::query()
                ->with(['unit', 'inventory'])
                ->where('status', 'Dipinjam')
                ->where('nama_peminjam', $loan->nama_peminjam)
                ->where('tanggal_pinjam', $loan->tanggal_pinjam)
                ->when(
                    $loan->jabatan_peminjam !== null &&$loan->jabatan_peminjam !== '',
                    fn ($q) => $q->where('jabatan_peminjam',$loan->jabatan_peminjam),
                    fn ($q) =>$q->where(fn ($sub) =>$sub->whereNull('jabatan_peminjam')->orWhere('jabatan_peminjam', ''))
                )
                ->when(
                    $loan->keperluan !== null &&$loan->keperluan !== '',
                    fn ($q) => $q->where('keperluan',$loan->keperluan),
                    fn ($q) =>$q->where(fn ($sub) =>$sub->whereNull('keperluan')->orWhere('keperluan', ''))
                )
                ->lockForUpdate()
                ->get();

            if ($batchLoans->isEmpty()) {
                $batchLoans = collect([$loan->load(['unit', 'inventory'])]);
            }

            $affectedInventories = [];

            foreach ($batchLoans as$itemLoan) {
                $kondisiAkhir =$unitConditions[$itemLoan->id] ?? $fallbackKondisi;

                $itemLoan->update([
                    'tanggal_kembali' => $waktuKembali,
                    'kondisi_sesudah' => $kondisiAkhir,
                    'status' => 'Dikembalikan',
                    'catatan' => filled($validated['catatan'] ?? null) ? $validated['catatan'] :$itemLoan->catatan,
                ]);

                if ($itemLoan->unit) {$itemLoan->unit->update([
                        'status_pinjam' => 'Tersedia',
                        'kondisi' => $kondisiAkhir,
                    ]);
                }

                if ($itemLoan->inventory) {$affectedInventories[$itemLoan->inventory->id] =$itemLoan->inventory;
                }
            }

            foreach ($affectedInventories as $inventory) {$inventory->refreshAggregateKondisi();
            }

            return $batchLoans->count();
        });

        return redirect()
            ->route('loans.index')
            ->with('success', "Pengembalian serempak {$returnedCount} unit atas nama {$loan->nama_peminjam} berhasil dicatat.");
    }

    /**
     * Cetak Laporan PDF Peminjaman & Pengembalian Aset (khusus dari tab Peminjaman).
     */
    public function pdf(Request $request): Response
    {
        $statusFilter = (string)$request->query('status', 'ALL');

        $allLoans = InventoryLoan::query()
            ->with(['inventory', 'unit', 'creator'])
            ->latest('tanggal_pinjam')
            ->latest('id')
            ->get();

        $allGroups = $this->groupLoansIntoBatches($allLoans);
        $loanGroups = match ($statusFilter) {
            'Dipinjam' => $allGroups->where('status', 'Dipinjam')->values(),
            'Dikembalikan' => $allGroups->where('status', 'Dikembalikan')->values(),
            default => $allGroups->values(),
        };

        $signer =$this->resolveSchoolSigners();

        $pdf = Pdf::loadView('loans.pdf', [
            'loanGroups' => $loanGroups,
            'statusFilter' => $statusFilter,
            'signer' => $signer,
        ])->setPaper('folio', 'landscape');

        return $pdf->stream('Laporan_Peminjaman_Aset_SMPN_25_Kota_Jambi.pdf');
    }

    /**
     * Export Excel (.xlsx) Laporan Peminjaman & Pengembalian Aset (khusus dari tab Peminjaman).
     */
    public function excel(Request $request): StreamedResponse
    {
        $statusFilter = (string) $request->query('status', 'ALL');

        $allLoans = InventoryLoan::query()
            ->with(['inventory', 'unit', 'creator'])
            ->latest('tanggal_pinjam')
            ->latest('id')
            ->get();

        $allGroups = $this->groupLoansIntoBatches($allLoans);
        $loanGroups = match ($statusFilter) {
            'Dipinjam' => $allGroups->where('status', 'Dipinjam')->values(),
            'Dikembalikan' => $allGroups->where('status', 'Dikembalikan')->values(),
            default => $allGroups->values(),
        };

        $signer = $this->resolveSchoolSigners();

        $spreadsheet = new Spreadsheet();
        $ws = $spreadsheet->getActiveSheet();
        $ws->setTitle('Laporan Peminjaman');

        $ws->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
        $ws->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_FOLIO);
        $ws->getPageSetup()->setFitToWidth(1);
        $ws->getPageSetup()->setFitToHeight(0);

        $ws->mergeCells('A1:J1')->setCellValue('A1', 'LAPORAN PEMINJAMAN DAN PENGEMBALIAN SARANA / INVENTARIS BARANG');
        $ws->mergeCells('A2:J2')->setCellValue('A2', strtoupper($signer['nama_sekolah']));
        $ws->mergeCells('A3:J3')->setCellValue('A3', 'TAHUN ' . $signer['tahun']);
        $ws->setCellValue('A5', 'Nama Satuan Pendidikan : ' . $signer['nama_sekolah']);

        $ws->getStyle('A1:A3')->applyFromArray([
            'font' => ['name' => 'Calibri', 'size' => 12, 'bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $ws->getStyle('A5')->getFont()->setName('Calibri')->setSize(11)->setBold(true);

        $headers = [
            'No',
            'Nama Peminjam',
            'Jabatan / Kelas',
            'Keperluan',
            'Barang & Kode Unit Dipinjam',
            'Waktu Pinjam',
            'Rencana Kembali',
            'Waktu Kembali',
            'Kondisi (Sebelum → Sesudah)',
            'Status & Ketepatan Waktu',
        ];
        $ws->fromArray([$headers], null, 'A7');
        $ws->getStyle('A7:J7')->applyFromArray([
            'font' => ['name' => 'Calibri', 'size' => 10, 'bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '000000']]],
        ]);
        $ws->getRowDimension(7)->setRowHeight(26);

        $rowIdx = 8;
        $no = 1;
        if ($loanGroups->isEmpty()) {
            $ws->mergeCells("A{$rowIdx}:J{$rowIdx}")->setCellValue("A{$rowIdx}", 'Belum ada data peminjaman.');
            $rowIdx++;
        } else {
            foreach ($loanGroups as $group) {
                $barangLines = [];
                foreach ($group['items_breakdown'] as $itemGroup) {
                    $namaBarang = $itemGroup['inventory']?->nama_barang ?? '-';
                    $kodeList = $itemGroup['loans']->map(fn (InventoryLoan $l) => $l->unit?->kode_unit ?? '-')->implode(', ');
                    $barangLines[] = "{$namaBarang} ({$itemGroup['count']} unit): {$kodeList}";
                }

                $kondisiText = "Sebelum: {$group['kondisi_sebelum_summary']}" .
                    ($group['kondisi_sesudah_summary'] ? "\nSesudah: {$group['kondisi_sesudah_summary']}" : '');

                $statusText = "{$group['status']} ({$group['total_units']} Unit)\n{$group['ketepatan_label']}";

                $ws->fromArray([[
                    $no++,$group['nama_peminjam'],
                    $group['jabatan_peminjam'] ?: '-',$group['keperluan'] ?: '-',
                    implode("\n", $barangLines),
                    $group['tanggal_pinjam']?->format('d/m/Y H:i:s') ?? '-',$group['rencana_kembali']?->format('d/m/Y H:i') ?? '-',
                    $group['tanggal_kembali'] ?$group['tanggal_kembali']->format('d/m/Y H:i:s') : 'Belum Dikembalikan',
                    $kondisiText,$statusText,
                ]], null, "A{$rowIdx}");
                $rowIdx++;
            }
        }

        $lastDataRow = max(8,$rowIdx - 1);
        $ws->getStyle("A8:J{$lastDataRow}")->applyFromArray([
            'font' => ['name' => 'Calibri', 'size' => 10],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '000000']]],
        ]);
        $ws->getStyle("A8:A{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $ws->getStyle("F8:H{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Blok Tanda Tangan Resmi
        $sigRow =$lastDataRow + 2;
        $ws->setCellValue("B{$sigRow}", 'Mengetahui :');
        $ws->setCellValue("I{$sigRow}", $signer['tanggal_laporan']);
        $ws->setCellValue('B' . ($sigRow + 1), 'Kepala Sekolah,');
        $ws->setCellValue('I' . ($sigRow + 1), 'Pengelola Barang,');
        $ws->setCellValue('B' . ($sigRow + 5), $signer['nama_kepsek']);$ws->setCellValue('B' . ($sigRow + 6), 'NIP. ' .$signer['nip_kepsek']);
        $ws->setCellValue('I' . ($sigRow + 5), $signer['nama_pengelola']);$ws->setCellValue('I' . ($sigRow + 6), 'NIP. ' .$signer['nip_pengelola']);

        $ws->getStyle("B{$sigRow}:J" . ($sigRow + 6))->getFont()->setName('Calibri')->setSize(11);
        $ws->getStyle('B' . ($sigRow + 5))->getFont()->setBold(true);
        $ws->getStyle('I' . ($sigRow + 5))->getFont()->setBold(true);

        $widths = [
            'A' => 5, 'B' => 22, 'C' => 16, 'D' => 24, 'E' => 42,
            'F' => 18, 'G' => 17, 'H' => 18, 'I' => 24, 'J' => 24,
        ];
        foreach ($widths as$col => $w) {$ws->getColumnDimension($col)->setWidth($w);
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'Laporan_Peminjaman_Aset_SMPN_25_Kota_Jambi_' .$signer['tahun'] . '.xlsx';

        return response()->streamDownload(function () use ($writer): void {$writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Mengelompokkan baris inventory_loans menjadi satu transaksi peminjaman serempak.
     */
    private function groupLoansIntoBatches(Collection $loans): Collection
    {
        return $loans
            ->groupBy(function (InventoryLoan $loan): string {
                return implode('|', [
                    $loan->status,
                    mb_strtolower(trim((string) $loan->nama_peminjam)),
                    mb_strtolower(trim((string) ($loan->jabatan_peminjam ?? ''))),
                    mb_strtolower(trim((string) ($loan->keperluan ?? ''))),
                    $loan->tanggal_pinjam?->format('Y-m-d H:i:s') ?? '',
                    $loan->rencana_kembali?->format('Y-m-d H:i:s') ?? '',
                    $loan->status === 'Dikembalikan' ? ($loan->tanggal_kembali?->format('Y-m-d H:i:s') ?? '') : 'ACTIVE',
                ]);
            })
            ->map(function (Collection $groupLoans): array {
                /** @var InventoryLoan $first */
                $first = $groupLoans->first();

                $sortedLoans = $groupLoans->sortBy(function (InventoryLoan $l): string {
                    return ($l->inventory?->nama_barang ?? '') . '-' . str_pad((string) ($l->unit?->unit_number ?? 0), 6, '0', STR_PAD_LEFT);
                })->values();

                $itemsBreakdown = $sortedLoans
                    ->groupBy('inventory_id')
                    ->map(function (Collection $itemLoans): array {
                        /** @var InventoryLoan $sample */
                        $sample = $itemLoans->first();
                        return [
                            'inventory' => $sample->inventory,
                            'loans' => $itemLoans->values(),
                            'count' => $itemLoans->count(),
                        ];
                    })
                    ->values();

                $kondisiSebelumSummary = $this->summarizeConditions($sortedLoans->pluck('kondisi_sebelum'));
                $kondisiSesudahSummary = $first->status === 'Dikembalikan'
                    ? $this->summarizeConditions($sortedLoans->pluck('kondisi_sesudah')->filter())
                    : null;

                $hariTerlambat = $first->getHariTerlambat();
                $ketepatanLabel = $first->statusKetepatanWaktu();

                return [
                    'anchor_loan' => $first,
                    'loans' => $sortedLoans,
                    'items_breakdown' => $itemsBreakdown,
                    'total_units' => $sortedLoans->count(),
                    'total_item_types' => $itemsBreakdown->count(),
                    'nama_peminjam' => $first->nama_peminjam,
                    'jabatan_peminjam' => $first->jabatan_peminjam,
                    'keperluan' => $first->keperluan,
                    'tanggal_pinjam' => $first->tanggal_pinjam,
                    'rencana_kembali' => $first->rencana_kembali,
                    'tanggal_kembali' => $first->tanggal_kembali,
                    'status' => $first->status,
                    'catatan' => $first->catatan,
                    'kondisi_sebelum_summary' => $kondisiSebelumSummary,
                    'kondisi_sesudah_summary' => $kondisiSesudahSummary,
                    'hari_terlambat' => $hariTerlambat,
                    'ketepatan_label' => $ketepatanLabel,
                ];
            })
            ->values();
    }

    private function summarizeConditions(Collection $codes): string
    {
        if ($codes->isEmpty()) {
            return '-';
        }

        $counts = $codes->countBy();
        $parts = [];
        foreach (['B' => 'Baik (B)', 'KB' => 'Kurang Baik (KB)', 'RB' => 'Rusak Berat (RB)'] as $code => $label) {
            if (($counts[$code] ?? 0) > 0) {
                $parts[] = ($counts->count() === 1 && $codes->count() === 1)
                    ? $label
                    : "{$counts[$code]} {$label}";
            }
        }

        return implode(', ', $parts) ?: '-';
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
}