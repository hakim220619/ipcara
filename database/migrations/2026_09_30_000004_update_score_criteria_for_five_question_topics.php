<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Kategori nilai per topik (5 soal per kewaspadaan standar):
 *  benar 5/5 (100%) → langsung lanjut ke materi berikutnya,
 *  benar 3–4/5 (60–80%) → materi penguatan singkat,
 *  benar 0–2/5 (0–40%) → materi penguatan + soal remedial.
 */
return new class extends Migration
{
    private const CRITERIA = [
        'rendah' => [
            'label' => 'Perlu dipelajari', 'min_score' => 0, 'max_score' => 59.99,
            'recommended_material_level' => 'dasar', 'is_recommended' => true,
            'description' => 'Benar 0–2 dari 5 soal. Diberikan materi penguatan dan soal remedial, dimulai dari materi dasar.',
        ],
        'sedang' => [
            'label' => 'Perlu penguatan', 'min_score' => 60, 'max_score' => 99.99,
            'recommended_material_level' => 'menengah', 'is_recommended' => true,
            'description' => 'Benar 3–4 dari 5 soal. Diberikan materi penguatan singkat pada bagian yang masih salah.',
        ],
        'tinggi' => [
            'label' => 'Sudah dikuasai', 'min_score' => 100, 'max_score' => 100,
            'recommended_material_level' => 'lanjut', 'is_recommended' => false,
            'description' => 'Benar 5 dari 5 soal. Langsung lanjut ke materi berikutnya.',
        ],
    ];

    private const PREVIOUS = [
        'rendah' => ['max_score' => 59.99, 'description' => 'Nilai di bawah 60%. Topik menjadi prioritas utama dan dipelajari dari materi dasar.'],
        'sedang' => ['max_score' => 79.99, 'description' => 'Nilai 60–79%. Dasar sudah dipahami, perlu penguatan pada materi menengah.'],
        'tinggi' => ['min_score' => 80, 'description' => 'Nilai 80% ke atas. Topik sudah dikuasai sehingga tidak menjadi prioritas.'],
    ];

    public function up(): void
    {
        foreach (self::CRITERIA as $level => $values) {
            DB::table('score_criteria')->updateOrInsert(
                ['level' => $level],
                [...$values, 'updated_at' => now(), 'created_at' => now()],
            );
        }
    }

    public function down(): void
    {
        foreach (self::PREVIOUS as $level => $values) {
            DB::table('score_criteria')->where('level', $level)->update([...$values, 'updated_at' => now()]);
        }
    }
};
