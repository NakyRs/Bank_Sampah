<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function edit()
    {
        return view('profil.edit');
    }

    public function update(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:60',
            'current_password' => 'required_with:password|nullable|current_password',
            'password' => 'nullable|string|min:8|confirmed',
        ], [
            'current_password.current_password' => 'Kata sandi saat ini salah',
            'current_password.required_with' => 'Isi kata sandi saat ini untuk mengganti kata sandi',
            'password.min' => 'Kata sandi baru minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama',
        ]);

        $r->user()->name = $d['name'];
        if (! empty($d['password'])) $r->user()->password = $d['password'];
        $r->user()->save();

        return back()->with('ok', 'Akun diperbarui');
    }
}
