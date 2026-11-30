# Bank Sampah Digital — Laravel

Konversi dari `index.html` (localStorage) menjadi aplikasi Laravel 11 dengan database (MySQL/SQLite), Blade, dan Eloquent.
File di folder ini adalah **overlay**: salin ke proyek Laravel baru.

## Cara pasang
```bash
composer create-project laravel/laravel bank-sampah
# salin isi zip ini ke dalam folder bank-sampah (timpa file yang sama, termasuk AppServiceProvider)
cd bank-sampah
```
Di `.env`:
```
APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta
```
(Opsional: DB_CONNECTION=mysql lalu isi DB_DATABASE dst; default SQLite sudah jalan.)
```bash
php artisan migrate --seed
php artisan serve
```
Buka http://127.0.0.1:8000

## Pemetaan
| Versi HTML | Laravel |
|---|---|
| `db.harga / nasabah / trx` | tabel `jenis_sampahs`, `nasabahs`, `transaksis` |
| fungsi `doSetor` / `doTarik` / `delT` | `TransaksiController` (pakai DB transaction + row lock) |
| halaman (section) | route + Blade view |
| `demo()` | `DatabaseSeeder` (`php artisan migrate:fresh --seed` = reset data contoh) |
| ekspor CSV | `TransaksiController@export` |
| cadangan / pulihkan JSON | dihapus, diganti backup database |

## Login
Semua halaman dilindungi login (tabel `users` bawaan Laravel).
Akun awal dari seeder: `admin@banksampah.test` / `password`. Segera ganti.
Tambah user lain: `php artisan tinker` lalu
`App\Models\User::create(['name'=>'Budi','email'=>'budi@contoh.com','password'=>bcrypt('rahasia123')]);`

## Peran, cadangan, dan pengaturan
- **Admin**: semua fitur, termasuk harga, hapus transaksi/nasabah, kelola pengguna, cadangan.
- **Petugas**: setor, tarik, cetak bukti, kelola nasabah (tanpa hapus), lihat riwayat dan harga.
- Pengguna pertama yang sudah ada otomatis jadi admin saat `php artisan migrate`.
- Batas penarikan di `.env` (opsional): `MIN_TARIK=10000`, `SALDO_MINIMUM=0`.
- Cadangan: `php artisan bank-sampah:backup` (otomatis harian jam 01:00 jika cron
  `* * * * * cd /path/proyek && php artisan schedule:run >> /dev/null 2>&1` aktif).
  Pulihkan: `php artisan bank-sampah:restore backup-YYYYMMDD-HHMMSS.json`.
