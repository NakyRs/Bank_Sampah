<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class BackupService
{
    const TABLES = ['jenis_sampahs', 'nasabahs', 'transaksis']; // urutan aman untuk foreign key
    const KEEP = 14;

    public static function dir(): string
    {
        return storage_path('app/backups');
    }

    public static function make(): string
    {
        File::ensureDirectoryExists(self::dir());
        $data = ['dibuat' => now()->toIso8601String(), 'tabel' => []];
        foreach (self::TABLES as $t) {
            $data['tabel'][$t] = DB::table($t)->orderBy('id')->get()->map(fn ($r) => (array) $r)->all();
        }
        $path = self::dir() . '/backup-' . now()->format('Ymd-His') . '.json';
        file_put_contents($path, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        foreach (array_slice(self::files(), self::KEEP) as $f) {
            @unlink(self::dir() . '/' . $f['nama']);
        }
        return $path;
    }

    /** Daftar cadangan, terbaru dulu. */
    public static function files(): array
    {
        $out = [];
        foreach (glob(self::dir() . '/backup-*.json') ?: [] as $p) {
            $out[] = ['nama' => basename($p), 'ukuran' => filesize($p), 'waktu' => filemtime($p)];
        }
        usort($out, fn ($a, $b) => strcmp($b['nama'], $a['nama']));
        return $out;
    }

    public static function restore(string $path): void
    {
        $d = json_decode(file_get_contents($path), true);
        if (! isset($d['tabel']) || array_diff(self::TABLES, array_keys($d['tabel']))) {
            throw new \RuntimeException('File cadangan tidak valid.');
        }
        DB::transaction(function () use ($d) {
            foreach (array_reverse(self::TABLES) as $t) DB::table($t)->delete();
            foreach (self::TABLES as $t) {
                foreach (array_chunk($d['tabel'][$t], 200) as $chunk) DB::table($t)->insert($chunk);
            }
        });
    }
}
