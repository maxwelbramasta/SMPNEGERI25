@extends('layouts.app')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h2 class="fw-bold mb-1">Tambah Pengguna Baru</h2>
        <p class="text-secondary mb-0">Buat akun untuk Developer, Kepala Sekolah, atau Guru / Tata Usaha</p>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="{{ route('users.index') }}" class="btn btn-light glass-card rounded-pill px-4 py-2 shadow-sm border">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="glass-card p-4 p-md-5 rounded-4 border-0">
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label class="form-label fw-bold small text-secondary">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0 rounded-start-4"><i class="bi bi-person"></i></span>
                        <input type="text" name="name" class="form-control border-start-0 rounded-end-4 py-2 @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                    </div>
                    @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small text-secondary">Email Kedinasan</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0 rounded-start-4"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control border-start-0 rounded-end-4 py-2 @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="nama@smpn25jambi.sch.id" required>
                    </div>
                    @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small text-secondary">Hak Akses (Role)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0 rounded-start-4"><i class="bi bi-shield-lock"></i></span>
                        <select name="role" class="form-select border-start-0 rounded-end-4 py-2 @error('role') is-invalid @enderror" required>
                            <option value="" disabled selected>-- Pilih Hak Akses --</option>
                            <option value="developer" {{ old('role') == 'developer' ? 'selected' : '' }}>Developer</option>
                            <option value="kepala_sekolah" {{ old('role') == 'kepala_sekolah' ? 'selected' : '' }}>Kepala Sekolah</option>
                            <option value="guru_tu" {{ old('role') == 'guru_tu' ? 'selected' : '' }}>Guru Penanggung Jawab / TU</option>
                        </select>
                    </div>
                    @error('role') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mb-5">
                    <label class="form-label fw-bold small text-secondary">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0 rounded-start-4"><i class="bi bi-key"></i></span>
                        <input type="password" name="password" class="form-control border-start-0 rounded-end-4 py-2 @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter" required>
                    </div>
                    @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <hr class="mb-4 opacity-25">
                
                <div