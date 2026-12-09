<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryLoan extends Model
{
    protected $fillable = [
        'inventory_id',
        'inventory_unit_id',
        'nama_peminjam',
        'jabatan_peminjam',
        'keperluan',
        'tanggal_pinjam',
        'rencana_kembali',
        'tanggal_kembali',
        'kondisi_sebelum',
        'kondisi_sesudah',
        'status',
        'catatan',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pinjam' => 'datetime',
            'rencana_kembali' => 'datetime',
            'tanggal_kembali' => 'datetime',
        ];
    }

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(InventoryUnit::class, 'inventory_unit_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function labelKondisi(?string $kode): string
    {
        return match ($kode) {
            'B' => 'Baik (B)',
            'KB' => 'Kurang Baik (KB)',
            'RB' => 'Rusak Berat (RB)',
            default => '-',
        };
    }

    /**
     * Hitung keterlambatan murni dalam satuan hari kalender (bukan menit/jam).
     * Mengembalikan 0 jika kembali pada hari yang sama atau sebelum tanggal rencana kembali.
     */
    public function getHariTerlambat(): int
    {
        if (! $this->rencana_kembali) {
            return 0;
        }

        $batasHari = $this->rencana_kembali->copy()->startOfDay();
        $pembandingHari = ($this->status === 'Dikembalikan' && $this->tanggal_kembali)
            ? $this->tanggal_kembali->copy()->startOfDay()
            : now()->startOfDay();

        if ($pembandingHari->lte($batasHari)) {
            return 0;
        }

        return (int) $batasHari->diffInDays($pembandingHari);
    }

    /**
     * Label teks status ketepatan waktu pengembalian untuk tabel & laporan.
     */
    public function statusKetepatanWaktu(): string
    {
        if (! $this->rencana_kembali) {
            return $this->status === 'Dikembalikan' ? 'Tepat Waktu' : 'Belum Ditentukan';
        }

        $hariTelat = $this->getHariTerlambat();

        if ($this->status === 'Dikembalikan') {
            return $hariTelat > 0 ? "Telat {$hariTelat} Hari" : 'Tepat Waktu';
        }

        if ($hariTelat > 0) {
            return "Telat {$hariTelat} Hari (Belum Kembali)";
        }

        if ($this->rencana_kembali->isToday()) {
            return 'Jatuh Tempo Hari Ini';
        }

        return 'Dalam Masa Pinjam';
    }
}