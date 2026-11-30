<?php

use Illuminate\Support\Facades\Schedule;

// Cadangan otomatis tiap hari pukul 01:00 (butuh cron: php artisan schedule:run tiap menit)
Schedule::command('bank-sampah:backup')->dailyAt('01:00');
