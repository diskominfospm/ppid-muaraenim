<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Opd;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $query = User::with('roles', 'opd');

        if ($request->filled('role')) {
            $query->whereHas('roles', fn($q) => $q->where('name', $request->role));
        }
        if ($request->filled('search')) {
            $query->where('nama_lengkap', 'ilike', "%{$request->search}%");
        }

        $users = $query->latest()->paginate(15)->withQueryString();
        $roles = Role::orderBy('name')->get();

        return view('admin.user.index', compact('users', 'roles'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        $roles = Role::orderBy('name')->get();
        $opds = Opd::where('is_active', true)->orderBy('nama')->get();

        return view('admin.user.create', compact('roles', 'opds'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:10',
            'role' => 'required|exists:roles,name',
            'opd_id' => 'nullable|exists:opds,id',
            'is_active' => 'boolean',
        ]);

        $user = User::create([
            'name' => Str::slug($data['nama_lengkap'], '_'),
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'nama_lengkap' => $data['nama_lengkap'],
            'opd_id' => $data['opd_id'] ?? null,
            'is_active' => $request->boolean('is_active'),
            'force_password_change' => true,
        ]);

        $user->assignRole($data['role']);

        return redirect()->route('admin.user.index')->with('success', 'User berhasil dibuat.');
    }

    public function edit(int $id)
    {
        $this->authorizeAdmin();
        $user = User::with('roles')->findOrFail($id);
        $roles = Role::orderBy('name')->get();
        $opds = Opd::where('is_active', true)->orderBy('nama')->get();

        return view('admin.user.edit', compact('user', 'roles', 'opds'));
    }

    public function update(Request $request, int $id)
    {
        $this->authorizeAdmin();
        $user = User::findOrFail($id);

        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:10',
            'role' => 'required|exists:roles,name',
            'opd_id' => 'nullable|exists:opds,id',
            'is_active' => 'boolean',
        ]);

        $user->update([
            'nama_lengkap' => $data['nama_lengkap'],
            'email' => $data['email'],
            'opd_id' => $data['opd_id'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        if (! empty($data['password'])) {
            $user->update(['password' => Hash::make($data['password'])]);
        }

        $user->syncRoles([$data['role']]);

        return redirect()->route('admin.user.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $this->authorizeAdmin();

        if ($id == auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }

        User::findOrFail($id)->delete();

        return redirect()->route('admin.user.index')->with('success', 'User berhasil dihapus.');
    }

    private function authorizeAdmin(): void
    {
        if (! auth()->user()->hasRole('admin')) {
            abort(403);
        }
    }
}
