<?php

use Database\Seeders\ReferenceSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Daftar pustaka materi (sitasi bernomor gaya Vancouver) dan sumber rujukan soal.
 * Materi dan soal yang sudah ada langsung diisi rujukannya.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('materials', function (Blueprint $table) {
            $table->json('references')->nullable()->after('content');
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->text('source')->nullable()->after('explanation');
        });

        app(ReferenceSeeder::class)->run();
    }

    public function down(): void
    {
        Schema::table('materials', function (Blueprint $table) {
            $table->dropColumn('references');
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->dropColumn('source');
        });
    }
};
