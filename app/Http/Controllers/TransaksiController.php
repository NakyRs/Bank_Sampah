<?php

namespace App\Http\Controllers;

use App\Models\{JenisSampah, Nasabah, Transaksi};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    private static function rp($n): string
    {
        return 'Rp' . number_format($n, 0, ',', '.');
    }

    public function form()
    {
        return view('transaksi.form', [
            'nasabahs' => Nasabah::orderBy('nama')->get(),
            'jenis' => JenisSampah::orderBy('nama')->get(),
            'minTarik' => config('banksampah.min_tarik'),
        ]);
    }

    public function setor(Request $r)
    {
        $d = $r->validate([
            'nasabah_id' => 'required|exists:nasabahs,id',
            'jenis_id' => 'required|exists:jenis_sampahs,id',
            'kg' => 'required|numeric|gt:0|max:100000',
        ]);

        $n = null; $trx = null;
        DB::transaction(function () use ($d, &$n, &$trx) {
            $n = Nasabah::lockForUpdate()->findOrFail($d['nasabah_id']);
            $j = JenisSampah::findOrFail($d['jenis_id']);
            $nilai = $d['kg'] * $j->harga;
            $n->increment('saldo', $nilai);
            $n->increment('berat', $d['kg']);
            $trx = $n->transaksis()->create([
                'nama' => $n->nama, 'tipe' => 'setor', 'jenis' => $j->nama,
                'kg' => $d['kg'], 'nilai' => $nilai, 'co2' => $d['kg'] * $j->co2,
            ]);
        });

        return back()->with('ok', "Setoran {$d['kg']} kg dari {$n->nama} tersimpan: " . self::rp($trx->nilai))->with('struk', $trx->id);
    }

    public function tarik(Request $r)
    {
        $min = config('banksampah.min_tarik');
        $sisaMin = config('banksampah.saldo_minimum');

        $d = $r->validate([
            'nasabah_id' => 'required|exists:nasabahs,id',
            'nominal' => "required|numeric|gte:$min",
        ], ['nominal.gte' => 'Penarikan minimal ' . self::rp($min)]);

        $gagal = null; $trx = null;
        DB::transaction(function () use ($d, $sisaMin, &$gagal, &$trx) {
            $n = Nasabah::lockForUpdate()->findOrFail($d['nasabah_id']);
            if ($d['nominal'] > $n->saldo) {
                $gagal = "Saldo tidak cukup. Saldo {$n->nama}: " . self::rp($n->saldo);
            } elseif ($n->saldo - $d['nominal'] < $sisaMin) {
                $gagal = 'Saldo harus tersisa minimal ' . self::rp($sisaMin) . '. Maksimal bisa ditarik: ' . self::rp(max(0, $n->saldo - $sisaMin));
            } else {
                $n->decrement('saldo', $d['nominal']);
                $trx = $n->transaksis()->create(['nama' => $n->nama, 'tipe' => 'tarik', 'nilai' => $d['nominal']]);
            }
        });

        return $gagal
            ? back()->withErrors(['nominal' => $gagal])->withInput()
            : back()->with('ok', 'Penarikan ' . self::rp($d['nominal']) . ' berhasil')->with('struk', $trx->id);
    }

    private function tanggal(Request $r, string $k): ?string
    {
        $v = (string) $r->query($k);
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) ? $v : null;
    }

    private function query(Request $r)
    {
        $q = trim((string) $r->query('q'));
        $t = $r->query('tipe');

        return Transaksi::when(in_array($t, ['setor', 'tarik']), fn ($s) => $s->where('tipe', $t))
            ->when($q, fn ($s) => $s->where(fn ($w) => $w->where('nama', 'like', "%$q%")->orWhere('jenis', 'like', "%$q%")))
            ->when($this->tanggal($r, 'dari'), fn ($s, $v) => $s->whereDate('created_at', '>=', $v))
            ->when($this->tanggal($r, 'sampai'), fn ($s, $v) => $s->whereDate('created_at', '<=', $v))
            ->latest()->latest('id');
    }

    public function riwayat(Request $r)
    {
        return view('riwayat', [
            'rows' => $this->query($r)->paginate(25)->withQueryString(),
            'q' => $r->query('q'), 'tipe' => $r->query('tipe'),
            'dari' => $this->tanggal($r, 'dari'), 'sampai' => $this->tanggal($r, 'sampai'),
        ]);
    }

    public function export(Request $r)
    {
        $rows = $this->query($r)->get();

        return response()->streamDownload(function () use ($rows) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF");
            fputcsv($f, ['Tanggal', 'Nasabah', 'Jenis', 'Tipe', 'Berat (kg)', 'Nilai (Rp)']);
            foreach ($rows as $t) {
                fputcsv($f, [$t->created_at->format('Y-m-d'), $t->nama, $t->jenis ?? '-', $t->tipe, $t->kg, round($t->nilai)]);
            }
            fclose($f);
        }, 'riwayat-bank-sampah.csv', ['Content-Type' => 'text/csv']);
    }

    public function struk(Transaksi $transaksi)
    {
        return view('transaksi.struk', ['t' => $transaksi->load('nasabah')]);
    }

    public function destroy(Transaksi $transaksi)
    {
        DB::transaction(function () use ($transaksi) {
            if ($n = Nasabah::lockForUpdate()->find($transaksi->nasabah_id)) {
                if ($transaksi->tipe === 'setor') {
                    $n->saldo -= $transaksi->nilai;
                    $n->berat = max(0, $n->berat - $transaksi->kg);
                } else {
                    $n->saldo += $transaksi->nilai;
                }
                $n->save();
            }
            $transaksi->delete();
        });

        return back()->with('ok', 'Transaksi dihapus, saldo disesuaikan');
    }
}
