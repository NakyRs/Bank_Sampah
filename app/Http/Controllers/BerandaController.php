<?php

namespace App\Http\Controllers;

use App\Models\{Nasabah, Transaksi};

class BerandaController extends Controller
{
    const TIPS = [
        'Satu botol plastik butuh sekitar 450 tahun untuk terurai di alam.',
        'Mendaur ulang 1 kg kertas bisa menyelamatkan sekitar 17 pohon dewasa.',
        'Kaleng alumunium bisa didaur ulang tanpa batas, hemat 95% energi dibanding membuat baru.',
        'Minyak jelantah bisa diolah jadi biodiesel dan sabun, jangan dibuang ke saluran air.',
        'Cuci dan keringkan sampah plastik sebelum disetor agar harganya lebih tinggi.',
        'Pisahkan sampah organik, anorganik, dan B3 sejak dari rumah.',
    ];

    public function __invoke()
    {
        $setor = Transaksi::where('tipe', 'setor');

        return view('beranda', [
            'kg' => (float) (clone $setor)->sum('kg'),
            'co2' => (float) (clone $setor)->sum('co2'),
            'jumlahSetor' => (clone $setor)->count(),
            'jumlahNasabah' => Nasabah::count(),
            'saldo' => (float) Nasabah::sum('saldo'),
            'ditarik' => (float) Transaksi::where('tipe', 'tarik')->sum('nilai'),
            'perJenis' => (clone $setor)->selectRaw('jenis, SUM(kg) as kg')->groupBy('jenis')->orderByDesc('kg')->get(),
            'terbaru' => Transaksi::latest()->latest('id')->take(5)->get(),
            'tips' => self::TIPS,
        ]);
    }
}
