<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\InventoryUnit;
use App\Models\SchoolSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InventoryController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $activeTab = strtoupper((string) $request->query('kib', 'A'));
        if (! in_array($activeTab, ['A', 'B', 'C', 'D', 'E', 'F', 'ALL'], true)) {
            $activeTab = 'A';
        }

        $search = trim((string) $request->query('q', ''));
        $kategori = (string) $request->query('kategori', 'ALL');
        $kondisi = strtoupper((string) $request->query('kondisi', 'ALL'));
        $tahun = (string) $request->query('tahun', 'ALL');

        $baseQuery = Inventory::query()
            ->globalSearch($search)
            ->when(in_array($kategori, ['Sarana', 'Prasarana'], true), fn ($q) => $q->where('kategori_aset', $kategori))
            ->when(in_array($kondisi, ['B', 'KB', 'RB'], true), fn ($q) => $q->where('kondisi', $kondisi))
            ->when($tahun !== 'ALL' && is_numeric($tahun), fn ($q) => $q->where('tahun_perolehan', (int) $tahun));

        $rawCounts = (clone $baseQuery)
            ->selectRaw('kib_type, COUNT(*) as total')
            ->groupBy('kib_type')
            ->pluck('total', 'kib_type');

        $countsByKib = [];
        $allMatchCount = 0;
        foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $code) {
            $c = (int) ($rawCounts[$code] ?? 0);
            $countsByKib[$code] = $c;
            $allMatchCount += $c;
        }
        $countsByKib['ALL'] = $allMatchCount;

        $items = (clone $baseQuery)
            ->with(['units.activeLoan'])
            ->filterStrictKib($activeTab)
            ->orderByDesc('tahun_perolehan')
            ->orderBy('nomor_register')
            ->get();

        foreach ($items as $item) {
            if ($item->units->isEmpty()) {
                $this->syncUnitsSafely($item);
                $item->load(['units.activeLoan']);
            }
        }

        $availableYears = Inventory::query()
            ->filterStrictKib($activeTab)
            ->select('tahun_perolehan')
            ->distinct()
            ->orderByDesc('tahun_perolehan')
            ->pluck('tahun_perolehan');

        $totalUnit = (int) $items->sum('jumlah');
        $unitBaik = 0;
        $unitTersedia = 0;
        $unitDipinjam = 0;

        foreach ($items as $it) {
            $unitBaik += $it->units->where('kondisi', 'B')->count();
            $unitTersedia += $it->units->where('status_pinjam', 'Tersedia')->count();
            $unitDipinjam += $it->units->where('status_pinjam', 'Dipinjam')->count();
        }

        if ($request->boolean('ajax') || $request->wantsJson()) {
            return response()->json([
                'activeTab' => $activeTab,
                'countsByKib' => $countsByKib,
                'summary' => [
                    'countRecords' => $items->count(),
                    'totalUnits' => $totalUnit,
                    'unitBaik' => $unitBaik,
                    'unitTersedia' => $unitTersedia,
                    'unitDipinjam' => $unitDipinjam,
                ],
                'htmlTable' => view('inventory.partials.table', [
                    'items' => $items,
                    'activeTab' => $activeTab,
                    'search' => $search,
                    'kategori' => $kategori,
                    'kondisi' => $kondisi,
                    'tahun' => $tahun,
                    'countsByKib' => $countsByKib,
                    'kibMeta' => Inventory::kibMeta(),
                ])->render(),
            ]);
        }

        return view('inventory.index', [
            'items' => $items,
            'activeTab' => $activeTab,
            'search' => $search,
            'kategori' => $kategori,
            'kondisi' => $kondisi,
            'tahun' => $tahun,
            'countsByKib' => $countsByKib,
            'availableYears' => $availableYears,
            'totalUnit' => $totalUnit,
            'unitBaik' => $unitBaik,
            'unitTersedia' => $unitTersedia,
            'unitDipinjam' => $unitDipinjam,
            'kibMeta' => Inventory::kibMeta(),
            'dynamicFields' => Inventory::dynamicFields(),
            'settings' => SchoolSetting::current(),
        ]);
    }

    public function create(Request $request): View
    {
        $initialKib = strtoupper((string) $request->query('kib', 'B'));
        if (! in_array($initialKib, ['A', 'B', 'C', 'D', 'E', 'F'], true)) {
            $initialKib = 'B';
        }

        return view('inventory.form', [
            'item' => new Inventory([
                'kib_type' => $initialKib,
                'kategori_aset' => Inventory::defaultKategoriFromKib($initialKib),
                'kondisi' => 'B',
                'jumlah' => 1,
                'tahun_perolehan' => (int) date('Y'),
                'masa_aus' => Inventory::kibMeta()[$initialKib]['masa_aus'] ?? 5,
            ]),
            'isEdit' => false,
            'kibMeta' => Inventory::kibMeta(),
            'dynamicFields' => Inventory::dynamicFields(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $payload = $this->validateInventoryRequest($request);
        $payload['created_by'] = $request->user()?->id;

        $item = DB::transaction(function () use ($payload): Inventory {
            $created = Inventory::create($payload);
            $this->syncUnitsSafely($created);
            return $created;
        });

        return redirect()
            ->route('inventory.index', ['kib' => $item->kib_type])
            ->with('success', "Data {$item->nama_barang} ({$item->jumlah} unit berkode unik) berhasil ditambahkan ke {$item->kategori_aset} — KIB {$item->kib_type}.");
    }

    public function edit(Inventory $inventory): View
    {
        if ($inventory->units()->count() === 0) {
            $this->syncUnitsSafely($inventory);
        }
        $inventory->load('units.activeLoan');

        return view('inventory.form', [
            'item' => $inventory,
            'isEdit' => true,
            'kibMeta' => Inventory::kibMeta(),
            'dynamicFields' => Inventory::dynamicFields(),
        ]);
    }

    public function update(Request $request, Inventory $inventory): RedirectResponse
    {
        $payload = $this->validateInventoryRequest($request);

        DB::transaction(function () use ($inventory, $payload): void {
            $inventory->update($payload);
            $this->syncUnitsSafely($inventory);
            $inventory->refreshAggregateKondisi();
        });

        return redirect()
            ->route('inventory.index', ['kib' => $inventory->kib_type])
            ->with('success', "Data {$inventory->nama_barang} pada KIB {$inventory->kib_type} berhasil diperbarui.");
    }

    public function updateUnit(Request $request, InventoryUnit $unit): RedirectResponse
    {
        $validated = $request->validate([
            'kondisi' => ['required', Rule::in(['B', 'KB', 'RB'])],
            'catatan_unit' => ['nullable', 'string', 'max:500'],
        ]);

        $unit->update($validated);
        $unit->inventory->refreshAggregateKondisi();

        return back()->with('success', "Kondisi unit {$unit->kode_unit} diperbarui menjadi {$unit->kondisiLabel()}.");
    }

    public function destroy(Inventory $inventory): RedirectResponse
    {
        $kib = $inventory->kib_type;
        $nama = $inventory->nama_barang;
        $inventory->delete();

        return redirect()
            ->route('inventory.index', ['kib' => $kib])
            ->with('success', "Data {$nama} telah dihapus dari KIB {$kib}.");
    }

    public function downloadTemplate(): StreamedResponse
    {
        return app(ReportController::class)->excel(request(), 'TEMPLATE');
    }

    public function importExcel(Request $request): RedirectResponse
    {
        $request->validate([
            'file_excel' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
        ]);

        $spreadsheet = IOFactory::load($request->file('file_excel')->getRealPath());
        $sheetNames = $spreadsheet->getSheetNames();
        $upperSheets = array_map(fn ($s) => strtoupper(trim($s)), $sheetNames);

        $recordsToInsert = [];
        $hasOfficialKibSheets = collect($upperSheets)->contains(fn ($s) => str_starts_with($s, 'KIB '));

        if ($hasOfficialKibSheets) {
            $kibBMainItems = [];
            $kibBSubItems = [];
            $kibBSubClassification = [];

            foreach ($spreadsheet->getAllSheets() as $sheet) {
                $titleUpper = strtoupper(trim($sheet->getTitle()));
                $rows = $sheet->toArray(null, true, false, false);

                if (str_starts_with($titleUpper, 'KIB E')) {
                    foreach ($this->parseOfficialKibESheet($rows) as $rec) {
                        $recordsToInsert[] = $rec;
                    }
                } elseif (str_starts_with($titleUpper, 'KIB B')) {
                    $subTag = null;
                    if (str_contains($titleUpper, 'EKSTRA')) {
                        $subTag = 'EKSTRA';
                    } elseif (str_contains($titleUpper, 'INTRA')) {
                        $subTag = 'INTRA';
                    }

                    $parsedB = $this->parseOfficialKibBSheet($rows, $subTag);

                    if ($subTag === null) {
                        $kibBMainItems = $parsedB;
                    } else {
                        foreach ($parsedB as $rec) {
                            $sig = $this->makeKibBSignature($rec);
                            $kibBSubClassification[$sig] = $subTag;
                            $kibBSubItems[] = $rec;
                        }
                    }
                } elseif (preg_match('/^KIB\s+([ACDF])\b/', $titleUpper, $m)) {
                    foreach ($this->parseGenericTemplateRows($rows, $m[1]) as $rec) {
                        $recordsToInsert[] = $rec;
                    }
                }
            }

            if (! empty($kibBMainItems)) {
                foreach ($kibBMainItems as $rec) {
                    $sig = $this->makeKibBSignature($rec);
                    $rec['details']['klasifikasiKibB'] = $kibBSubClassification[$sig]
                        ?? ($rec['harga_satuan'] >= 1000000 ? 'INTRA' : 'EKSTRA');
                    $recordsToInsert[] = $rec;
                }
            } else {
                foreach ($kibBSubItems as $rec) {
                    $recordsToInsert[] = $rec;
                }
            }
        } else {
            $rows = $spreadsheet->getActiveSheet()->toArray(null, true, false, false);
            $recordsToInsert = $this->parseGenericTemplateRows($rows);
        }

        if (empty($recordsToInsert)) {
            return back()->withErrors([
                'file_excel' => 'Tidak ditemukan baris data aset yang valid di dalam file Excel. Pastikan nama sheet diawali KIB B / KIB E atau sesuai template.',
            ]);
        }

        $importedCount = 0;
        $skippedCount = 0;
        $totalUnitsCreated = 0;
        $userId = $request->user()?->id;

        DB::transaction(function () use ($recordsToInsert, $userId, &$importedCount, &$skippedCount, &$totalUnitsCreated): void {
            foreach ($recordsToInsert as $payload) {
                $alreadyExists = Inventory::query()
                    ->where('kib_type', $payload['kib_type'])
                    ->where('kode_barang', $payload['kode_barang'])
                    ->where('nomor_register', $payload['nomor_register'])
                    ->where('nama_barang', $payload['nama_barang'])
                    ->exists();

                if ($alreadyExists) {
                    $skippedCount++;
                    continue;
                }

                $payload['created_by'] = $userId;
                $item = Inventory::create($payload);
                $createdUnits = $this->syncUnitsSafely($item);
                $importedCount++;
                $totalUnitsCreated += $createdUnits;
            }
        });

        $msg = "Import Excel selesai: {$importedCount} jenis aset baru ({$totalUnitsCreated} unit berkode unik) berhasil masuk.";
        if ($skippedCount > 0) {
            $msg .= " ({$skippedCount} data duplikat dilewati otomatis).";
        }

        return redirect()
            ->route('inventory.index', ['kib' => 'ALL'])
            ->with('success', $msg);
    }

    /**
     * Sinkronisasi unit aset sekaligus memastikan kode_unit selalu unik di tabel inventory_units.
     */
    private function syncUnitsSafely(Inventory $inventory): int
    {
        $targetJumlah = max(1, (int) $inventory->jumlah);
        $existingUnits = $inventory->units()->orderBy('unit_number')->get();
        $existingByNum = $existingUnits->keyBy('unit_number');

        $createdCount = 0;

        for ($num = 1; $num <= $targetJumlah; $num++) {
            $baseKode = sprintf(
                '%s-%s-U%03d',
                trim((string) $inventory->kode_barang),
                str_pad((string) $inventory->nomor_register, 4, '0', STR_PAD_LEFT),
                $num
            );

            $kodeUnit = $baseKode;
            $takenByOther = InventoryUnit::query()
                ->where('kode_unit', $kodeUnit)
                ->where('inventory_id', '!=', $inventory->id)
                ->exists();

            if ($takenByOther) {
                $kodeUnit = "{$baseKode}-INV{$inventory->id}";
            }

            if ($existingByNum->has($num)) {
                $unit = $existingByNum->get($num);
                if ($unit->status_pinjam === 'Tersedia' && $unit->kode_unit !== $kodeUnit) {
                    $stillTaken = InventoryUnit::query()
                        ->where('kode_unit', $kodeUnit)
                        ->where('id', '!=', $unit->id)
                        ->exists();
                    if (! $stillTaken) {
                        $unit->update(['kode_unit' => $kodeUnit]);
                    }
                }
            } else {
                $suffixCounter = 1;
                $candidateKode = $kodeUnit;
                while (InventoryUnit::where('kode_unit', $candidateKode)->exists()) {
                    $candidateKode = "{$baseKode}-INV{$inventory->id}-{$suffixCounter}";
                    $suffixCounter++;
                }

                InventoryUnit::create([
                    'inventory_id' => $inventory->id,
                    'unit_number' => $num,
                    'kode_unit' => $candidateKode,
                    'kondisi' => $inventory->kondisi ?: 'B',
                    'status_pinjam' => 'Tersedia',
                ]);
                $createdCount++;
            }
        }

        // Hapus kelebihan unit yang berstatus Tersedia jika jumlah dikurangi
        $inventory->units()
            ->where('unit_number', '>', $targetJumlah)
            ->where('status_pinjam', 'Tersedia')
            ->delete();

        return $createdCount;
    }

    private function parseOfficialKibESheet(array $rows): array
    {
        $results = [];
        $startRow = 9;

        foreach ($rows as $idx => $row) {
            $colA = mb_strtolower(trim((string) ($row[0] ?? '')));
            if (str_contains($colA, 'nama barang')) {
                $startRow = $idx + 2;
                break;
            }
        }

        $regCounter = 1;
        for ($i = $startRow; $i < count($rows); $i++) {
            $row = $rows[$i];
            $nama = trim((string) ($row[0] ?? ''));
            $kode = trim((string) ($row[1] ?? ''));

            if ($nama === '' && $kode === '') {
                continue;
            }
            $lowerNama = mb_strtolower($nama);
            if (
                str_starts_with($lowerNama, 'jumlah') ||
                str_starts_with($lowerNama, 'mengetahui') ||
                str_starts_with($lowerNama, 'kepala sekolah')
            ) {
                break;
            }
            if ($nama === '') {
                continue;
            }

            $register = trim((string) ($row[2] ?? str_pad((string) $regCounter, 4, '0', STR_PAD_LEFT)));
            $judul = trim((string) ($row[3] ?? $nama));
            $spesifikasi = trim((string) ($row[4] ?? '-'));
            $asalDaerah = trim((string) ($row[5] ?? ''));
            $pencipta = trim((string) ($row[6] ?? ''));
            $bahan = trim((string) ($row[7] ?? ''));
            $jenisHewan = trim((string) ($row[8] ?? ''));
            $ukuran = trim((string) ($row[9] ?? ''));

            $jumlah = max(1, (int) $this->parseNumeric($row[10] ?? 1));
            $tahun = (int) $this->parseNumeric($row[11] ?? date('Y'));
            if ($tahun < 1950 || $tahun > 2100) {
                $tahun = (int) date('Y');
            }
            $asalUsul = trim((string) ($row[12] ?? 'BOS'));
            $hargaSatuan = (int) $this->parseNumeric($row[13] ?? 0);
            $totalHarga = (int) $this->parseNumeric($row[14] ?? ($jumlah * $hargaSatuan));
            if ($totalHarga <= 0 && $hargaSatuan > 0) {
                $totalHarga = $jumlah * $hargaSatuan;
            }
            if ($hargaSatuan <= 0 && $totalHarga > 0) {
                $hargaSatuan = (int) round($totalHarga / $jumlah);
            }

            $nomorSpl = trim((string) ($row[15] ?? '-'));
            $tanggalSpl = $this->parseExcelDate($row[16] ?? null, $tahun);
            $kodeRekening = trim((string) ($row[17] ?? '5.2.05.01.01.0001'));

            $subKategori = 'Buku / Perpustakaan';
            if ($asalDaerah !== '' || $pencipta !== '' || $bahan !== '') {
                $subKategori = 'Kesenian / Kebudayaan';
            } elseif ($jenisHewan !== '') {
                $subKategori = 'Alat Olahraga / Lainnya';
            }

            $results[] = [
                'kib_type' => 'E',
                'kategori_aset' => 'Sarana',
                'kode_barang' => $kode !== '' ? $kode : '1.3.05.01.01.0001.' . str_pad((string) $regCounter, 3, '0', STR_PAD_LEFT),
                'nomor_register' => $register,
                'nama_barang' => $nama,
                'kode_rekening_belanja' => $kodeRekening !== '' ? $kodeRekening : '5.2.05.01.01.0001',
                'tahun_perolehan' => $tahun,
                'masa_aus' => 5,
                'asal_usul' => $asalUsul !== '' ? $asalUsul : 'BOS',
                'jumlah' => $jumlah,
                'satuan' => 'Eksemplar',
                'harga_satuan' => $hargaSatuan,
                'total_harga' => $totalHarga,
                'nomor_spl' => $nomorSpl !== '' ? $nomorSpl : '-',
                'tanggal_spl' => $tanggalSpl,
                'kondisi' => 'B',
                'lokasi' => 'Ruang Perpustakaan SMP Negeri 25 Kota Jambi',
                'details' => [
                    'subKategoriE' => $subKategori,
                    'judulPencipta' => $judul !== '' ? $judul : $nama,
                    'spesifikasi' => $spesifikasi !== '' ? $spesifikasi : '-',
                    'pencipta' => $pencipta,
                    'lokasiSimpan' => 'Ruang Perpustakaan SMP Negeri 25 Kota Jambi',
                    'asalDaerah' => $asalDaerah,
                    'bahan' => $bahan,
                    'ukuran' => $ukuran !== '' ? $ukuran : $jenisHewan,
                ],
                'keterangan' => null,
            ];

            $regCounter++;
        }

        return $results;
    }

    private function parseOfficialKibBSheet(array $rows, ?string $subTag = null): array
    {
        $results = [];
        $startRow = 10;

        foreach ($rows as $idx => $row) {
            if ((string) ($row[0] ?? '') === '1' && (string) ($row[1] ?? '') === '2' && (string) ($row[2] ?? '') === '3') {
                $startRow = $idx + 1;
                break;
            }
        }

        for ($i = $startRow; $i < count($rows); $i++) {
            $row = $rows[$i];
            $colA = trim((string) ($row[0] ?? ''));
            $kode = trim((string) ($row[1] ?? ''));
            $nama = trim((string) ($row[2] ?? ''));

            $lowerA = mb_strtolower($colA);
            if (
                str_starts_with($lowerA, 'jumlah') ||
                str_starts_with($lowerA, 'mengetahui') ||
                str_starts_with($lowerA, 'kepala sekolah')
            ) {
                break;
            }

            if ($nama === '') {
                continue;
            }

            $register = trim((string) ($row[3] ?? '1'));
            $merkType = trim((string) ($row[4] ?? '-'));
            $ukuranCc = trim((string) ($row[5] ?? '-'));
            $bahan = trim((string) ($row[6] ?? '-'));
            $tahun = (int) $this->parseNumeric($row[7] ?? date('Y'));
            if ($tahun < 1950 || $tahun > 2100) {
                $tahun = (int) date('Y');
            }

            $nomorPabrik = trim((string) ($row[8] ?? '-'));
            $nomorRangka = trim((string) ($row[9] ?? '-'));
            $nomorMesin = trim((string) ($row[10] ?? '-'));
            $nomorPolisi = trim((string) ($row[11] ?? '-'));
            $nomorBpkb = trim((string) ($row[12] ?? '-'));

            $asalUsul = trim((string) ($row[13] ?? 'BOS'));
            $jumlah = max(1, (int) $this->parseNumeric($row[14] ?? 1));
            $hargaSatuan = (int) $this->parseNumeric($row[15] ?? 0);
            $totalHarga = (int) $this->parseNumeric($row[16] ?? ($jumlah * $hargaSatuan));
            if ($totalHarga <= 0 && $hargaSatuan > 0) {
                $totalHarga = $jumlah * $hargaSatuan;
            }

            $tanggalSpl = $this->parseExcelDate($row[17] ?? null, $tahun);
            $nomorSpl = trim((string) ($row[18] ?? '-'));
            $kodeRekening = trim((string) ($row[19] ?? '5.2.02.05.01.0005'));

            $klasifikasi = $subTag ?? ($hargaSatuan >= 1000000 ? 'INTRA' : 'EKSTRA');

            $results[] = [
                'kib_type' => 'B',
                'kategori_aset' => 'Sarana',
                'kode_barang' => $kode !== '' ? $kode : '1.3.02.05.01.0001',
                'nomor_register' => $register !== '' ? $register : '1',
                'nama_barang' => $nama,
                'kode_rekening_belanja' => $kodeRekening !== '' ? $kodeRekening : '5.2.02.05.01.0005',
                'tahun_perolehan' => $tahun,
                'masa_aus' => 5,
                'asal_usul' => $asalUsul !== '' ? $asalUsul : 'BOS',
                'jumlah' => $jumlah,
                'satuan' => 'Unit',
                'harga_satuan' => $hargaSatuan,
                'total_harga' => $totalHarga,
                'nomor_spl' => $nomorSpl !== '' ? $nomorSpl : '-',
                'tanggal_spl' => $tanggalSpl,
                'kondisi' => 'B',
                'lokasi' => 'SMP Negeri 25 Kota Jambi',
                'details' => [
                    'merkType' => $merkType !== '' ? $merkType : '-',
                    'ukuranCc' => $ukuranCc !== '' ? $ukuranCc : '-',
                    'bahan' => $bahan !== '' ? $bahan : '-',
                    'ruangPenempatan' => 'SMP Negeri 25 Kota Jambi',
                    'nomorPabrik' => $nomorPabrik !== '' ? $nomorPabrik : '-',
                    'nomorRangka' => $nomorRangka !== '' ? $nomorRangka : '-',
                    'nomorMesin' => $nomorMesin !== '' ? $nomorMesin : '-',
                    'nomorPolisi' => $nomorPolisi !== '' ? $nomorPolisi : '-',
                    'nomorBpkb' => $nomorBpkb !== '' ? $nomorBpkb : '-',
                    'klasifikasiKibB' => $klasifikasi,
                ],
                'keterangan' => 'KIB ' . $klasifikasi,
            ];
        }

        return $results;
    }

    private function makeKibBSignature(array $rec): string
    {
        return mb_strtolower(trim($rec['kode_barang'])) . '|' .
               mb_strtolower(trim($rec['nama_barang'])) . '|' .
               (string) $rec['harga_satuan'] . '|' .
               mb_strtolower(trim($rec['nomor_spl']));
    }

    private function parseGenericTemplateRows(array $rows, ?string $forcedKib = null): array
    {
        $results = [];
        foreach (array_slice($rows, 1) as $row) {
            $kib = $forcedKib ?? strtoupper(trim((string) ($row[0] ?? '')));
            $namaBarang = trim((string) ($row[4] ?? ''));
            if (! in_array($kib, ['A', 'B', 'C', 'D', 'E', 'F'], true) || $namaBarang === '') {
                continue;
            }

            $kategoriRaw = ucfirst(strtolower(trim((string) ($row[1] ?? ''))));
            $kategori = in_array($kategoriRaw, ['Sarana', 'Prasarana'], true)
                ? $kategoriRaw
                : Inventory::defaultKategoriFromKib($kib);

            $tahun = (int) $this->parseNumeric($row[6] ?? date('Y'));
            $jumlah = max(1, (int) $this->parseNumeric($row[9] ?? 1));
            $hargaSatuan = (int) $this->parseNumeric($row[11] ?? 0);
            $lokasi = trim((string) ($row[15] ?? 'SMP Negeri 25 Kota Jambi'));
            $spek = trim((string) ($row[16] ?? '-'));
            $kondisi = strtoupper(trim((string) ($row[14] ?? 'B')));
            if (! in_array($kondisi, ['B', 'KB', 'RB'], true)) {
                $kondisi = 'B';
            }

            $details = match ($kib) {
                'A' => ['letakAlamat' => $lokasi, 'penggunaan' => $spek],
                'B' => [
                    'merkType' => $spek,
                    'ruangPenempatan' => $lokasi,
                    'bahan' => '-',
                    'nomorPabrik' => '-',
                    'klasifikasiKibB' => $hargaSatuan >= 1000000 ? 'INTRA' : 'EKSTRA',
                ],
                'C', 'D', 'F' => ['letakLokasi' => $lokasi, 'konstruksi' => $spek],
                'E' => ['subKategoriE' => 'Buku / Perpustakaan', 'judulPencipta' => $spek, 'lokasiSimpan' => $lokasi],
                default => [],
            };

            $results[] = [
                'kib_type' => $kib,
                'kategori_aset' => $kategori,
                'kode_barang' => trim((string) ($row[2] ?? (Inventory::kibMeta()[$kib]['kode_prefix'] . '.001'))),
                'nomor_register' => trim((string) ($row[3] ?? '0001')),
                'nama_barang' => $namaBarang,
                'kode_rekening_belanja' => trim((string) ($row[5] ?? Inventory::kibMeta()[$kib]['rekening'])),
                'tahun_perolehan' => $tahun,
                'masa_aus' => max(1, (int) $this->parseNumeric($row[7] ?? (Inventory::kibMeta()[$kib]['masa_aus'] ?? 5))),
                'asal_usul' => trim((string) ($row[8] ?? 'BOS')),
                'jumlah' => $jumlah,
                'satuan' => trim((string) ($row[10] ?? Inventory::kibMeta()[$kib]['satuan'])),
                'harga_satuan' => $hargaSatuan,
                'total_harga' => $jumlah * $hargaSatuan,
                'nomor_spl' => trim((string) ($row[12] ?? '-')),
                'tanggal_spl' => $this->parseExcelDate($row[13] ?? null, $tahun),
                'kondisi' => $kondisi,
                'lokasi' => $lokasi,
                'details' => $details,
                'keterangan' => trim((string) ($row[17] ?? '')) ?: null,
            ];
        }
        return $results;
    }

    private function parseNumeric(mixed $val): float
    {
        if (is_int($val) || is_float($val)) {
            return (float) $val;
        }
        $clean = preg_replace('/[^0-9.\-]/', '', str_replace(',', '', (string) $val));
        return is_numeric($clean) ? (float) $clean : 0.0;
    }

    private function parseExcelDate(mixed $val, int $fallbackYear): string
    {
        if ($val instanceof \DateTimeInterface) {
            return $val->format('Y-m-d');
        }
        if (is_numeric($val) && (float) $val > 10000) {
            try {
                return ExcelDate::excelToDateTimeObject((float) $val)->format('Y-m-d');
            } catch (\Throwable) {
                return $fallbackYear . '-01-01';
            }
        }
        $str = trim((string) $val);
        if ($str === '') {
            return $fallbackYear . '-01-01';
        }
        if (preg_match('#^(\d{1,2})/(\d{1,2})/20(\d)$#', $str, $m)) {
            $str = sprintf('202%s-%02d-%02d', $m[3], (int) $m[2], (int) $m[1]);
        }
        $ts = strtotime(str_replace('/', '-', $str));
        return $ts ? date('Y-m-d', $ts) : ($fallbackYear . '-01-01');
    }

    private function validateInventoryRequest(Request $request): array
    {
        $rules = [
            'kib_type' => ['required', Rule::in(['A', 'B', 'C', 'D', 'E', 'F'])],
            'kategori_aset' => ['required', Rule::in(['Sarana', 'Prasarana'])],
            'kode_barang' => ['required', 'string', 'max:60'],
            'nomor_register' => ['required', 'string', 'max:30'],
            'nama_barang' => ['required', 'string', 'max:255'],
            'kode_rekening_belanja' => ['required', 'string', 'max:80'],
            'tahun_perolehan' => ['required', 'integer', 'min:1950', 'max:2100'],
            'masa_aus' => ['required', 'integer', 'min:1', 'max:100'],
            'asal_usul' => ['required', 'string', 'max:120'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'satuan' => ['required', 'string', 'max:40'],
            'harga_satuan' => ['required', 'integer', 'min:0'],
            'nomor_spl' => ['required', 'string', 'max:100'],
            'tanggal_spl' => ['required', 'date'],
            'kondisi' => ['required', Rule::in(['B', 'KB', 'RB'])],
            'keterangan' => ['nullable', 'string'],
            'details' => ['nullable', 'array'],
        ];

        $kib = strtoupper((string) $request->input('kib_type', 'B'));
        $fieldSpecs = Inventory::dynamicFields()[$kib] ?? [];

        foreach ($fieldSpecs as $spec) {
            $key = 'details.' . $spec['key'];
            $fieldRules = $spec['required'] ? ['required'] : ['nullable'];
            if ($spec['type'] === 'number') {
                $fieldRules[] = 'numeric';
                $fieldRules[] = 'min:0';
                if ($spec['key'] === 'persentaseProgres') {
                    $fieldRules[] = 'max:100';
                }
            } elseif ($spec['type'] === 'date') {
                $fieldRules[] = 'date';
            } else {
                $fieldRules[] = 'string';
                $fieldRules[] = 'max:255';
            }
            $rules[$key] = $fieldRules;
        }

        $validated = $request->validate($rules);
        $allowedDetailKeys = array_column($fieldSpecs, 'key');
        $cleanDetails = [];
        foreach ($allowedDetailKeys as $dk) {
            $cleanDetails[$dk] = $validated['details'][$dk] ?? '';
        }

        $jumlah = (int) $validated['jumlah'];
        $hargaSatuan = (int) $validated['harga_satuan'];

        if ($kib === 'B') {
            $cleanDetails['klasifikasiKibB'] = $hargaSatuan >= 1000000 ? 'INTRA' : 'EKSTRA';
        }

        return [
            'kib_type' => $kib,
            'kategori_aset' => $validated['kategori_aset'],
            'kode_barang' => trim($validated['kode_barang']),
            'nomor_register' => trim($validated['nomor_register']),
            'nama_barang' => trim($validated['nama_barang']),
            'kode_rekening_belanja' => trim($validated['kode_rekening_belanja']),
            'tahun_perolehan' => (int) $validated['tahun_perolehan'],
            'masa_aus' => (int) $validated['masa_aus'],
            'asal_usul' => trim($validated['asal_usul']),
            'jumlah' => $jumlah,
            'satuan' => trim($validated['satuan']),
            'harga_satuan' => $hargaSatuan,
            'total_harga' => $jumlah * $hargaSatuan,
            'nomor_spl' => trim($validated['nomor_spl']),
            'tanggal_spl' => $validated['tanggal_spl'],
            'kondisi' => $validated['kondisi'],
            'lokasi' => Inventory::extractLokasi($kib, $cleanDetails),
            'details' => $cleanDetails,
            'keterangan' => $validated['keterangan'] ?? null,
        ];
    }
}