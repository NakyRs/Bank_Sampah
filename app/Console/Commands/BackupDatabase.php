<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use Illuminate\Console\Command;

class BackupDatabase extends Command
{
    protected $signature = 'bank-sampah:backup';
    protected $description = 'Simpan cadangan data bank sampah ke storage/app/backups';

    public function handle(): int
    {
        $this->info('Cadangan dibuat: ' . BackupService::make());
        return self::SUCCESS;
    }
}
