<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

#[Fillable([
    'user_id', 'test_id', 'attempt_number', 'status', 'total_questions',
    'correct_count', 'score', 'attitude_score', 'is_passed', 'started_at', 'finished_at',
    'duration_seconds',
])]
class TestAttempt extends Model
{
    protected function casts(): array
    {
        return [
            'score' => 'decimal:2',
            'attitude_score' => 'integer',
            'is_passed' => 'boolean',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function test(): BelongsTo
    {
        return $this->belongsTo(Test::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(AttemptAnswer::class);
    }

    public function abilityAssessments(): HasMany
    {
        return $this->hasMany(AbilityAssessment::class);
    }

    /**
     * Ringkasan penilaian: nilai per topik, total nilai, dan persentase keseluruhan.
     * Membutuhkan relasi abilityAssessments.topic yang sudah dimuat.
     *
     * @return array{topics: list<array<string, mixed>>, total_points: float, max_points: int, percent: float}
     */
    public function scoreSummary(): array
    {
        $topics = $this->abilityAssessments
            ->sortBy(fn (AbilityAssessment $a) => $a->topic?->order)
            ->values()
            ->map(fn (AbilityAssessment $a) => [
                'id' => $a->topic_id,
                'code' => $a->topic?->code,
                'title' => $a->topic?->title ?? 'Topik terhapus',
                'correct' => $a->detail['correct'] ?? null,
                'total' => $a->detail['total'] ?? null,
                'score' => (float) $a->score,
                'percent' => (float) $a->score,
                'level' => $a->level,
                'recommended' => $a->isRecommended(),
                // Profil per dimensi: {pengetahuan: {correct, total}, keterampilan: {correct, total}}.
                'dimensions' => $a->detail['dimensions'] ?? null,
                'focus' => $a->detail['focus'] ?? null,
            ])
            ->all();

        $maxPoints = count($topics) * 100;
        $totalPoints = round(array_sum(array_column($topics, 'score')), 2);

        return [
            'topics' => $topics,
            'total_points' => $totalPoints,
            'max_points' => $maxPoints,
            'percent' => $maxPoints > 0 ? round($totalPoints / $maxPoints * 100, 2) : (float) $this->score,
        ];
    }

    /**
     * Ringkasan sikap ASPS: total skor (34–170) dan skor per dimensi, dari jawaban butir sikap.
     *
     * @return array{score: int, min: int, max: int, answered: int, dimensions: list<array{name: string, score: int, min: int, max: int}>}|null
     */
    public function attitudeSummary(): ?array
    {
        $answers = $this->answers()
            ->whereHas('question', fn ($q) => $q->where('type', Question::TYPE_ATTITUDE))
            ->with('question:id,type,subscale,is_reverse', 'option:id,label')
            ->get();

        if ($answers->isEmpty()) {
            return null;
        }

        $dimensions = $answers
            ->groupBy(fn (AttemptAnswer $a) => $a->question->subscale ?? 'Sikap')
            ->map(fn ($group, $name) => [
                'name' => $name,
                'score' => $group->sum(fn (AttemptAnswer $a) => $a->question->attitudeValue($a->option) ?? 0),
                'min' => $group->count(),
                'max' => $group->count() * 5,
            ])
            ->values()
            ->all();

        return [
            'score' => (int) array_sum(array_column($dimensions, 'score')),
            'min' => $answers->count(),
            'max' => $answers->count() * 5,
            'answered' => $answers->whereNotNull('question_option_id')->count(),
            'dimensions' => $dimensions,
        ];
    }

    /**
     * Nilai per modul dihitung dari jawaban pengetahuan (dipakai post-test yang tidak menyimpan penilaian kemampuan).
     * Soal yang dipetakan ke beberapa modul dihitung di setiap modulnya; butir sikap ASPS tidak ikut.
     *
     * @return Collection<int, array{correct: int, total: int, score: float}>
     */
    public function topicScoresFromAnswers(): Collection
    {
        $perTopic = [];

        $this->answers()
            ->with('question:id,topic_id,type', 'question.topics:id')
            ->get()
            ->filter(fn (AttemptAnswer $answer) => $answer->question && ! $answer->question->isAttitude())
            ->each(function (AttemptAnswer $answer) use (&$perTopic) {
                foreach ($answer->question->moduleIds() as $topicId) {
                    $perTopic[$topicId] ??= ['correct' => 0, 'total' => 0];
                    $perTopic[$topicId]['total']++;
                    $perTopic[$topicId]['correct'] += (int) $answer->is_correct;
                }
            });

        return collect($perTopic)->map(fn (array $t) => [...$t, 'score' => round($t['correct'] / $t['total'] * 100, 2)]);
    }
}
