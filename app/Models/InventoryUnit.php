<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class InventoryUnit extends Model
{
    protected $fillable = [
        'inventory_id',
        'unit_number',
        'kode_unit',
        'kondisi',
        'status_pinjam',
        'catatan_unit',
    ];

    protected function casts(): array
    {
        return [
            'unit_number' => 'integer',
        ];
    }

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(InventoryLoan::class);
    }

    public function activeLoan(): HasOne
    {
        return $this->hasOne(InventoryLoan::class)->where('status', 'Dipinjam')->latestOfMany();
    }

    public function kondisiLabel(): string
    {
        return match ($this->kondisi) {
            'B' => 'Baik (B)',
            'KB' => 'Kurang Baik (KB)',
            'RB' => 'Rusak Berat (RB)',
            default => $this->kondisi,
        };
    }
}