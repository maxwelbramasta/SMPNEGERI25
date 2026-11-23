<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query()
            ->orderByRaw("FIELD(role, 'developer', 'kepala_sekolah', 'tu', 'admin', 'guru', 'operator')")
            ->orderBy('name');

        // Sembunyikan akun developer dari daftar jika yang login bukan developer
        if ($request->user()->role !== 'developer') {
            $query->where('role', '!=', 'developer');
        }

        $users = $query->get();

        return view('users.index', [
            'users' => $users,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $currentUser = $request->user();
        $allowedRoles = $currentUser->role === 'developer'
            ? ['developer', 'kepala_sekolah', 'tu', 'guru']
            : ['kepala_sekolah', 'tu', 'guru'];

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', Rule::in($allowedRoles)],
            'nip' => ['nullable', 'string', 'max:50'],
            'jabatan' => ['nullable', 'string', 'max:120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'nip' => $validated['nip'] ?? null,
            'jabatan' => $validated['jabatan'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', "Akun {$validated['name']} berhasil dibuat.");
    }

    /**
     * Menampilkan halaman edit pengguna terpisah.
     */
    public function edit(Request $request, User $user): View|RedirectResponse
    {
        $currentUser = $request->user();

        if ($user->role === 'developer' && $currentUser->role !== 'developer') {
            return redirect()->route('users.index')->withErrors(['user' => 'Akses ditolak: Akun Developer hanya dapat dikelola oleh Developer.']);
        }

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $currentUser = $request->user();

        if ($user->role === 'developer' && $currentUser->role !== 'developer') {
            return back()->withErrors(['user' => 'Akses ditolak: Akun Developer hanya dapat diubah oleh Developer.']);
        }

        $allowedRoles = $currentUser->role === 'developer'
            ? ['developer', 'kepala_sekolah', 'tu', 'guru']
            : ['kepala_sekolah', 'tu', 'guru'];

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['required', Rule::in($allowedRoles)],
            'nip' => ['nullable', 'string', 'max:50'],
            'jabatan' => ['nullable', 'string', 'max:120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'nip' => $validated['nip'] ?? null,
            'jabatan' => $validated['jabatan'] ?? null,
            'is_active' => $user->id === $currentUser->id ? true : $request->boolean('is_active'),
        ];

        if (! empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return redirect()->route('users.index')->with('success', "Data akun {$user->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $currentUser = $request->user();

        if ($user->id === $currentUser->id) {
            return back()->withErrors(['user' => 'Anda tidak dapat menghapus akun yang sedang digunakan.']);
        }

        if ($user->role === 'developer' && $currentUser->role !== 'developer') {
            return back()->withErrors(['user' => 'Akses ditolak: Akun Developer hanya dapat dihapus oleh Developer.']);
        }

        $nama = $user->name;
        $user->delete();

        return back()->with('success', "Akun {$nama} berhasil dihapus.");
    }
}