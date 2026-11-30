<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\Question;
use App\Models\Topic;
use Illuminate\Database\Seeder;

/**
 * Menerapkan sitasi bernomor dan daftar pustaka ke materi yang sudah ada,
 * serta mengisi sumber soal yang masih kosong berdasarkan topiknya.
 *
 * Aman dijalankan berulang: php artisan db:seed --class=ReferenceSeeder
 */
class ReferenceSeeder extends Seeder
{
    public function run(): void
    {
        foreach ((new PpiSeeder)->topics() as $topic) {
            foreach ($topic['materials'] as $material) {
                Material::query()
                    ->where('slug', PpiSeeder::materialSlug($topic['code'], $material['title']))
                    ->update([
                        'content' => $material['content'],
                        'references' => json_encode(PpiSeeder::resolveReferences($material['refs'])),
                    ]);
            }
        }

        $sources = (require __DIR__.'/data/references.php')['questions'];

        foreach (Topic::query()->pluck('id', 'code') as $code => $topicId) {
            if (isset($sources[$code])) {
                Question::query()->where('topic_id', $topicId)->whereNull('source')->update(['source' => $sources[$code]]);
            }
        }
    }
}
