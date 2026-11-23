<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\SchoolSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $selectedKib = strtoupper((string) $request->query('kib', 'A'));
        if (! in_array($selectedKib, ['A', 'B', 'C', 'D', 'E', 'F'], true)) {
            $selectedKib = 'A';
        }

        $dateFrom = $this->sanitizeDate($request->query('date_from'));
        $dateTo = $this->sanitizeDate($request->query('date_to'));

        $items = $this->buildFilteredQuery($selectedKib, $dateFrom, $dateTo)->get();

        return view('reports.index', [
            'selectedKib' => $selectedKib,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'items' => $items,
            'kibMeta' => Inventory::kibMeta(),
            'settings' => SchoolSetting::current(),
            'totalNilai' => (int) $items->sum('total_harga'),
            'totalUnit' => (int) $items->sum('jumlah'),
        ]);
    }

    public function pdf(Request $request, string $kib): Response
    {
        $kibCode = strtoupper($kib);
        if (! in_array($kibCode, ['A', 'B', 'C', 'D', 'E', 'F'], true)) {
            abort(404, 'Golongan KIB tidak valid.');
        }

        $dateFrom = $this->sanitizeDate($request->query('date_from'));
        $dateTo = $this->sanitizeDate($request->query('date_to'));

        // Pemisahan mutlak KIB + filter rentang tanggal perolehan (tanggal_spl) pada dokumen cetak resmi
        $items = $this->buildFilteredQuery($kibCode, $dateFrom, $dateTo)->get();

        $settings = SchoolSetting::current();
        $meta = Inventory::kibMeta()[$kibCode];

        $periodLabel = $this->formatPeriodLabel($dateFrom, $dateTo);

        $pdf = Pdf::loadView('reports.pdf_kib', [
            'kib' => $kibCode,
            'meta' => $meta,
            'items' => $items,
            'settings' => $settings,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'periodLabel' => $periodLabel,
            'totalNilai' => (int) $items->sum('total_harga'),
            'totalUnit' => (int) $items->sum('jumlah'),
            'printedAt' => now()->locale('id')->translatedFormat('d F Y'),
        ])->setPaper('a4', 'landscape');

        $suffixPeriode = ($dateFrom || $dateTo)
            ? '_' . ($dateFrom ? str_replace('-', '', $dateFrom) : 'Awal') . '_sd_' . ($dateTo ? str_replace('-', '', $dateTo) : 'Akhir')
            : '_' . date('Ymd');

        $filename = 'KIB_' . $kibCode . '_SMPN25_Kota_Jambi' . $suffixPeriode . '.pdf';

        if ($request->boolean('stream')) {
            return $pdf->stream($filename);
        }

        return $pdf->download($filename);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_sekolah' => ['required', 'string', 'max:255'],
            'npsn' => ['required', 'string', 'max:30'],
            'kode_lokasi' => ['required', 'string', 'max:60'],
            'alamat_sekolah' => ['required', 'string', 'max:255'],
            'kelurahan' => ['required', 'string', 'max:100'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'kota' => ['required', 'string', 'max:100'],
            'provinsi' => ['required', 'string', 'max:100'],
            'kepala_sekolah_nama' => ['required', 'string', 'max:255'],
            'kepala_sekolah_nip' => ['required', 'string', 'max:60'],
            'pengurus_barang_nama' => ['required', 'string', 'max:255'],
            'pengurus_barang_nip' => ['required', 'string', 'max:60'],
        ]);

        $settings = SchoolSetting::current();
        $settings->update($validated);

        return back()->with('success', 'Identitas sekolah & penandatangan laporan berhasil diperbarui.');
    }

    private function buildFilteredQuery(string $kibCode, ?string $dateFrom, ?string $dateTo)
    {
        $query = Inventory::query()->where('kib_type', $kibCode);

        if ($dateFrom !== null) {
            $query->whereDate('tanggal_spl', '>=', $dateFrom);
        }

        if ($dateTo !== null) {
            $query->whereDate('tanggal_spl', '<=', $dateTo);
        }

        return $query
            ->orderBy('tahun_perolehan')
            ->orderBy('nomor_register');
    }

    private function sanitizeDate(mixed $value): ?string
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', trim($value))->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }

    private function formatPeriodLabel(?string $dateFrom, ?string $dateTo): string
    {
        if (! $dateFrom && ! $dateTo) {
            return 'Semua Periode';
        }

        $fromFormatted = $dateFrom ? Carbon::parse($dateFrom)->locale('id')->translatedFormat('d F Y') : 'Awal';
        $toFormatted = $dateTo ? Carbon::parse($dateTo)->locale('id')->translatedFormat('d F Y') : 'Sekarang';

        return $fromFormatted . ' s.d. ' . $toFormatted;
    }
}