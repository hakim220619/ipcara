<?php

namespace App\Services;

use App\Models\AbilityAssessment;
use App\Models\AttemptAnswer;
use App\Models\LearningActivity;
use App\Models\Material;
use App\Models\Question;
use App\Models\Recommendation;
use App\Models\TestAttempt;
use App\Models\Topic;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Penilaian pre-test sesuai "Alur Pembelajaran Adaptif SERUNI-IPC":
 *  1. Skor pengetahuan = benar / jumlah soal pengetahuan × 100 (25 soal → 4 poin per soal).
 *  2. Skor sikap ASPS = jumlah skor 34 butir (1–5; butir hambatan diskor terbalik), rentang 34–170.
 *  3. Pemetaan modul: tiap soal pengetahuan diberi tag modul M1–M13. Modul dengan minimal satu jawaban salah
 *     menjadi "Prioritas Belajar" — berlaku untuk semua mahasiswa, termasuk yang skornya ≥ KKM.
 *  4. Modul tanpa soal langsung (M5, M7, M10, M12) menjadi "Materi Wajib Pelengkap" setelah modul prioritas.
 */
class PreTestGrader
{
    /**
     * Nilai jawaban pre-test, simpan penilaian per modul, dan susun rekomendasi materi.
     *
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
            $tally = self::tally($attempt, $questions, $answers, $now);

            $this->applyTopicScores($attempt, $tally['topics'], $now, $tally['overall']);

            $attempt->update(['duration_seconds' => (int) $attempt->started_at->diffInSeconds($now)]);

            LearningActivity::query()->create([
                'user_id' => $attempt->user_id,
                'activity_type' => 'selesai_pre_test',
                'subject_type' => TestAttempt::class,
                'subject_id' => $attempt->id,
                'meta' => [
                    'score' => (float) $attempt->score,
                    'correct' => $attempt->correct_count,
                    'total' => $attempt->total_questions,
                    'attitude_score' => $attempt->attitude_score,
                ],
            ]);

            return $attempt;
        });
    }

    /**
     * Simpan jawaban dan hitung skor pengetahuan per modul, skor pengetahuan keseluruhan, dan skor sikap.
     * Dipakai pre-test maupun post-test agar rumusnya sama.
     *
     * @param  Collection<int, Question>  $questions
     * @param  Collection<int|string, mixed>  $answers
     * @return array{topics: array<int, array{correct: int, total: int, answered: int, score: float}>, overall: array{correct: int, total: int, attitude: int|null}}
     */
    public static function tally(TestAttempt $attempt, Collection $questions, Collection $answers, CarbonInterface $now): array
    {
        $perTopic = [];
        $correct = 0;
        $total = 0;
        $attitude = null;

        foreach ($questions as $question) {
            $option = $question->options->firstWhere('id', (int) $answers->get($question->id));

            if ($question->isAttitude()) {
                $value = $question->attitudeValue($option);
                $attitude = ($attitude ?? 0) + ($value ?? 0);

                AttemptAnswer::query()->updateOrCreate(
                    ['test_attempt_id' => $attempt->id, 'question_id' => $question->id],
                    ['question_option_id' => $option?->id, 'is_correct' => null, 'answered_at' => $option ? $now : null],
                );

                continue;
            }

            $isCorrect = (bool) $option?->is_correct;
            $correct += (int) $isCorrect;
            $total++;

            AttemptAnswer::query()->updateOrCreate(
                ['test_attempt_id' => $attempt->id, 'question_id' => $question->id],
                ['question_option_id' => $option?->id, 'is_correct' => $isCorrect, 'answered_at' => $option ? $now : null],
            );

            foreach ($question->moduleIds() as $topicId) {
                $perTopic[$topicId] ??= ['correct' => 0, 'total' => 0, 'answered' => 0];
                $perTopic[$topicId]['total']++;
                $perTopic[$topicId]['correct'] += (int) $isCorrect;
                $perTopic[$topicId]['answered'] += (int) ($option !== null);
            }
        }

        return [
            'topics' => array_map(
                fn (array $t) => [...$t, 'score' => round($t['correct'] / $t['total'] * 100, 2)],
                $perTopic,
            ),
            'overall' => ['correct' => $correct, 'total' => $total, 'attitude' => $attitude],
        ];
    }

    /**
     * Simpan nilai per modul, hitung skor keseluruhan, lalu susun rekomendasi (prioritas + wajib pelengkap).
     * Dipakai oleh pengerjaan pre-test maupun input nilai manual oleh admin.
     *
     * @param  array<int, array{score: float|int, correct?: int, total?: int, answered?: int}>  $topicScores  topic_id => nilai
     * @param  array{correct: int, total: int, attitude?: int|null}|null  $overall  skor pengetahuan keseluruhan; tanpa ini dipakai rata-rata nilai modul
     */
    public function applyTopicScores(TestAttempt $attempt, array $topicScores, CarbonInterface $finishedAt, ?array $overall = null): TestAttempt
    {
        return DB::transaction(function () use ($attempt, $topicScores, $finishedAt, $overall) {
            $this->clearAssessments($attempt);

            $priority = [];

            foreach ($topicScores as $topicId => $row) {
                $topicScore = round(min(100, max(0, (float) $row['score'])), 2);
                $classification = AbilityAssessment::classify($topicScore);

                $assessment = AbilityAssessment::query()->create([
                    'user_id' => $attempt->user_id,
                    'topic_id' => $topicId,
                    'test_attempt_id' => $attempt->id,
                    'source' => 'pre_test',
                    'score' => $topicScore,
                    'level' => $classification['level'],
                    'recommended_material_level' => $classification['recommended_material_level'],
                    'detail' => [
                        'correct' => $row['correct'] ?? null,
                        'total' => $row['total'] ?? null,
                        'answered' => $row['answered'] ?? null,
                        'recommended' => $classification['recommended'],
                    ],
                    'assessed_at' => $finishedAt,
                ]);

                if ($classification['recommended']) {
                    $priority[] = $assessment;
                }
            }

            if ($overall && $overall['total'] > 0) {
                $correct = $overall['correct'];
                $total = $overall['total'];
                $percent = round($correct / $total * 100, 2);
            } else {
                $correct = array_sum(array_map(fn ($row) => (int) ($row['correct'] ?? 0), $topicScores));
                $total = array_sum(array_map(fn ($row) => (int) ($row['total'] ?? 0), $topicScores));
                $percent = $topicScores
                    ? round(array_sum(array_map(fn ($row) => (float) $row['score'], $topicScores)) / count($topicScores), 2)
                    : 0;
            }

            $attempt->update([
                'status' => 'completed',
                'total_questions' => $total,
                'correct_count' => $correct,
                'score' => $percent,
                'attitude_score' => $overall['attitude'] ?? $attempt->attitude_score,
                'is_passed' => $percent >= $attempt->test->passing_score,
                'finished_at' => $finishedAt,
            ]);

            $this->recommend($attempt, collect($priority));

            return $attempt->refresh();
        });
    }

    /**
     * Rekomendasi berurutan: modul prioritas (urut M1–M13), lalu materi wajib pelengkap.
     *
     * @param  Collection<int, AbilityAssessment>  $priority
     */
    private function recommend(TestAttempt $attempt, Collection $priority): void
    {
        $topics = Topic::query()->where('is_published', true)->orderBy('order')->get()->keyBy('id');
        $materials = Material::query()
            ->where('is_published', true)
            ->orderBy('order')
            ->get()
            ->groupBy('topic_id');
        $rank = 0;

        $priority = $priority->sortBy(fn (AbilityAssessment $a) => $topics[$a->topic_id]->order ?? 99);
        $isClosing = fn (AbilityAssessment $a) => ($topics[$a->topic_id]->code ?? null) === Topic::CLOSING_CODE;

        $recommendPriority = function (AbilityAssessment $assessment) use ($attempt, $materials, &$rank) {
            foreach ($materials[$assessment->topic_id] ?? [] as $material) {
                Recommendation::query()->create([
                    'user_id' => $attempt->user_id,
                    'topic_id' => $assessment->topic_id,
                    'material_id' => $material->id,
                    'ability_assessment_id' => $assessment->id,
                    'priority' => ++$rank,
                    'reason' => 'Prioritas belajar · '.($assessment->detail['correct'] ?? 0).'/'.($assessment->detail['total'] ?? 0)
                        .' soal pre-test benar · baca ringkasan materi lalu kerjakan latihan',
                ]);
            }
        };

        $priority->reject($isClosing)->each($recommendPriority);

        $prioritized = $priority->pluck('topic_id');

        foreach ($topics->where('is_supplementary', true) as $topic) {
            if ($prioritized->contains($topic->id)) {
                continue;
            }

            foreach ($materials[$topic->id] ?? [] as $material) {
                Recommendation::query()->create([
                    'user_id' => $attempt->user_id,
                    'topic_id' => $topic->id,
                    'material_id' => $material->id,
                    'ability_assessment_id' => null,
                    'priority' => ++$rank,
                    'reason' => 'Materi wajib pelengkap · tidak diukur langsung di pre-test',
                ]);
            }
        }

        // Modul penutup (Kewaspadaan Transmisi) dipelajari paling akhir.
        $priority->filter($isClosing)->each($recommendPriority);
    }

    /**
     * Hapus hasil pre-test beserta penilaian dan rekomendasi turunannya.
     */
    public function discard(TestAttempt $attempt): void
    {
        DB::transaction(function () use ($attempt) {
            $this->clearAssessments($attempt);

            LearningActivity::query()
                ->where('subject_type', TestAttempt::class)
                ->where('subject_id', $attempt->id)
                ->delete();

            $attempt->delete();
        });
    }

    private function clearAssessments(TestAttempt $attempt): void
    {
        $assessmentIds = $attempt->abilityAssessments()->pluck('id');

        Recommendation::query()->whereIn('ability_assessment_id', $assessmentIds)->delete();
        // Rekomendasi materi wajib pelengkap tidak terikat penilaian modul.
        Recommendation::query()->where('user_id', $attempt->user_id)->whereNull('ability_assessment_id')->delete();
        AbilityAssessment::query()->whereIn('id', $assessmentIds)->delete();
    }
}
