<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index', ['users' => User::orderBy('name')->get()]);
    }

    private function data(Request $r, ?User $user = null): array
    {
        return $r->validate([
            'name' => 'required|string|max:60',
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user?->id)],
            'role' => ['required', Rule::in(['admin', 'petugas'])],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8'],
        ], [
            'email.unique' => 'Email sudah dipakai user lain',
            'password.min' => 'Kata sandi minimal 8 karakter',
            'password.required' => 'Kata sandi wajib diisi untuk user baru',
        ]);
    }

    private function adminTerakhir(User $u): bool
    {
        return $u->isAdmin() && User::where('role', 'admin')->count() <= 1;
    }

    public function store(Request $r)
    {
        User::create($this->data($r));
        return back()->with('ok', 'User ditambahkan');
    }

    public function update(Request $r, User $user)
    {
        $d = $this->data($r, $user);
        if ($d['role'] !== 'admin' && $this->adminTerakhir($user)) {
            return back()->withErrors(['role' => 'Harus ada minimal satu admin'])->withInput();
        }
        if (empty($d['password'])) unset($d['password']);
        $user->update($d);
        return back()->with('ok', 'User disimpan');
    }

    public function destroy(Request $r, User $user)
    {
        if ($user->is($r->user())) return back()->withErrors(['user' => 'Tidak bisa menghapus akun yang sedang dipakai']);
        if ($this->adminTerakhir($user)) return back()->withErrors(['user' => 'Harus ada minimal satu admin']);
        $user->delete();
        return back()->with('ok', 'User dihapus');
    }
}
