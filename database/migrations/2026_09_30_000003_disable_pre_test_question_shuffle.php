<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Soal pre-test ditampilkan berurutan per topik sesuai nomor soal, tidak diacak.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('tests')->where('kind', 'pre_test')->update(['shuffle_questions' => false]);
    }

    public function down(): void
    {
        DB::table('tests')->where('kind', 'pre_test')->update(['shuffle_questions' => true]);
    }
};
