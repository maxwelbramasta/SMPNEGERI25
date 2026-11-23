@extends('layouts.app')

@section('title', 'Edit Pengguna — SIP SMP Negeri 25 Kota Jambi')
@section('page_title', 'Edit Pengguna')

@section('content')
@php
    $currentRole = old('role', match ($user->role) {
        'admin' => 'tu',
        'operator' => 'guru',
        default => $user->role,
    });
@endphp

<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h2 class="fw-bold mb-1">Edit Pengguna</h2>
        <p class="text-secondary mb-0">Perbarui informasi, NIP, jabatan, atau hak akses untuk akun: <strong>{{ $user->name }}</strong></p>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="{{ route('users.index') }}" class="btn btn-light glass-card rounded-pill px-4 py-2 shadow-sm border">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="glass-card p-4 p-md-5 rounded-4 border-0 shadow-sm">
            @if($user->role === 'developer' && auth()->user()->role !== 'developer')
                <div class="alert alert-warning rounded-4 mb-0">
                    <i class="bi bi-lock-fill me-2"></i> Akun <strong>Developer Sistem</strong> diproteksi dan tidak dapat diubah oleh akun selain Developer.
                </div>
            @else
                <form action="{{ route('users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-secondary">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0 rounded-start-4"><i class="bi bi-person"></i></span>
                            <input type="text" name="name" class="form-control border-start-0 rounded-end-4 py-2 @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                        </div>
                        @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-secondary">Email Kedinasan</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0 rounded-start-4"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control border-start-0 rounded-end-4 py-2 @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                        </div>
                        @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold small text-secondary">NIP</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0 rounded-start-4"><i class="bi bi-card-text"></i></span>
                                <input type="text" name="nip" class="form-control border-start-0 rounded-end-4 py-2 @error('nip') is-invalid @enderror" value="{{ old('nip', $user->nip) }}">
                            </div>
                            @error('nip') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold small text-secondary">Jabatan</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0 rounded-start-4"><i class="bi bi-briefcase"></i></span>
                                <input type="text" name="jabatan" class="form-control border-start-0 rounded-end-4 py-2 @error('jabatan') is-invalid @enderror" value="{{ old('jabatan', $user->jabatan) }}">
                            </div>
                            @error('jabatan') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-secondary">Hak Akses (Role)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0 rounded-start-4"><i class="bi bi-shield-lock"></i></span>
                            <select name="role" class="form-select border-start-0 rounded-end-4 py-2 @error('role') is-invalid @enderror" required>
                                @if(auth()->user()->role === 'developer')
                                    <option value="developer" {{ $currentRole == 'developer' ? 'selected' : '' }}>Developer Sistem</option>
                                @endif
                                <option value="kepala_sekolah" {{ $currentRole == 'kepala_sekolah' ? 'selected' : '' }}>Kepala Sekolah (Pantau &amp; Cetak Laporan)</option>
                                <option value="tu" {{ $currentRole == 'tu' ? 'selected' : '' }}>Tenaga Tata Usaha / TU (Akses Penuh)</option>
                                <option value="guru" {{ $currentRole == 'guru' ? 'selected' : '' }}>Guru Penanggung Jawab Aset (Kelola Barang)</option>
                            </select>
                        </div>
                        @error('role') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input type="hidden" name="is_active" value="0">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold small text-secondary" for="is_active">Akun Aktif</label>
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-bold small text-secondary">Password Baru <span class="text-muted fw-normal">(Opsional)</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0 rounded-start-4"><i class="bi bi-key"></i></span>
                            <input type="password" name="password" class="form-control border-start-0 rounded-end-4 py-2 @error('password') is-invalid @enderror" placeholder="Kosongkan jika tidak ingin mengubah password">
                        </div>
                        @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <hr class="mb-4 opacity-25">
                    
                    <div class="d-flex justify-content-end gap-2">
                        <button type="submit" class="btn btn-primary rounded-pill px-4 py-2">Perbarui Pengguna</button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection