<?php

use App\Http\Controllers\{AuthController, BackupController, BerandaController, JenisSampahController, NasabahController, PeringkatController, ProfilController, TransaksiController, UserController};
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Semua user (admin & petugas)
    Route::get('/', BerandaController::class)->name('beranda');
    Route::get('/setor-tarik', [TransaksiController::class, 'form'])->name('transaksi.form');
    Route::post('/setor', [TransaksiController::class, 'setor'])->name('transaksi.setor');
    Route::post('/tarik', [TransaksiController::class, 'tarik'])->name('transaksi.tarik');
    Route::get('/riwayat', [TransaksiController::class, 'riwayat'])->name('riwayat');
    Route::get('/riwayat/export', [TransaksiController::class, 'export'])->name('riwayat.export');
    Route::get('/riwayat/{transaksi}/struk', [TransaksiController::class, 'struk'])->name('transaksi.struk');
    Route::resource('nasabah', NasabahController::class)->only(['index', 'store', 'update']);
    Route::resource('harga', JenisSampahController::class)->only(['index']);
    Route::get('/peringkat', PeringkatController::class)->name('peringkat');
    Route::get('/akun', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/akun', [ProfilController::class, 'update'])->name('profil.update');

    // Khusus admin
    Route::middleware(AdminOnly::class)->group(function () {
        Route::delete('/riwayat/{transaksi}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');
        Route::resource('nasabah', NasabahController::class)->only(['destroy']);
        Route::resource('harga', JenisSampahController::class)->only(['store', 'update', 'destroy']);
        Route::resource('pengguna', UserController::class)->parameters(['pengguna' => 'user'])->names('users')->only(['index', 'store', 'update', 'destroy']);
        Route::get('/cadangan', [BackupController::class, 'index'])->name('backup.index');
        Route::post('/cadangan', [BackupController::class, 'store'])->name('backup.store');
        Route::get('/cadangan/{file}', [BackupController::class, 'download'])->name('backup.download');
    });
});
