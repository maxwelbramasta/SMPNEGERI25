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

    public function canManageUsers(): bool
    {
        return in_array($this->role, ['developer', 'admin'], true);
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            'developer' => 'Developer Sistem',
            'admin' => 'Admin Sekolah',
            default => 'Operator Inventaris',
        };
    }
}