<?php

use App\Services\PreTestGrader;
use Database\Seeders\PreTestSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pre-test diganti menjadi 55 soal: 11 kewaspadaan standar × (2 pengetahuan + 3 keterampilan).
 * Kolom dimension menandai aspek yang diukur tiap soal.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->enum('dimension', ['pengetahuan', 'keterampilan'])->nullable()->after('difficulty');
        });

        app(PreTestSeeder::class)->run(app(PreTestGrader::class));
    }

    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->dropColumn('dimension');
        });
    }
};
