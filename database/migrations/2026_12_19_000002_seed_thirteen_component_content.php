<?php

use App\Models\Topic;
use App\Services\PreTestGrader;
use Database\Seeders\InstrumenSeeder;
use Database\Seeders\ModulSeeder;
use Illuminate\Database\Migrations\Migration;

/**
 * Terapkan 13 komponen PPI, materi ringkas, latihan, serta instrumen pre/post-test baru ke database
 * yang sudah berisi data. Instalasi baru diisi lewat DatabaseSeeder.
 * Hasil pre-test dan post-test lama dihapus karena tidak sesuai dengan instrumen baru.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Topic::query()->exists()) {
            return;
        }

        app(ModulSeeder::class)->run();
        app(InstrumenSeeder::class)->run(app(PreTestGrader::class));
    }

    public function down(): void
    {
        // Konten lama tidak dipulihkan otomatis.
    }
};
