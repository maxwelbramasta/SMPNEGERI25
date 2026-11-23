<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\SchoolSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $activeTab = strtoupper((string) $request->query('kib', 'A'));
        if (! in_array($activeTab, ['A', 'B', 'C', 'D', 'E', 'F', 'ALL'], true)) {
            $activeTab = 'A';
        }

        $search = trim((string) $request->query('q', ''));
        $kondisi = strtoupper((string) $request->query('kondisi', 'ALL'));
        $tahun = (string) $request->query('tahun', 'ALL');

        $baseQuery = Inventory::query()
            ->globalSearch($search)
            ->when(in_array($kondisi, ['B', 'KB', 'RB'], true), fn ($q) => $q->where('kondisi', $kondisi))
            ->when($tahun !== 'ALL' && is_numeric($tahun), fn ($q) => $q->where('tahun_perolehan', (int) $tahun));

        // Hitung kecocokan per golongan KIB untuk tab badge/counter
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

        // Pemisahan Mutlak KIB pada tab aktif
        $items = (clone $baseQuery)
            ->filterStrictKib($activeTab)
            ->orderByDesc('tahun_perolehan')
            ->orderBy('nomor_register')
            ->get();

        $availableYears = Inventory::query()
            ->filterStrictKib($activeTab)
            ->select('tahun_perolehan')
            ->distinct()
            ->orderByDesc('tahun_perolehan')
            ->pluck('tahun_perolehan');

        $totalNilai = (int) $items->sum('total_harga');
        $totalUnit = (int) $items->sum('jumlah');
        $kondisiBaik = (int) $items->where('kondisi', 'B')->count();

        if ($request->boolean('ajax') || $request->wantsJson()) {
            return response()->json([
                'activeTab' => $activeTab,
                'countsByKib' => $countsByKib,
                'summary' => [
                    'countRecords' => $items->count(),
                    'totalUnits' => $totalUnit,
                    'kondisiBaik' => $kondisiBaik,
                    'totalNilai' => $totalNilai,
                ],
                'htmlTable' => view('inventory.partials.table', [
                    'items' => $items,
                    'activeTab' => $activeTab,
                    'search' => $search,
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
            'kondisi' => $kondisi,
            'tahun' => $tahun,
            'countsByKib' => $countsByKib,
            'availableYears' => $availableYears,
            'totalNilai' => $totalNilai,
            'totalUnit' => $totalUnit,
            'kondisiBaik' => $kondisiBaik,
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
            'item' => new Inventory(['kib_type' => $initialKib, 'kondisi' => 'B', 'jumlah' => 1, 'tahun_perolehan' => (int) date('Y')]),
            'isEdit' => false,
            'kibMeta' => Inventory::kibMeta(),
            'dynamicFields' => Inventory::dynamicFields(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $payload = $this->validateInventoryRequest($request);
        $payload['created_by'] = $request->user()?->id;

        $item = Inventory::create($payload);

        return redirect()
            ->route('inventory.index', ['kib' => $item->kib_type])
            ->with('success', "Data {$item->nama_barang} berhasil ditambahkan ke KIB {$item->kib_type}.");
    }

    public function edit(Inventory $inventory): View
    {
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
        $inventory->update($payload);

        return redirect()
            ->route('inventory.index', ['kib' => $inventory->kib_type])
            ->with('success', "Data {$inventory->nama_barang} pada KIB {$inventory->kib_type} berhasil diperbarui.");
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

    private function validateInventoryRequest(Request $request): array
    {
        $rules = [
            'kib_type' => ['required', Rule::in(['A', 'B', 'C', 'D', 'E', 'F'])],
            'kode_barang' => ['required', 'string', 'max:60'],
            'nomor_register' => ['required', 'string', 'max:30'],
            'nama_barang' => ['required', 'string', 'max:255'],
            'kode_rekening_belanja' => ['required', 'string', 'max:80'],
            'tahun_perolehan' => ['required', 'integer', 'min:1950', 'max:2100'],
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

        return [
            'kib_type' => $kib,
            'kode_barang' => trim($validated['kode_barang']),
            'nomor_register' => trim($validated['nomor_register']),
            'nama_barang' => trim($validated['nama_barang']),
            'kode_rekening_belanja' => trim($validated['kode_rekening_belanja']),
            'tahun_perolehan' => (int) $validated['tahun_perolehan'],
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