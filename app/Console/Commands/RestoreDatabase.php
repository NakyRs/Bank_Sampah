<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use Illuminate\Console\Command;

class RestoreDatabase extends Command
{
    protected $signature = 'bank-sampah:restore {file : Nama file di storage/app/backups, mis. backup-20260101-010000.json}';
    protected $description = 'Pulihkan data dari file cadangan (data saat ini akan diganti)';

    public function handle(): int
    {
        $path = BackupService::dir() . '/' . basename($this->argument('file'));
        if (! is_file($path)) return $this->fail('File tidak ditemukan: ' . $path);
        if (! $this->confirm('Semua data nasabah, harga, dan transaksi akan diganti. Lanjutkan?')) return self::FAILURE;

        BackupService::restore($path);
        $this->info('Data berhasil dipulihkan.');
        return self::SUCCESS;
    }
}
