<?php

use App\Models\Topic;
use Database\Seeders\ModulSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * - learning_reminders: catatan email pengingat belajar harian (hari ke-1 s.d. 7 setelah pre-test),
 *   agar setiap hari hanya terkirim satu kali.
 * - Durasi pre-test dan post-test menjadi 30 menit.
 * - Materi: poin penting ditandai (teks biru, penanda "*").
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learning_reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('day');
            $table->timestamp('sent_at');
            $table->timestamps();

            $table->unique(['user_id', 'day']);
        });

        DB::table('tests')->whereIn('kind', ['pre_test', 'post_test'])->update(['duration_minutes' => 30]);

        if (Topic::query()->exists()) {
            app(ModulSeeder::class)->run();
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_reminders');
        DB::table('tests')->whereIn('kind', ['pre_test', 'post_test'])->update(['duration_minutes' => 60]);
    }
};
