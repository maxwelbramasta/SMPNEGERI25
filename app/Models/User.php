<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nip',
        'jabatan',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Hak akses penuh pengelolaan user & identitas sekolah (Tenaga TU / Admin / Developer).
     */
    public function canManageUsers(): bool
    {
        return in_array($this->role, ['developer', 'admin', 'tu'], true);
    }

    /**
     * Hak akses tambah & ubah data inventaris (Tenaga TU & Guru Penanggung Jawab Aset).
     */
    public function canEditInventory(): bool
    {
        return in_array($this->role, ['developer', 'admin', 'tu', 'guru'], true);
    }

    /**
     * Hak akses hapus permanen data inventaris (Khusus Tenaga TU / Admin / Developer).
     */
    public function canDeleteInventory(): bool
    {
        return in_array($this->role, ['developer', 'admin', 'tu'], true);
    }

    /**
     * Mengecek apakah user adalah Kepala Sekolah (mode pantau & cetak laporan).
     */
    public function isKepalaSekolah(): bool
    {
        return $this->role === 'kepala_sekolah';
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            'developer' => 'Developer Sistem',
            'kepala_sekolah' => 'Kepala Sekolah',
            'tu', 'admin' => 'Tenaga Tata Usaha (TU)',
            'guru' => 'Guru Penanggung Jawab Aset',
            default => 'Guru Penanggung Jawab Aset',
        };
    }
}