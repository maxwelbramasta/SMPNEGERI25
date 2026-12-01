<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\InventoryLoan;
use App\Models\InventoryUnit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class InventoryLoanController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = (string) $request->query('status', 'ALL');

        // Pastikan seluruh inventaris sudah memiliki record unit
        Inventory::doesntHave('units')->get()->each(fn (Inventory $inv) => $inv->syncUnits());

        $allLoans = InventoryLoan::query()
            ->with(['inventory', 'unit', 'creator'])
            ->latest('tanggal_pinjam')
            ->latest('id')
            ->get();

        // Kelompokkan riwayat peminjaman berdasarkan transaksi serempak
        $allGroups = $this->groupLoansIntoBatches($allLoans);

        $activeGroupsCount = $allGroups->where('status', 'Dipinjam')->count();
        $returnedGroupsCount = $allGroups->where('status', 'Dikembalikan')->count();

        $loanGroups = match ($statusFilter) {
            'Dipinjam' => $allGroups->where('status', 'Dipinjam')->values(),
            'Dikembalikan' => $allGroups->where('status', 'Dikembalikan')->values(),
            default => $allGroups->values(),
        };

        // Ambil khusus kategori Sarana (KIB B & E) yang punya unit tersedia & layak pinjam (B / KB)
        $loanableInventories = Inventory::query()
            ->where('kategori_aset', 'Sarana')
            ->whereHas('units', function ($q): void {
                $q->where('status_pinjam', 'Tersedia')
                  ->whereIn('kondisi', ['B', 'KB']);
            })
            ->with(['units' => function ($q): void {
                $q->where('status_pinjam', 'Tersedia')
                  ->whereIn('kondisi', ['B', 'KB'])
                  ->orderBy('unit_number');
            }])
            ->orderBy('kib_type')
            ->orderBy('nama_barang')
            ->get();

        $totalAvailableUnits = $loanableInventories->sum(fn (Inventory $inv) => $inv->units->count());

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
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_peminjam' => ['required', 'string', 'max:150'],
            'jabatan_peminjam' => ['nullable', 'string', 'max:120'],
            'keperluan' => ['nullable', 'string', 'max:255'],
            'tanggal_pinjam' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'selected_units' => ['required', 'array', 'min:1'],
            'selected_units.*.unit_id' => ['required', 'distinct', 'exists:inventory_units,id'],
            'selected_units.*.kondisi_sebelum' => ['required', Rule::in(['B', 'KB', 'RB'])],
        ], [
            'selected_units.required' => 'Pilih minimal 1 jenis barang dan unit yang akan dipinjam.',
            'selected_units.*.unit_id.distinct' => 'Terdapat kode unit yang terpilih lebih dari satu kali.',
        ]);

        $selectedEntries = $validated['selected_units'];
        $unitIds = array_column($selectedEntries, 'unit_id');

        $summaryText = DB::transaction(function () use ($validated, $selectedEntries, $unitIds, $request): string {
            $units = InventoryUnit::with('inventory')
                ->whereIn('id', $unitIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $affectedInventories = [];
            $itemNames = [];

            foreach ($selectedEntries as $entry) {
                $unitId = (int) $entry['unit_id'];
                /** @var InventoryUnit|null $unit */
                $unit = $units->get($unitId);

                if (! $unit || $unit->status_pinjam !== 'Tersedia') {
                    $kode = $unit?->kode_unit ?? "#{$unitId}";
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
                    'tanggal_pinjam' => $validated['tanggal_pinjam'],
                    'kondisi_sebelum' => $entry['kondisi_sebelum'],
                    'status' => 'Dipinjam',
                    'catatan' => $validated['catatan'] ?? null,
                    'created_by' => $request->user()?->id,
                ]);

                $unit->update([
                    'status_pinjam' => 'Dipinjam',
                    'kondisi' => $entry['kondisi_sebelum'],
                ]);

                if ($unit->inventory) {
                    $affectedInventories[$unit->inventory->id] = $unit->inventory;
                    $itemNames[$unit->inventory->id] = $unit->inventory->nama_barang;
                }
            }

            foreach ($affectedInventories as $inventory) {
                $inventory->refreshAggregateKondisi();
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

    public function returnUnit(Request $request, InventoryLoan $loan): RedirectResponse
    {
        if ($loan->status === 'Dikembalikan') {
            return back()->withErrors(['loan' => 'Transaksi peminjaman ini sudah dikembalikan sebelumnya.']);
        }

        $validated = $request->validate([
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:' . $loan->tanggal_pinjam->format('Y-m-d H:i')],
            'default_kondisi_sesudah' => ['nullable', Rule::in(['B', 'KB', 'RB'])],
            'unit_conditions' => ['nullable', 'array'],
            'unit_conditions.*' => ['required', Rule::in(['B', 'KB', 'RB'])],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $unitConditions = $validated['unit_conditions'] ?? [];
        $fallbackKondisi = $validated['default_kondisi_sesudah'] ?? 'B';

        $returnedCount = DB::transaction(function () use ($validated, $loan, $unitConditions, $fallbackKondisi): int {
            // Ambil seluruh unit yang dipinjam serempak dalam transaksi yang sama
            $batchLoans = InventoryLoan::query()
                ->with(['unit', 'inventory'])
                ->where('status', 'Dipinjam')
                ->where('nama_peminjam', $loan->nama_peminjam)
                ->where('tanggal_pinjam', $loan->tanggal_pinjam)
                ->when(
                    $loan->jabatan_peminjam !== null && $loan->jabatan_peminjam !== '',
                    fn ($q) => $q->where('jabatan_peminjam', $loan->jabatan_peminjam),
                    fn ($q) => $q->where(fn ($sub) => $sub->whereNull('jabatan_peminjam')->orWhere('jabatan_peminjam', ''))
                )
                ->when(
                    $loan->keperluan !== null && $loan->keperluan !== '',
                    fn ($q) => $q->where('keperluan', $loan->keperluan),
                    fn ($q) => $q->where(fn ($sub) => $sub->whereNull('keperluan')->orWhere('keperluan', ''))
                )
                ->lockForUpdate()
                ->get();

            if ($batchLoans->isEmpty()) {
                $batchLoans = collect([$loan->load(['unit', 'inventory'])]);
            }

            $affectedInventories = [];

            foreach ($batchLoans as $itemLoan) {
                $kondisiAkhir = $unitConditions[$itemLoan->id] ?? $fallbackKondisi;

                $itemLoan->update([
                    'tanggal_kembali' => $validated['tanggal_kembali'],
                    'kondisi_sesudah' => $kondisiAkhir,
                    'status' => 'Dikembalikan',
                    'catatan' => filled($validated['catatan'] ?? null) ? $validated['catatan'] : $itemLoan->catatan,
                ]);

                if ($itemLoan->unit) {
                    $itemLoan->unit->update([
                        'status_pinjam' => 'Tersedia',
                        'kondisi' => $kondisiAkhir,
                    ]);
                }

                if ($itemLoan->inventory) {
                    $affectedInventories[$itemLoan->inventory->id] = $itemLoan->inventory;
                }
            }

            foreach ($affectedInventories as $inventory) {
                $inventory->refreshAggregateKondisi();
            }

            return $batchLoans->count();
        });

        return redirect()
            ->route('loans.index')
            ->with('success', "Pengembalian serempak {$returnedCount} unit atas nama {$loan->nama_peminjam} berhasil dicatat.");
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
                    $loan->status === 'Dikembalikan' ? ($loan->tanggal_kembali?->format('Y-m-d H:i:s') ?? '') : 'ACTIVE',
                ]);
            })
            ->map(function (Collection $groupLoans): array {
                /** @var InventoryLoan $first */
                $first = $groupLoans->first();

                $sortedLoans = $groupLoans->sortBy(function (InventoryLoan $l): string {
                    return ($l->inventory?->nama_barang ?? '') . '-' . str_pad((string) ($l->unit?->unit_number ?? 0), 6, '0', STR_PAD_LEFT);
                })->values();

                // Rincian dikelompokkan per jenis barang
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
                    'tanggal_kembali' => $first->tanggal_kembali,
                    'status' => $first->status,
                    'catatan' => $first->catatan,
                    'kondisi_sebelum_summary' => $kondisiSebelumSummary,
                    'kondisi_sesudah_summary' => $kondisiSesudahSummary,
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
}