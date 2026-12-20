<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmitPreTestRequest;
use App\Models\Material;
use App\Models\Test;
use App\Models\TestAttempt;
use App\Models\Topic;
use App\Models\User;
use App\Services\PreTestGrader;
use App\Support\Instrument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;

class PreTestController extends Controller
{
    public function index(Request $request): Response|RedirectResponse
    {
        $test = $this->preTest();

        if ($this->attempt($request->user(), $test, 'completed')) {
            return to_route('pre-test.result');
        }

        $composition = Instrument::composition($test);

        return Inertia::render('pre-test/Index', [
            'test' => [
                'title' => $test->title,
                'description' => $test->description,
                'duration_minutes' => $test->duration_minutes,
                'passing_score' => $test->passing_score,
                'question_count' => $composition['knowledge_count'] + $composition['attitude_count'],
                ...$composition,
            ],
            'inProgress' => $this->attempt($request->user(), $test, 'in_progress') !== null,
        ]);
    }

    public function start(Request $request): RedirectResponse
    {
        $test = $this->preTest();
        $user = $request->user();

        if ($this->attempt($user, $test, 'completed')) {
            return to_route('pre-test.result');
        }

        TestAttempt::query()->firstOrCreate(
            ['user_id' => $user->id, 'test_id' => $test->id, 'status' => 'in_progress'],
            [
                'attempt_number' => 1,
                'total_questions' => $test->questions()->where('is_active', true)->count(),
                'started_at' => now(),
            ],
        );

        return to_route('pre-test.take');
    }

    public function take(Request $request): Response|RedirectResponse
    {
        $test = $this->preTest();
        $attempt = $this->attempt($request->user(), $test, 'in_progress');

        if (! $attempt) {
            return to_route('pre-test.index');
        }

        $deadline = $test->duration_minutes
            ? $attempt->started_at->copy()->addMinutes($test->duration_minutes)
            : null;

        return Inertia::render('pre-test/Take', [
            'attemptId' => $attempt->id,
            'title' => $test->title,
            'deadline' => $deadline?->toIso8601String(),
            'questions' => Instrument::questions($test, $attempt),
        ]);
    }

    public function submit(SubmitPreTestRequest $request, PreTestGrader $grader): RedirectResponse
    {
        $attempt = $this->attempt($request->user(), $this->preTest(), 'in_progress');

        if (! $attempt) {
            return to_route('pre-test.index');
        }

        $grader->grade($attempt, collect($request->validated('answers', [])));

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Pre-test selesai. Berikut hasil Anda.']);

        return to_route('pre-test.result');
    }

    public function result(Request $request): Response|RedirectResponse
    {
        $test = $this->preTest();
        $attempt = $this->attempt($request->user(), $test, 'completed');

        if (! $attempt) {
            return to_route('pre-test.index');
        }

        $modules = $this->modules($request->user(), $attempt);

        return Inertia::render('pre-test/Result', [
            'result' => [
                'correct' => $attempt->correct_count,
                'total' => $attempt->total_questions,
                'percent' => (float) $attempt->score,
                'passing_score' => $test->passing_score,
                'is_passed' => (bool) $attempt->is_passed,
                'duration_seconds' => $attempt->duration_seconds,
                'finished_at' => $attempt->finished_at?->locale('id')->isoFormat('D MMMM YYYY, HH:mm'),
            ],
            'attitude' => $attempt->attitudeSummary(),
            'modules' => $modules->values(),
        ]);
    }

    /**
     * Rencana belajar adaptif (langkah setelah hasil pre-test): modul prioritas, sudah dikuasai, dan wajib pelengkap.
     */
    public function plan(Request $request): Response|RedirectResponse
    {
        $attempt = $this->attempt($request->user(), $this->preTest(), 'completed');

        if (! $attempt) {
            return to_route('pre-test.index');
        }

        $modules = $this->modules($request->user(), $attempt);
        $next = $modules->whereNotNull('priority')->sortBy('priority')->first();

        return Inertia::render('pre-test/Rencana', [
            'modules' => $modules->values(),
            'next' => $next['material'] ?? null,
            'isPassed' => (bool) $attempt->is_passed,
        ]);
    }

    /**
     * 13 modul beserta statusnya: prioritas belajar (ada jawaban salah), sudah dikuasai, atau materi wajib pelengkap.
     *
     * @return Collection<int, array<string, mixed>>
     */
    private function modules(User $user, TestAttempt $attempt): Collection
    {
        $assessments = $attempt->abilityAssessments()->get()->keyBy('topic_id');
        $recommendations = $user->recommendations()->orderBy('priority')->get()->keyBy('topic_id');
        $materials = Material::query()
            ->where('is_published', true)
            ->orderBy('order')
            ->get(['id', 'topic_id', 'title', 'slug'])
            ->unique('topic_id')
            ->keyBy('topic_id');

        return Topic::query()
            ->where('is_published', true)
            ->orderBy('order')
            ->get(['id', 'code', 'title', 'is_supplementary'])
            ->map(function (Topic $topic) use ($assessments, $recommendations, $materials) {
                $assessment = $assessments[$topic->id] ?? null;
                $material = $materials[$topic->id] ?? null;

                return [
                    'id' => $topic->id,
                    'code' => $topic->code,
                    'title' => $topic->title,
                    'status' => match (true) {
                        $assessment !== null => $assessment->isRecommended() ? 'prioritas' : 'dikuasai',
                        $topic->is_supplementary => 'pelengkap',
                        default => 'tidak_diukur',
                    },
                    'correct' => $assessment?->detail['correct'] ?? null,
                    'total' => $assessment?->detail['total'] ?? null,
                    'priority' => $recommendations[$topic->id]->priority ?? null,
                    'material' => $material ? ['title' => $material->title, 'slug' => $material->slug] : null,
                ];
            });
    }

    private function preTest(): Test
    {
        return Test::query()
            ->where('kind', Test::KIND_PRE_TEST)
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
