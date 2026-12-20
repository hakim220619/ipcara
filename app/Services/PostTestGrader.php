<?php

namespace App\Services;

use App\Models\LearningActivity;
use App\Models\TestAttempt;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Penilaian post-test dengan rumus yang sama seperti pre-test agar hasilnya sebanding:
 * skor pengetahuan = benar / jumlah soal pengetahuan × 100, skor sikap ASPS = jumlah skor butir (34–170).
 * Post-test tidak mengubah penilaian kemampuan maupun rekomendasi materi.
 */
class PostTestGrader
{
    /**
     * @param  Collection<int|string, mixed>  $answers  question_id => question_option_id
     */
    public function grade(TestAttempt $attempt, Collection $answers, ?CarbonInterface $finishedAt = null): TestAttempt
    {
        $questions = $attempt->test->questions()
            ->where('is_active', true)
            ->with(['options:id,question_id,label,is_correct', 'topics:id'])
            ->get();

        return DB::transaction(function () use ($questions, $answers, $attempt, $finishedAt) {
            $now = $finishedAt ?? now();
            ['overall' => $overall] = PreTestGrader::tally($attempt, $questions, $answers, $now);
            $percent = $overall['total'] > 0 ? round($overall['correct'] / $overall['total'] * 100, 2) : 0;

            $attempt->update([
                'status' => 'completed',
                'total_questions' => $overall['total'],
                'correct_count' => $overall['correct'],
                'score' => $percent,
                'attitude_score' => $overall['attitude'],
                'is_passed' => $percent >= $attempt->test->passing_score,
                'finished_at' => $now,
                'duration_seconds' => (int) $attempt->started_at->diffInSeconds($now),
            ]);

            LearningActivity::query()->create([
                'user_id' => $attempt->user_id,
                'activity_type' => 'selesai_post_test',
                'subject_type' => TestAttempt::class,
                'subject_id' => $attempt->id,
                'meta' => [
                    'score' => $percent,
                    'correct' => $overall['correct'],
                    'total' => $overall['total'],
                    'attitude_score' => $overall['attitude'],
                ],
            ]);

            return $attempt->refresh();
        });
    }
}
