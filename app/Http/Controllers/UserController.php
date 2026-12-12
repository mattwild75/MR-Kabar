<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('roles')->orderBy('username');

        // Admin biasa tidak melihat akun super-admin sama sekali di daftar —
        // super-admin dianggap identitas sensitif (pemegang kendali akses
        // tertinggi), konsisten dengan pembatasan edit/hapus/reset password
        // yang sudah ada di bawah. Super-admin sendiri tetap melihat semua.
        if (! $request->user()->hasRole('super-admin')) {
            $query->whereDoesntHave('roles', fn ($q) => $q->where('name', 'super-admin'));
        }

        // Pencarian nama / username / email — daftar sudah puluhan akun,
        // menggulir untuk mencari satu orang tidak lagi wajar.
        $cari = trim((string) $request->query('q', ''));
        if ($cari !== '') {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$cari}%")
                ->orWhere('username', 'like', "%{$cari}%")
                ->orWhere('email', 'like', "%{$cari}%"));
        }

        $users = $query->paginate(25)->withQueryString();

        return Inertia::render('users/Index', [
            'users' => $users,
            'q' => $cari,
        ]);
    }

    public function create()
    {
        $this->authorize('manageUsers');

        $roles = Role::all();

        return Inertia::render('users/Form', [
            'roles' => $roles,
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('manageUsers');

        // Hanya super-admin yang boleh membuat user ber-role super-admin,
        // supaya admin biasa tidak bisa mengangkat privilege lewat form.
        $forbiddenRoles = $request->user()->hasRole('super-admin') ? [] : ['super-admin'];

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::defaults()],
            'role' => ['required', Rule::exists('roles', 'name'), Rule::notIn($forbiddenRoles)],
        ], [
            'username.unique' => 'Username ini sudah dipakai, termasuk oleh akun di menu Data Terhapus. Bila yang dimaksud akun lama, pulihkan dari sana.',
            'email.unique' => 'Email ini sudah dipakai, termasuk oleh akun di menu Data Terhapus. Bila yang dimaksud akun lama, pulihkan dari sana.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'] ?? null,
            'password' => Hash::make($validated['password']),
        ]);

        $user->assignRole($validated['role']);

        return redirect()->route('users.index')->with('success', 'User berhasil dibuat.');
    }

    public function edit(Request $request, User $user)
    {
        $this->authorize('manageUsers');

        if (! $request->user()->hasRole('super-admin') && $user->hasRole('super-admin')) {
            abort(403, 'Anda tidak dapat mengubah user super-admin.');
        }

        $roles = Role::all();

        return Inertia::render('users/Form', [
            'user' => $user->only(['id', 'name', 'username', 'email']),
            'roles' => $roles,
            'currentRole' => $user->roles->pluck('name')->first(), // satu role saja
        ]);
    }

    public function update(Request $request, User $user)
    {
        $this->authorize('manageUsers');

        $requester = $request->user();

        // Admin biasa tidak boleh menjadikan user (termasuk dirinya) sebagai
        // super-admin, dan tidak boleh mengubah user yang sudah super-admin.
        if (! $requester->hasRole('super-admin') && $user->hasRole('super-admin')) {
            abort(403, 'Anda tidak dapat mengubah user super-admin.');
        }
        $forbiddenRoles = $requester->hasRole('super-admin') ? [] : ['super-admin'];

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', Password::defaults()],
            'role' => ['required', Rule::exists('roles', 'name'), Rule::notIn($forbiddenRoles)],
        ], [
            'username.unique' => 'Username ini sudah dipakai, termasuk oleh akun di menu Data Terhapus. Bila yang dimaksud akun lama, pulihkan dari sana.',
            'email.unique' => 'Email ini sudah dipakai, termasuk oleh akun di menu Data Terhapus. Bila yang dimaksud akun lama, pulihkan dari sana.',
        ]);

        $user->update([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'] ?? null,
            'password' => $validated['password']
                ? Hash::make($validated['password'])
                : $user->password,
        ]);

        $user->syncRoles([$validated['role']]);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        $this->authorize('manageUsers');

        $requester = $request->user();

        if ($requester->id === $user->id) {
            abort(403, 'Anda tidak dapat menghapus akun sendiri.');
        }

        if ($user->hasRole('super-admin') && ! $requester->hasRole('super-admin')) {
            abort(403, 'Anda tidak dapat menghapus super-admin.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User dipindahkan ke Data Terhapus. Akun itu tidak bisa masuk lagi sampai dipulihkan.');
    }

    public function resetPassword(Request $request, User $user)
    {
        $this->authorize('manageUsers');

        if (! $request->user()->hasRole('super-admin') && $user->hasRole('super-admin')) {
            abort(403, 'Anda tidak dapat mereset password super-admin.');
        }

        $tempPassword = Str::random(12);
        $user->update([
            'password' => Hash::make($tempPassword),
        ]);

        return redirect()->back()->with('success', "Password berhasil direset ke: {$tempPassword}");
    }
}
