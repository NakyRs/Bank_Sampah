<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('nasabahs', function (Blueprint $t) {
            $t->id();
            $t->string('nama', 60);
            $t->string('hp', 16)->nullable();
            $t->string('alamat', 100)->nullable();
            $t->decimal('saldo', 14, 2)->default(0);
            $t->decimal('berat', 10, 2)->default(0);
            $t->timestamps();
        });

        Schema::create('jenis_sampahs', function (Blueprint $t) {
            $t->id();
            $t->string('nama', 40);
            $t->decimal('harga', 12, 2);
            $t->decimal('co2', 8, 2)->default(1);
            $t->timestamps();
        });

        Schema::create('transaksis', function (Blueprint $t) {
            $t->id();
            $t->foreignId('nasabah_id')->nullable()->constrained('nasabahs')->nullOnDelete();
            $t->string('nama', 60);              // snapshot nama, riwayat tetap ada walau nasabah dihapus
            $t->enum('tipe', ['setor', 'tarik']);
            $t->string('jenis', 40)->nullable();
            $t->decimal('kg', 10, 2)->default(0);
            $t->decimal('nilai', 14, 2);
            $t->decimal('co2', 10, 2)->default(0);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
        Schema::dropIfExists('jenis_sampahs');
        Schema::dropIfExists('nasabahs');
    }
};
