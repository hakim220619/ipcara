<?php

namespace App\Support;

use App\Models\Question;
use App\Models\Test;
use App\Models\TestAttempt;
use App\Models\Topic;
use Illuminate\Support\Collection;
use Random\Engine\Mt19937;
use Random\Randomizer;

/**
 * Data instrumen pre-test/post-test untuk halaman: komposisi soal dan daftar soal yang dikerjakan.
 * Bagian I = soal pengetahuan (pilihan ganda), Bagian II = kuesioner sikap ASPS (skala 1–5).
 */
class Instrument
{
    /**
     * Komposisi instrumen: jumlah soal pengetahuan per modul dan jumlah butir sikap.
     *
     * @return array{knowledge_count: int, attitude_count: int, topics: Collection<int, array{code: string, title: string, total: int}>, supplementary: Collection<int, array{code: string, title: string}>}
     */
    public static function composition(Test $test): array
    {
        $questions = $test->questions()
            ->where('is_active', true)
            ->with('topics:id')
            ->get(['questions.id', 'questions.topic_id', 'questions.type']);
        [$attitude, $knowledge] = $questions->partition(fn (Question $q) => $q->isAttitude());

        $perTopic = $knowledge->flatMap(fn (Question $q) => $q->moduleIds())->countBy();
        $topics = Topic::query()->where('is_published', true)->orderBy('order')->get(['id', 'code', 'title', 'is_supplementary']);

        return [
            'knowledge_count' => $knowledge->count(),
            'attitude_count' => $attitude->count(),
            'topics' => $topics
                ->filter(fn (Topic $t) => isset($perTopic[$t->id]))
                ->map(fn (Topic $t) => ['code' => $t->code, 'title' => $t->title, 'total' => $perTopic[$t->id]])
                ->values(),
            'supplementary' => $topics
                ->filter(fn (Topic $t) => $t->is_supplementary && ! isset($perTopic[$t->id]))
                ->map(fn (Topic $t) => ['code' => $t->code, 'title' => $t->title])
                ->values(),
        ];
    }

    /**
     * Soal yang dikerjakan, tanpa kunci jawaban. Soal pengetahuan lebih dulu, lalu butir sikap.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public static function questions(Test $test, TestAttempt $attempt): Collection
    {
        $questions = $test->questions()
            ->where('is_active', true)
            ->with(['options:id,question_id,label,option_text,order', 'topics:id,title', 'topic:id,code,title'])
            ->get();
        [$attitude, $knowledge] = $questions->partition(fn (Question $q) => $q->isAttitude());

        if ($test->shuffle_questions) {
            $knowledge = collect((new Randomizer(new Mt19937($attempt->id)))->shuffleArray($knowledge->all()));
        }

        return $knowledge->values()->concat($attitude->values())->map(fn (Question $q) => [
            'id' => $q->id,
            'type' => $q->isAttitude() ? 'sikap' : 'pengetahuan',
            'text' => $q->question_text,
            'topic' => $q->isAttitude()
                ? $q->subscale
                : ($q->topics->isNotEmpty() ? $q->topics->pluck('title')->implode(' · ') : $q->topic?->title),
            'options' => $q->options->map(fn ($o) => [
                'id' => $o->id,
                'label' => $o->label,
                'text' => $o->option_text,
            ]),
        ]);
    }
}
