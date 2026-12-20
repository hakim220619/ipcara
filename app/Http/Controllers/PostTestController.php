<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmitPreTestRequest;
use App\Models\AbilityAssessment;
use App\Models\ScoreCriterion;
use App\Models\Test;
use App\Models\TestAttempt;
use App\Models\Topic;
use App\Models\User;
use App\Services\LearningReport;
use App\Services\PostTestGrader;
use App\Support\Instrument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PostTestController extends Controller
{
    public function index(Request $request): Response|RedirectResponse
    {
        $user = $request->user();
        $test = $this->postTest();

        if ($this->attempt($user, $test, 'completed')) {
            return to_route('post-test.result');
        }

        $composition = Instrument::composition($test);

        return Inertia::render('post-test/Index', [
            'test' => [
                'title' => $test->title,
                'description' => $test->description,
                'duration_minutes' => $test->duration_minutes,
                'passing_score' => $test->passing_score,
                'question_count' => $composition['knowledge_count'] + $composition['attitude_count'],
                ...$composition,
            ],
            'materials' => $user->materialCompletion(),
            'unlocked' => $user->canTakePostTest(),
            'inProgress' => $this->attempt($user, $test, 'in_progress') !== null,
        ]);
    }

    public function start(Request $request): RedirectResponse
    {
        $test = $this->postTest();
        $user = $request->user();

        if ($this->attempt($user, $test, 'completed')) {
            return to_route('post-test.result');
        }

        if (! $user->canTakePostTest()) {
            Inertia::flash('toast', ['type' => 'info', 'message' => 'Selesaikan semua materi terlebih dahulu untuk membuka post-test.']);

            return to_route('post-test.index');
        }

        TestAttempt::query()->firstOrCreate(
            ['user_id' => $user->id, 'test_id' => $test->id, 'status' => 'in_progress'],
            [
                'attempt_number' => 1,
                'total_questions' => $test->questions()->where('is_active', true)->count(),
                'started_at' => now(),
            ],
        );

        return to_route('post-test.take');
    }

    public function take(Request $request): Response|RedirectResponse
    {
        $test = $this->postTest();
        $attempt = $this->attempt($request->user(), $test, 'in_progress');

        if (! $attempt) {
            return to_route('post-test.index');
        }

        $deadline = $test->duration_minutes
            ? $attempt->started_at->copy()->addMinutes($test->duration_minutes)
            : null;

        return Inertia::render('post-test/Take', [
            'attemptId' => $attempt->id,
            'title' => $test->title,
            'deadline' => $deadline?->toIso8601String(),
            'questions' => Instrument::questions($test, $attempt),
        ]);
    }

    public function submit(SubmitPreTestRequest $request, PostTestGrader $grader): RedirectResponse
    {
        $attempt = $this->attempt($request->user(), $this->postTest(), 'in_progress');

        if (! $attempt) {
            return to_route('post-test.index');
        }

        $grader->grade($attempt, collect($request->validated('answers', [])));

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Post-test selesai. Berikut hasil Anda.']);

        return to_route('post-test.result');
    }

    public function result(Request $request, LearningReport $report): Response|RedirectResponse
    {
        $user = $request->user();
        $test = $this->postTest();
        $attempt = $this->attempt($user, $test, 'completed');

        if (! $attempt) {
            return to_route('post-test.index');
        }

        $perTopic = $attempt->topicScoresFromAnswers();

        $preTestAttempt = TestAttempt::query()
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->whereHas('test', fn ($q) => $q->where('kind', Test::KIND_PRE_TEST))
            ->latest('id')
            ->first();
        $preAssessments = $preTestAttempt?->abilityAssessments()->get()->keyBy('topic_id') ?? collect();
        $preScores = $preAssessments->map(fn (AbilityAssessment $a) => $a->score);

        $topics = Topic::query()
            ->whereIn('id', $perTopic->keys())
            ->orderBy('order')
            ->get(['id', 'code', 'title'])
            ->map(fn (Topic $topic) => [
                'id' => $topic->id,
                'code' => $topic->code,
                'title' => $topic->title,
                ...$perTopic[$topic->id],
                'percent' => $perTopic[$topic->id]['score'],
                'level' => AbilityAssessment::classify($perTopic[$topic->id]['score'])['level'],
                'pre_correct' => $preAssessments[$topic->id]->detail['correct'] ?? null,
                'pre_score' => isset($preScores[$topic->id]) ? (float) $preScores[$topic->id] : null,
            ]);

        return Inertia::render('post-test/Result', [
            'result' => [
                'correct' => $attempt->correct_count,
                'total' => $attempt->total_questions,
                'total_points' => round($topics->sum('score'), 2),
                'max_points' => $topics->count() * 100,
                'percent' => (float) $attempt->score,
                'pre_percent' => $preTestAttempt ? (float) $preTestAttempt->score : null,
                'pre_correct' => $preTestAttempt?->correct_count,
                'passing_score' => $test->passing_score,
                'is_passed' => $attempt->is_passed,
                'duration_seconds' => $attempt->duration_seconds,
                'finished_at' => $attempt->finished_at?->locale('id')->isoFormat('D MMMM YYYY, HH:mm'),
            ],
            'topics' => $topics,
            'criteria' => ScoreCriterion::ordered()->map(fn (ScoreCriterion $c) => [
                'level' => $c->level,
                'label' => $c->label,
                'min_score' => (float) $c->min_score,
                'max_score' => (float) $c->max_score,
            ]),
            'overallLevel' => AbilityAssessment::classify((float) $attempt->score)['level'],
            'attitude' => $attempt->attitudeSummary(),
            'preAttitude' => $preTestAttempt?->attitudeSummary(),
            'report' => $report->build($user),
        ]);
    }

    private function postTest(): Test
    {
        return Test::query()
            ->where('kind', Test::KIND_POST_TEST)
            ->where('is_active', true)
            ->firstOrFail();
    }

    private function attempt(User $user, Test $test, string $status): ?TestAttempt
    {
        return TestAttempt::query()
            ->where('user_id', $user->id)
            ->where('test_id', $test->id)
            ->where('status', $status)
            ->latest('id')
            ->first();
    }
}
