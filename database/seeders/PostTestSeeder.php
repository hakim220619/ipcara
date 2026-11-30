<?php

namespace Database\Seeders;

use App\Models\LearningActivity;
use App\Models\Test;
use App\Models\TestAttempt;
use App\Models\Topic;
use App\Models\User;
use Database\Seeders\Concerns\ReplacesTestQuestions;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Post-test 55 soal: soal yang sama dengan pre-test dalam urutan berbeda, agar hasilnya sebanding.
 * Dikerjakan setelah mahasiswa menyelesaikan seluruh materi.
 *
 * Mengganti seluruh soal post-test sebelumnya beserta hasil post-test lama.
 */
class PostTestSeeder extends Seeder
{
    use ReplacesTestQuestions;

    public function run(): void
    {
        $authorId = User::query()->where('role', 'admin')->value('id');
        $description = 'Tes akhir untuk mengukur peningkatan kemampuan Anda pada 11 kewaspadaan standar PPI setelah mempelajari seluruh materi. '
            .'Soalnya sama dengan pre-test agar hasilnya dapat dibandingkan.';

        $postTest = Test::query()->firstOrCreate(
            ['kind' => Test::KIND_POST_TEST],
            [
                'topic_id' => null,
                'title' => 'Post-Test SERUNI-IPC',
                'description' => $description,
                'duration_minutes' => 60,
                'passing_score' => 70,
                'max_attempts' => 1,
                'created_by' => $authorId,
            ],
        );

        $topics = require __DIR__.'/data/post-test.php';
        $topicIds = Topic::query()->pluck('id', 'code');

        DB::transaction(function () use ($postTest, $topics, $topicIds, $authorId, $description) {
            $attemptIds = TestAttempt::query()->where('test_id', $postTest->id)->pluck('id');
            LearningActivity::query()->where('subject_type', TestAttempt::class)->whereIn('subject_id', $attemptIds)->delete();
            TestAttempt::query()->whereIn('id', $attemptIds)->delete();

            $this->replaceQuestions(
                $postTest,
                collect($topics)->filter(fn (array $t) => isset($topicIds[$t['code']]))->map(fn (array $t) => [$topicIds[$t['code']], $t['questions']]),
                $authorId,
            );

            $postTest->update(['description' => $description]);
        });
    }
}
