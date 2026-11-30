<?php

namespace App\Http\Controllers;

use App\Models\JenisSampah;
use Illuminate\Http\Request;

class JenisSampahController extends Controller
{
    public function index()
    {
        return view('harga.index', ['items' => JenisSampah::orderBy('nama')->get()]);
    }

    private function data(Request $r): array
    {
        $d = $r->validate(['nama' => 'required|string|max:40', 'harga' => 'required|numeric|min:0', 'co2' => 'nullable|numeric|min:0']);
        $d['co2'] = $d['co2'] ?? 0;
        return $d;
    }

    public function store(Request $r)
    {
        JenisSampah::create($this->data($r));
        return back()->with('ok', 'Harga disimpan');
    }

    public function update(Request $r, JenisSampah $harga)
    {
        $harga->update($this->data($r));
        return back()->with('ok', 'Harga disimpan');
    }

    public function destroy(JenisSampah $harga)
    {
        $harga->delete(); // riwayat lama tetap tersimpan
        return back()->with('ok', 'Jenis sampah dihapus');
    }
}
