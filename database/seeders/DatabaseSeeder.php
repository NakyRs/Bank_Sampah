<?php

namespace Database\Seeders;

use App\Models\{JenisSampah, Nasabah, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin awal. GANTI kata sandi setelah login pertama.
        User::updateOrCreate(
            ['email' => 'admin@banksampah.test'],
            ['name' => 'Admin', 'role' => 'admin', 'password' => 'password']
        );

        $harga = collect([
            ['Plastik PET', 3500, 1.5], ['Plastik campur', 1500, 1.2], ['Kardus', 2000, 1], ['Kertas HVS', 2500, 1.3],
            ['Botol kaca', 800, .3], ['Kaleng alumunium', 9000, 9], ['Besi dan logam', 3000, 1.8], ['Minyak jelantah', 5000, 2.5],
        ])->map(fn ($x) => JenisSampah::create(['nama' => $x[0], 'harga' => $x[1], 'co2' => $x[2]]));

        $nasabah = collect([
            ['Siti Aminah', '081234567801', 'RT 03 / RW 02'],
            ['Budi Santoso', '081234567802', 'RT 01 / RW 04'],
            ['Dewi Lestari', '081234567803', 'RT 05 / RW 02'],
        ])->map(fn ($x) => Nasabah::create(['nama' => $x[0], 'hp' => $x[1], 'alamat' => $x[2]]));

        // [nasabah, jenis, kg, hari lalu]
        foreach ([[0, 0, 12.5, 9], [0, 2, 30, 7], [1, 5, 2.2, 6], [1, 1, 8, 4], [2, 3, 15, 3], [2, 7, 4, 2], [0, 4, 6, 1]] as [$ni, $hi, $kg, $ago]) {
            $n = $nasabah[$ni]; $j = $harga[$hi]; $nilai = $kg * $j->harga;
            $n->increment('saldo', $nilai);
            $n->increment('berat', $kg);
            $n->transaksis()->create([
                'nama' => $n->nama, 'tipe' => 'setor', 'jenis' => $j->nama, 'kg' => $kg, 'nilai' => $nilai,
                'co2' => $kg * $j->co2, 'created_at' => now()->subDays($ago), 'updated_at' => now()->subDays($ago),
            ]);
        }

        $b = $nasabah[0];
        $b->decrement('saldo', 50000);
        $b->transaksis()->create(['nama' => $b->nama, 'tipe' => 'tarik', 'nilai' => 50000, 'created_at' => now()->subDay()]);
    }
}
