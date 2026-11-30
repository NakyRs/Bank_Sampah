<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Nasabah extends Model
{
    protected $guarded = [];
    protected $casts = ['saldo' => 'float', 'berat' => 'float'];

    // [nama, batas minimal kg, kelas badge]
    const LEVELS = [['Tunas', 0, ''], ['Pohon Muda', 20, 's'], ['Penjaga Hutan', 100, 'g']];

    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }

    public function level(): array
    {
        $cur = self::LEVELS[0];
        $next = null;
        foreach (self::LEVELS as $l) {
            if ($this->berat >= $l[1]) $cur = $l;
            elseif (! $next) $next = $l;
        }
        return [
            'nama' => $cur[0],
            'kelas' => $cur[2],
            'next' => $next[0] ?? null,
            'sisa' => $next ? $next[1] - $this->berat : 0,
            'pct' => $next ? min(100, ($this->berat - $cur[1]) / ($next[1] - $cur[1]) * 100) : 100,
        ];
    }
}
