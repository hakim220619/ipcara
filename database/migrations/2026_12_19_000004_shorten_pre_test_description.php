<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Deskripsi pre-test tanpa kalimat "Hasilnya menentukan modul prioritas belajar Anda dari 13 komponen PPI."
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('tests')->where('kind', 'pre_test')->update([
            'description' => 'Tes awal: 25 soal pengetahuan Pencegahan dan Pengendalian Infeksi (PPI) dan 34 pernyataan sikap (ASPS).',
        ]);
    }

    public function down(): void
    {
        DB::table('tests')->where('kind', 'pre_test')->update([
            'description' => 'Tes awal: 25 soal pengetahuan Pencegahan dan Pengendalian Infeksi (PPI) dan 34 pernyataan sikap (ASPS). '
                .'Hasilnya menentukan modul prioritas belajar Anda dari 13 komponen PPI.',
        ]);
    }
};
