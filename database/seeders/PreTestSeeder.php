<?php

namespace Database\Seeders;

use App\Models\Test;
use App\Models\TestAttempt;
use App\Models\Topic;
use App\Models\User;
use App\Services\PreTestGrader;
use Database\Seeders\Concerns\ReplacesTestQuestions;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Pre-test 55 soal: 11 kewaspadaan standar × (2 pengetahuan + 3 keterampilan).
 *
 * Mengganti seluruh soal pre-test sebelumnya. Hasil pre-test lama ikut dihapus
 * karena tidak lagi sesuai dengan soal yang berlaku.
 */
class PreTestSeeder extends Seeder
{
    use ReplacesTestQuestions;

    public function run(PreTestGrader $grader): void
    {
        $preTest = Test::query()->where('kind', Test::KIND_PRE_TEST)->first();

        if (! $preTest) {
            return;
        }

        $topics = require __DIR__.'/data/pre-test.php';

        DB::transaction(function () use ($preTest, $topics, $grader) {
            TestAttempt::query()->where('test_id', $preTest->id)->get()->each(fn (TestAttempt $attempt) => $grader->discard($attempt));

            // Urutan topik mengikuti urutan kewaspadaan standar, setelah Pengertian PPI.
            $topicQuestions = collect($topics)->map(function (array $data, int $i) {
                $topic = Topic::query()->firstOrCreate(
                    ['code' => $data['code']],
                    [
                        'title' => $data['title'],
                        'slug' => Str::slug($data['title']),
                        'description' => $data['description'],
                        'is_published' => false,
                    ],
                );
                $topic->update(['order' => $i + 2]);

                return [$topic->id, $data['questions']];
            });

            $this->replaceQuestions($preTest, $topicQuestions, User::query()->where('role', 'admin')->value('id'));

            // Soal tampil berurutan per topik sesuai nomor soal, tidak diacak.
            $preTest->update([
                'shuffle_questions' => false,
                'description' => 'Tes awal untuk memetakan kemampuan Anda pada 11 kewaspadaan standar Pencegahan dan Pengendalian Infeksi (PPI), '
                    .'masing-masing 2 soal pengetahuan dan 3 soal keterampilan.',
            ]);
        });
    }
}
