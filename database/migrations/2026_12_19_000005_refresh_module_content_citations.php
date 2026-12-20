<?php

use App\Models\Topic;
use Database\Seeders\ModulSeeder;
use Illuminate\Database\Migrations\Migration;

/**
 * Perbarui materi ringkas: tanpa judul "Penguatan dari Soal Pengetahuan dan Sikap" dan
 * setiap penjelasan memiliki sitasi bernomor beserta daftar pustakanya.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Topic::query()->exists()) {
            app(ModulSeeder::class)->run();
        }
    }

    public function down(): void
    {
        // Konten lama tidak dipulihkan otomatis.
    }
};
