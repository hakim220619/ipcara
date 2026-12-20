<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Struktur alur adaptif 13 komponen PPI (dokumen "Alur Pembelajaran Adaptif SERUNI-IPC"):
 *  - topics.is_supplementary : modul "Materi Wajib Pelengkap" (tanpa soal langsung di pre-test).
 *  - question_topic          : satu soal dapat dipetakan ke lebih dari satu modul (mis. soal No. 16 → M9 & M13).
 *  - soal sikap ASPS         : tipe skala_sikap (skala 1–5), dimensi sikap, subskala, dan skor terbalik.
 *  - test_attempts.attitude_score : total skor sikap ASPS (34–170).
 *  - identitas responden     : jenis kelamin, usia, dan nomor HP/WhatsApp.
 *  - kriteria penilaian      : modul dengan jawaban salah = prioritas belajar; KKM 80.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('topics', function (Blueprint $table) {
            $table->boolean('is_supplementary')->default(false)->after('is_published');
        });

        Schema::create('question_topic', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->foreignId('topic_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['question_id', 'topic_id']);
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->foreignId('topic_id')->nullable()->change();
            $table->enum('type', ['pilihan_ganda', 'benar_salah', 'skala_sikap'])->default('pilihan_ganda')->change();
            $table->enum('dimension', ['pengetahuan', 'keterampilan', 'sikap'])->nullable()->change();
            $table->string('subscale')->nullable()->after('dimension');
            $table->boolean('is_reverse')->default(false)->after('subscale');
        });

        Schema::table('test_attempts', function (Blueprint $table) {
            $table->unsignedSmallInteger('attitude_score')->nullable()->after('score');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable()->after('program_studi');
            $table->unsignedTinyInteger('usia')->nullable()->after('jenis_kelamin');
            $table->string('no_hp', 20)->nullable()->after('usia');
        });

        DB::table('score_criteria')->where('level', 'sedang')->delete();
        DB::table('score_criteria')->updateOrInsert(['level' => 'rendah'], [
            'label' => 'Prioritas belajar', 'min_score' => 0, 'max_score' => 99.99,
            'recommended_material_level' => 'dasar', 'is_recommended' => true,
            'description' => 'Ada jawaban salah pada modul ini. Wajib membuka ringkasan materi dan menyelesaikan 2 latihan soal (pengertian + kasus).',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('score_criteria')->updateOrInsert(['level' => 'tinggi'], [
            'label' => 'Sudah dikuasai', 'min_score' => 100, 'max_score' => 100,
            'recommended_material_level' => 'lanjut', 'is_recommended' => false,
            'description' => 'Semua soal modul ini dijawab benar. Ringkasan materi tetap dapat dibaca sebagai penguatan.',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        DB::table('tests')->whereIn('kind', ['pre_test', 'post_test'])->update(['passing_score' => 80]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['jenis_kelamin', 'usia', 'no_hp']);
        });

        Schema::table('test_attempts', function (Blueprint $table) {
            $table->dropColumn('attitude_score');
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->dropColumn(['subscale', 'is_reverse']);
        });

        Schema::dropIfExists('question_topic');

        Schema::table('topics', function (Blueprint $table) {
            $table->dropColumn('is_supplementary');
        });

        DB::table('tests')->whereIn('kind', ['pre_test', 'post_test'])->update(['passing_score' => 70]);
    }
};
