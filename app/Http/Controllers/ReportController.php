<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\SchoolSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $selectedKib = strtoupper((string) $request->query('kib', 'A'));
        if (! in_array($selectedKib, ['A', 'B', 'C', 'D', 'E', 'F'], true)) {
            $selectedKib = 'A';
        }

        $items = Inventory::query()
            ->where('kib_type', $selectedKib)
            ->orderBy('tahun_perolehan')
            ->orderBy('nomor_register')
            ->get();

        return view('reports.index', [
            'selectedKib' => $selectedKib,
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

        // Pemisahan mutlak KIB pada dokumen cetak resmi
        $items = Inventory::query()
            ->where('kib_type', $kibCode)
            ->orderBy('tahun_perolehan')
            ->orderBy('nomor_register')
            ->get();

        $settings = SchoolSetting::current();
        $meta = Inventory::kibMeta()[$kibCode];

        $pdf = Pdf::loadView('reports.pdf_kib', [
            'kib' => $kibCode,
            'meta' => $meta,
            'items' => $items,
            'settings' => $settings,
            'totalNilai' => (int) $items->sum('total_harga'),
            'totalUnit' => (int) $items->sum('jumlah'),
            'printedAt' => now()->locale('id')->translatedFormat('d F Y'),
        ])->setPaper('a4', 'landscape');

        $filename = 'KIB_' . $kibCode . '_SMPN25_Kota_Jambi_' . date('Ymd') . '.pdf';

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
}