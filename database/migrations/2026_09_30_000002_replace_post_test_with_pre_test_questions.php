<?php

use Database\Seeders\PostTestSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Post-test diganti menjadi 55 soal yang sama dengan pre-test (urutan berbeda),
 * agar nilai pre-test dan post-test dapat dibandingkan.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('tests')->where('kind', 'post_test')->exists()) {
            app(PostTestSeeder::class)->run();
        }
    }

    public function down(): void
    {
        //
    }
};
