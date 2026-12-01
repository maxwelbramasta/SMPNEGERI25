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
}