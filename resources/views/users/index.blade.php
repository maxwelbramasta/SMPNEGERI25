@extends('layouts.app')

@section('title', 'Manajemen User — SIP SMP Negeri 25 Kota Jambi')
@section('page_title', 'Manajemen User & Hak Akses')

@section('content')
<div class="d-flex flex-column gap-4">
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
        <div>
            <h1 class="h4 fw-bold mb-1">Manajemen Akun &amp; Hak Akses Pengguna</h1>
            <p class="small mb-0" style="color: var(--ios-muted);">
                Kelola akun Kepala Sekolah, Tenaga Tata Usaha (TU), dan Guru Penanggung Jawab Aset SMP Negeri 25 Kota Jambi.
            </p>
        </div>
        <button type="button" class="btn btn-apple-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
            <i class="bi bi-person-plus me-1"></i> Tambah User Baru
        </button>
    </div>

    {{-- KONTAINER TABEL --}}
    <div class="ios-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead style="background-color: var(--ios-surface-alt);">
                    <tr class="text-uppercase" style="font-size: 11px; color: var(--ios-muted);">
                        <th class="py-3 px-3">Nama &amp; Email</th>
                        <th class="py-3 px-3">NIP &amp; Jabatan</th>
                        <th class="py-3 px-3">Hak Akses (Role)</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                        @php
                            $normalizedRole = match ($u->role) {
                                'admin' => 'tu',
                                'operator' => 'guru',
                                default => $u->role,
                            };
                            $isProtectedDeveloper = ($u->role === 'developer' && auth()->user()->role !== 'developer');
                        @endphp
                        <tr>
                            <td class="px-3">
                                <div class="fw-semibold">{{ $u->name }}</div>
                                <div style="font-size: 11px; color: var(--ios-muted);">{{ $u->email }}</div>
                            </td>
                            <td class="px-3">
                                <div class="font-mono-tabular">{{ $u->nip ?: '-' }}</div>
                                <div style="font-size: 11px; color: var(--ios-muted);">{{ $u->jabatan ?: '-' }}</div>
                            </td>
                            <td class="px-3 fw-semibold">{{ $u->roleLabel() }}</td>
                            <td class="px-3 fw-semibold {{ $u->is_active ? 'text-success' : 'text-danger' }}">
                                {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                            </td>
                            <td class="px-3 text-end text-nowrap">
                                @if($isProtectedDeveloper)
                                    <span class="badge rounded-pill text-bg-secondary fw-normal px-2 py-1">
                                        <i class="bi bi-lock-fill me-1"></i> Terproteksi
                                    </span>
                                @else
                                    {{-- Tombol Edit Modal --}}
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary rounded-3 edit-btn"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editUserModal"
                                        data-id="{{ $u->id }}"
                                        data-name="{{ $u->name }}"
                                        data-email="{{ $u->email }}"
                                        data-nip="{{ $u->nip }}"
                                        data-jabatan="{{ $u->jabatan }}"
                                        data-role="{{ $normalizedRole }}"
                                        data-is_active="{{ $u->is_active ? '1' : '0' }}"
                                        data-update-url="{{ route('users.update', $u) }}"
                                        aria-label="Edit {{ $u->name }}"
                                    >
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    {{-- Tombol Hapus Modal --}}
                                    @if($u->id !== auth()->id())
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-danger rounded-3 delete-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteUserModal"
                                            data-name="{{ $u->name }}"
                                            data-delete-url="{{ route('users.destroy', $u) }}"
                                            aria-label="Hapus {{ $u->name }}"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL EDIT USER --}}
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="editUserForm" class="modal-content rounded-4 border-0 shadow-lg">
            @csrf
            @method('PUT')
            <div class="modal-header border-0 pb-0 justify-content-center position-relative">
                <h5 class="modal-title h6 fw-bold" id="editModalTitle">Edit Akun Pengguna</h5>
                <button type="button" class="btn-close position-absolute end-0 me-3" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body d-flex flex-column gap-3 py-3">
                <div>
                    <label class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text" name="name" id="edit-name" required class="form-control rounded-3">
                </div>
                <div>
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" id="edit-email" required class="form-control rounded-3">
                </div>
                <div>
                    <label class="form-label small fw-semibold">Password Baru (Kosongkan jika tetap)</label>
                    <input type="password" name="password" class="form-control rounded-3" placeholder="Minimal 6 karakter">
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">NIP</label>
                        <input type="text" name="nip" id="edit-nip" class="form-control rounded-3">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Jabatan</label>
                        <input type="text" name="jabatan" id="edit-jabatan" class="form-control rounded-3">
                    </div>
                </div>
                <div>
                    <label class="form-label small fw-semibold">Hak Akses (Role)</label>
                    <select name="role" id="edit-role" class="form-select rounded-3">
                        @if(auth()->user()->role === 'developer')
                            <option value="developer">Developer Sistem</option>
                        @endif
                        <option value="kepala_sekolah">Kepala Sekolah (Pantau &amp; Cetak Laporan)</option>
                        <option value="tu">Tenaga Tata Usaha / TU (Akses Penuh)</option>
                        <option value="guru">Guru Penanggung Jawab Aset (Kelola Barang)</option>
                    </select>
                </div>
                <div class="form-check">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="edit-is_active">
                    <label class="form-check-label small" for="edit-is_active">Akun Aktif</label>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-apple-primary rounded-pill px-4">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL KONFIRMASI HAPUS USER --}}
<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <form method="POST" id="deleteUserForm" class="modal-content rounded-4 border-0 shadow-lg p-3">
            @csrf
            @method('DELETE')
            <div class="text-center py-2">
                <div class="mb-3 text-danger">
                    <i class="bi bi-exclamation-circle fs-1"></i>
                </div>
                <h5 class="fw-bold mb-1 h6">Hapus Akun Pengguna?</h5>
                <p class="small text-muted mb-4 px-2" id="deleteModalMessage" style="font-size: 12px;">
                    Apakah Anda yakin ingin menghapus akun ini? Tindakan ini tidak dapat dibatalkan.
                </p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-danger rounded-pill px-4">Ya, Hapus</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah User -->
<div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('users.store') }}" class="modal-content rounded-4 border-0 shadow-lg">
            @csrf
            <div class="modal-header border-0 pb-0 justify-content-center position-relative">
                <h5 class="modal-title h6 fw-bold">Tambah User Baru</h5>
                <button type="button" class="btn-close position-absolute end-0 me-3" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body d-flex flex-column gap-3 py-3">
                <div>
                    <label class="form-label small fw-semibold">Nama Lengkap *</label>
                    <input type="text" name="name" required class="form-control rounded-3">
                </div>
                <div>
                    <label class="form-label small fw-semibold">Email *</label>
                    <input type="email" name="email" required class="form-control rounded-3">
                </div>
                <div>
                    <label class="form-label small fw-semibold">Kata Sandi *</label>
                    <input type="password" name="password" required minlength="6" class="form-control rounded-3">
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">NIP</label>
                        <input type="text" name="nip" class="form-control rounded-3">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Jabatan</label>
                        <input type="text" name="jabatan" class="form-control rounded-3">
                    </div>
                </div>
                <div>
                    <label class="form-label small fw-semibold">Hak Akses (Role) *</label>
                    <select name="role" class="form-select rounded-3">
                        @if(auth()->user()->role === 'developer')
                            <option value="developer">Developer Sistem</option>
                        @endif
                        <option value="kepala_sekolah">Kepala Sekolah (Pantau &amp; Cetak Laporan)</option>
                        <option value="tu">Tenaga Tata Usaha / TU (Akses Penuh)</option>
                        <option value="guru" selected>Guru Penanggung Jawab Aset (Kelola Barang)</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-apple-primary rounded-pill px-4">Buat Akun</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Script untuk Modal Edit
        const editModal = document.getElementById('editUserModal');
        if (editModal) {
            editModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                
                const name = button.getAttribute('data-name');
                const email = button.getAttribute('data-email');
                const nip = button.getAttribute('data-nip');
                const jabatan = button.getAttribute('data-jabatan');
                const role = button.getAttribute('data-role');
                const isActive = button.getAttribute('data-is_active') === '1';
                const updateUrl = button.getAttribute('data-update-url');

                const form = document.getElementById('editUserForm');
                form.action = updateUrl;

                document.getElementById('editModalTitle').textContent = 'Edit Akun: ' + name;
                document.getElementById('edit-name').value = name;
                document.getElementById('edit-email').value = email;
                document.getElementById('edit-nip').value = (nip && nip !== 'null') ? nip : '';
                document.getElementById('edit-jabatan').value = (jabatan && jabatan !== 'null') ? jabatan : '';
                document.getElementById('edit-role').value = role;
                document.getElementById('edit-is_active').checked = isActive;
            });
        }

        // Script untuk Modal Konfirmasi Hapus
        const deleteModal = document.getElementById('deleteUserModal');
        if (deleteModal) {
            deleteModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const name = button.getAttribute('data-name');
                const deleteUrl = button.getAttribute('data-delete-url');

                const form = document.getElementById('deleteUserForm');
                form.action = deleteUrl;

                document.getElementById('deleteModalMessage').innerHTML = 
                    `Apakah Anda yakin ingin menghapus akun <strong>"${name}"</strong> secara permanen dari sistem?`;
            });
        }
    });
</script>
@endpush
@endsection