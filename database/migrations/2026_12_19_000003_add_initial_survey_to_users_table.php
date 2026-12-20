<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pertanyaan awal sebelum pre-test (dijawab sekali saat login pertama):
 * pernah mendapat pembelajaran PPI sebelumnya, dan pernah praktik di rumah sakit.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('pernah_pembelajaran_ppi')->nullable()->after('no_hp');
            $table->boolean('pernah_praktik_rs')->nullable()->after('pernah_pembelajaran_ppi');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['pernah_pembelajaran_ppi', 'pernah_praktik_rs']);
        });
    }
};
