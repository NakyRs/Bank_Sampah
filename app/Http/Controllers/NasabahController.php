<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NasabahController extends Controller
{
    public function index(Request $r)
    {
        $q = trim((string) $r->query('q'));
        $nasabahs = Nasabah::when($q, fn ($s) => $s->where(fn ($w) => $w->where('nama', 'like', "%$q%")->orWhere('hp', 'like', "%$q%")))
            ->orderBy('nama')->get();

        return view('nasabah.index', compact('nasabahs', 'q'));
    }

    private function data(Request $r, ?Nasabah $n = null): array
    {
        return $r->validate([
            'nama' => 'required|string|max:60',
            'hp' => ['nullable', 'string', 'max:16', 'regex:/^[0-9+\-\s]+$/', Rule::unique('nasabahs', 'hp')->ignore($n?->id)],
            'alamat' => 'nullable|string|max:100',
        ], [
            'hp.unique' => 'Nomor HP sudah terdaftar pada nasabah lain',
            'hp.regex' => 'Nomor HP hanya boleh berisi angka, spasi, + dan -',
        ]);
    }

    public function store(Request $r)
    {
        Nasabah::create($this->data($r));
        return back()->with('ok', 'Data nasabah disimpan');
    }

    public function update(Request $r, Nasabah $nasabah)
    {
        $nasabah->update($this->data($r, $nasabah));
        $nasabah->transaksis()->update(['nama' => $nasabah->nama]);
        return back()->with('ok', 'Data nasabah disimpan');
    }

    public function destroy(Nasabah $nasabah)
    {
        $nasabah->delete(); // riwayat tetap ada (nasabah_id jadi null)
        return back()->with('ok', 'Nasabah dihapus');
    }
}
