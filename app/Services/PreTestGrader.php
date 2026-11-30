<?php

namespace App\Services;

use App\Models\AbilityAssessment;
use App\Models\AttemptAnswer;
use App\Models\LearningActivity;
use App\Models\Material;
use App\Models\Recommendation;
use App\Models\ScoreCriterion;
use App\Models\TestAttempt;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Penilaian pre-test dua tingkat:
 *  1. Nilai per topik (0–100) = benar / jumlah soal topik × 100.
 *  2. Total nilai = jumlah nilai semua topik (maks. jumlah topik × 100),
 *     persentase keseluruhan = total nilai / nilai maksimum × 100.
 *
 * Tiap topik juga diprofilkan per dimensi (pengetahuan dan keterampilan). Dimensi dianggap dikuasai
 * bila semua soalnya benar; dimensi yang belum dikuasai menentukan materi rekomendasi:
 * pengetahuan → materi penguatan sesuai kategori nilai, keterampilan → materi simulasi/kasus tindakan.
 */
class PreTestGrader
{
    /**
     * Nilai jawaban pre-test, simpan penilaian per topik, dan susun rekomendasi materi.
     *
     * @param  Collection<int|string, mixed>  $answers  question_id => question_option_id
     */
    public function grade(TestAttempt $attempt, Collection $answers, ?CarbonInterface $finishedAt = null): TestAttempt
    {
        $questions = $attempt->test->questions()
            ->where('is_active', true)
            ->with('options:id,question_id,is_correct')
            ->get();

        return DB::transaction(function () use ($questions, $answers, $attempt, $finishedAt) {
            $now = $finishedAt ?? now();
            $perTopic = [];

            foreach ($questions as $question) {
                $option = $question->options->firstWhere('id', (int) $answers->get($question->id));
                $isCorrect = (bool) $option?->is_correct;

                AttemptAnswer::query()->updateOrCreate(
                    ['test_attempt_id' => $attempt->id, 'question_id' => $question->id],
                    [
                        'question_option_id' => $option?->id,
                        'is_correct' => $isCorrect,
                        'answered_at' => $option ? $now : null,
                    ],
                );

                $perTopic[$question->topic_id] ??= ['correct' => 0, 'total' => 0, 'answered' => 0, 'dimensions' => []];
                $perTopic[$question->topic_id]['total']++;
                $perTopic[$question->topic_id]['correct'] += (int) $isCorrect;
                $perTopic[$question->topic_id]['answered'] += (int) ($option !== null);

                if ($question->dimension) {
                    $perTopic[$question->topic_id]['dimensions'][$question->dimension] ??= ['correct' => 0, 'total' => 0];
                    $perTopic[$question->topic_id]['dimensions'][$question->dimension]['total']++;
                    $perTopic[$question->topic_id]['dimensions'][$question->dimension]['correct'] += (int) $isCorrect;
                }
            }

            $perTopic = array_map(
                fn (array $tally) => [...$tally, 'score' => round($tally['correct'] / $tally['total'] * 100, 2)],
                $perTopic,
            );

            $this->applyTopicScores($attempt, $perTopic, $now);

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
                ],
            ]);

            return $attempt;
        });
    }

    /**
     * Simpan nilai per topik, hitung total nilai & persentase keseluruhan, lalu susun rekomendasi.
     * Dipakai oleh pengerjaan pre-test maupun input nilai manual oleh admin.
     *
     * @param  array<int, array{score: float|int, correct?: int, total?: int, answered?: int, dimensions?: array<string, array{correct: int, total: int}>}>  $topicScores  topic_id => nilai
     */
    public function applyTopicScores(TestAttempt $attempt, array $topicScores, CarbonInterface $finishedAt): TestAttempt
    {
        return DB::transaction(function () use ($attempt, $topicScores, $finishedAt) {
            $this->clearAssessments($attempt);

            $weakTopics = [];
            $correct = 0;
            $total = 0;

            foreach ($topicScores as $topicId => $row) {
                $topicScore = round(min(100, max(0, (float) $row['score'])), 2);
                $classification = AbilityAssessment::classify($topicScore);
                $dimensions = $row['dimensions'] ?? [];
                $correct += (int) ($row['correct'] ?? 0);
                $total += (int) ($row['total'] ?? 0);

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
                        'dimensions' => $dimensions ?: null,
                        'focus' => AbilityAssessment::focusFor($dimensions),
                    ],
                    'assessed_at' => $finishedAt,
                ]);

                if ($classification['recommended']) {
                    $weakTopics[] = $assessment;
                }
            }

            $maxPoints = count($topicScores) * 100;
            $totalPoints = array_sum(array_map(fn ($row) => round((float) $row['score'], 2), $topicScores));
            $percent = $maxPoints > 0 ? round($totalPoints / $maxPoints * 100, 2) : 0;

            $attempt->update([
                'status' => 'completed',
                'total_questions' => $total,
                'correct_count' => $correct,
                'score' => $percent,
                'is_passed' => $percent >= $attempt->test->passing_score,
                'finished_at' => $finishedAt,
            ]);

            // Prioritas: "perlu dipelajari" (0–2/5 benar) lebih dulu, lalu "perlu penguatan" (3–4/5 benar), masing-masing dari nilai terendah.
            usort($weakTopics, fn ($a, $b) => (float) $a->score <=> (float) $b->score);

            $priority = 0;

            foreach ($weakTopics as $assessment) {
                foreach ($this->materialsFor($assessment) as [$material, $note]) {
                    Recommendation::query()->create([
                        'user_id' => $attempt->user_id,
                        'topic_id' => $assessment->topic_id,
                        'material_id' => $material->id,
                        'ability_assessment_id' => $assessment->id,
                        'priority' => ++$priority,
                        'reason' => (ScoreCriterion::forScore((float) $assessment->score)?->label ?? 'Perlu dipelajari')
                            .' · nilai pre-test '.round((float) $assessment->score).'% · '.$note,
                    ]);
                }
            }

            return $attempt->refresh();
        });
    }

    /**
     * Materi rekomendasi sesuai dimensi yang belum dikuasai:
     * pengetahuan → materi pada tingkat sesuai kategori nilai, keterampilan → materi simulasi/kasus tindakan.
     *
     * @return list<array{0: Material, 1: string}>
     */
    private function materialsFor(AbilityAssessment $assessment): array
    {
        $materials = Material::query()
            ->where('topic_id', $assessment->topic_id)
            ->where('is_published', true)
            ->orderBy('order')
            ->get();
        $levelMaterial = $materials->firstWhere('level', $assessment->recommended_material_level);
        $caseMaterial = $materials->firstWhere('type', 'kasus');
        $focus = $assessment->detail['focus'] ?? null;

        $picked = match ($focus) {
            'keterampilan' => [[$caseMaterial ?? $levelMaterial, 'penguatan keterampilan (simulasi/kasus tindakan)']],
            'keduanya' => [
                [$levelMaterial, 'penguatan pengetahuan'],
                [$caseMaterial, 'penguatan keterampilan (simulasi/kasus tindakan)'],
            ],
            'pengetahuan' => [[$levelMaterial, 'penguatan pengetahuan']],
            default => [[$levelMaterial, 'penguatan materi']],
        };

        return collect($picked)
            ->filter(fn (array $item) => $item[0] !== null)
            ->unique(fn (array $item) => $item[0]->id)
            ->values()
            ->all();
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
        AbilityAssessment::query()->whereIn('id', $assessmentIds)->delete();
    }
}
