<?php

namespace Database\Seeders;

use App\Models\LearningActivity;
use App\Models\Question;
use App\Models\Test;
use App\Models\TestAttempt;
use App\Models\Topic;
use App\Models\User;
use App\Services\PreTestGrader;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Instrumen pre-test & post-test (database/seeders/data/instrumen.php):
 * 25 soal pengetahuan (dipetakan ke modul M1–M13) + 34 butir sikap ASPS. Pre-test dan post-test memakai
 * soal yang sama dengan urutan yang sama agar hasilnya sebanding.
 *
 * Mengganti seluruh soal pre-test dan post-test sebelumnya; hasil tes lama ikut dihapus karena
 * tidak lagi sesuai dengan instrumen yang berlaku. Jalankan setelah ModulSeeder.
 */
class InstrumenSeeder extends Seeder
{
    public const ASPS_SOURCE = 'Xiong, P., et al. (2017). Attitude with Standard Precautions Scale (ASPS).';

    public function run(PreTestGrader $grader): void
    {
        $authorId = User::query()->where('role', 'admin')->value('id');
        $data = require __DIR__.'/data/instrumen.php';
        $modules = collect(require __DIR__.'/data/modul-ppi.php')->keyBy('code');
        $topicIds = Topic::query()->pluck('id', 'code');

        $preTest = $this->test(Test::KIND_PRE_TEST, 'Pre-Test SERUNI-IPC',
            'Tes awal: 25 soal pengetahuan Pencegahan dan Pengendalian Infeksi (PPI) dan 34 pernyataan sikap (ASPS).', $authorId);
        $postTest = $this->test(Test::KIND_POST_TEST, 'Post-Test SERUNI-IPC',
            'Tes akhir dengan soal yang sama seperti pre-test (25 soal pengetahuan dan 34 pernyataan sikap ASPS) '
            .'untuk mengukur peningkatan setelah menyelesaikan alur belajar.', $authorId);

        DB::transaction(function () use ($grader, $data, $modules, $topicIds, $preTest, $postTest, $authorId) {
            TestAttempt::query()->where('test_id', $preTest->id)->get()->each(fn (TestAttempt $attempt) => $grader->discard($attempt));
            $postAttemptIds = TestAttempt::query()->where('test_id', $postTest->id)->pluck('id');
            LearningActivity::query()->where('subject_type', TestAttempt::class)->whereIn('subject_id', $postAttemptIds)->delete();
            TestAttempt::query()->whereIn('id', $postAttemptIds)->delete();

            $oldIds = DB::table('test_questions')->whereIn('test_id', [$preTest->id, $postTest->id])->pluck('question_id')->unique();
            $preTest->questions()->detach();
            $postTest->questions()->detach();
            $stillUsed = DB::table('test_questions')->whereIn('question_id', $oldIds)->pluck('question_id');
            Question::query()->whereIn('id', $oldIds->diff($stillUsed))->delete();

            $questionIds = [];

            foreach ($data['pengetahuan'] as [$text, $options, $answer, $moduleCodes]) {
                $tagged = collect($moduleCodes)->map(fn (string $code) => $topicIds[$code] ?? null)->filter()->values();

                $question = Question::query()->create([
                    'topic_id' => $tagged->first(),
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'sedang',
                    'dimension' => 'pengetahuan',
                    'question_text' => $text,
                    'source' => collect($moduleCodes)->map(fn (string $code) => $modules[$code]['sumber_soal'] ?? null)->filter()->unique()->implode(' '),
                    'points' => 4,
                    'created_by' => $authorId,
                ]);
                $question->topics()->sync($tagged->all());

                foreach ($options as $idx => $optionText) {
                    $label = chr(65 + $idx);
                    $question->options()->create([
                        'label' => $label,
                        'option_text' => $optionText,
                        'is_correct' => $label === $answer,
                        'order' => $idx + 1,
                    ]);
                }

                $questionIds[] = $question->id;
            }

            foreach ($data['sikap'] as [$text, $subscale, $reverse]) {
                $question = Question::query()->create([
                    'topic_id' => null,
                    'type' => 'skala_sikap',
                    'difficulty' => 'sedang',
                    'dimension' => 'sikap',
                    'subscale' => $subscale,
                    'is_reverse' => $reverse,
                    'question_text' => $text,
                    'source' => self::ASPS_SOURCE,
                    'points' => 0,
                    'created_by' => $authorId,
                ]);

                foreach ($data['skala'] as $idx => $optionText) {
                    $question->options()->create([
                        'label' => (string) ($idx + 1),
                        'option_text' => $optionText,
                        'is_correct' => false,
                        'order' => $idx + 1,
                    ]);
                }

                $questionIds[] = $question->id;
            }

            $pivot = collect($questionIds)->mapWithKeys(fn (int $id, int $i) => [$id => ['order' => $i + 1]])->all();
            $preTest->questions()->sync($pivot);
            $postTest->questions()->sync($pivot);
        });
    }

    private function test(string $kind, string $title, string $description, ?int $authorId): Test
    {
        $test = Test::query()->firstOrNew(['kind' => $kind]);
        $test->fill([
            'topic_id' => null,
            'title' => $test->title ?: $title,
            'description' => $description,
            'duration_minutes' => 30,
            'passing_score' => 80,
            'max_attempts' => 1,
            'shuffle_questions' => false,
            'is_active' => true,
            'created_by' => $test->created_by ?? $authorId,
        ])->save();

        return $test;
    }
}
