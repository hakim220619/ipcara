<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\QuestionRequest;
use App\Models\Material;
use App\Models\Question;
use App\Models\Test;
use App\Models\Topic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class QuestionController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $request->only(['search', 'topic', 'difficulty', 'tes']);
        $preTestQuestionIds = $this->testQuestionIds(Test::KIND_PRE_TEST);
        $postTestQuestionIds = $this->testQuestionIds(Test::KIND_POST_TEST);

        $questions = Question::query()
            ->with(['topic:id,title,code', 'topics:id,code', 'material:id,title', 'correctOption:id,question_id,label'])
            ->when($filters['search'] ?? null, fn ($q, $search) => $q->where('question_text', 'like', "%{$search}%"))
            ->when($filters['topic'] ?? null, fn ($q, $topic) => $q->where('topic_id', $topic))
            ->when($filters['difficulty'] ?? null, fn ($q, $difficulty) => $q->where('difficulty', $difficulty))
            ->when(in_array($filters['tes'] ?? null, [Test::KIND_PRE_TEST, Test::KIND_POST_TEST], true), fn ($q) => $q
                ->whereHas('tests', fn ($t) => $t->where('kind', $filters['tes'])))
            ->when(($filters['tes'] ?? null) === 'latihan', fn ($q) => $q->whereNotNull('practice_role'))
            ->orderBy('topic_id')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString()
            ->through(fn (Question $q) => [
                'id' => $q->id,
                'question_text' => $q->question_text,
                'topic' => $q->isAttitude() ? 'Sikap ASPS · '.$q->subscale : $q->topic?->title,
                'modules' => $q->topics->pluck('code')->implode(', '),
                'type' => $q->type,
                'difficulty' => $q->difficulty,
                'correct' => $q->correctOption?->label,
                'is_active' => $q->is_active,
                'in_pre_test' => $preTestQuestionIds->contains($q->id),
                'in_post_test' => $postTestQuestionIds->contains($q->id),
                'practice_role' => $q->practice_role,
                'material' => $q->material?->title,
            ]);

        return Inertia::render('admin/soal/Index', [
            'questions' => $questions,
            'topics' => $this->topics(),
            'filters' => $filters,
            'preTestCount' => $preTestQuestionIds->count(),
            'postTestCount' => $postTestQuestionIds->count(),
            'latihanCount' => Question::query()->whereNotNull('practice_role')->count(),
        ]);
    }

    public function create(Request $request): Response
    {
        return Inertia::render('admin/soal/Form', [
            'question' => null,
            'topics' => $this->topics(),
            'materials' => $this->materials(),
            'tes' => $request->query('tes'),
        ]);
    }

    public function store(QuestionRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $question = Question::query()->create([
                ...$this->questionFields($request),
                'is_active' => $request->boolean('is_active', true),
                'created_by' => $request->user()->id,
            ]);

            $this->syncContent($question, $request);
            $this->syncTest($question, Test::KIND_PRE_TEST, $request->boolean('in_pre_test', true));
            $this->syncTest($question, Test::KIND_POST_TEST, $request->boolean('in_post_test'));
        });

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Soal berhasil ditambahkan.']);

        return $this->backToIndex($request);
    }

    public function edit(Request $request, Question $question): Response
    {
        $question->load('options', 'topics:id');

        return Inertia::render('admin/soal/Form', [
            'question' => [
                'id' => $question->id,
                'type' => $question->type,
                'topic_id' => $question->topic_id,
                'module_ids' => $question->topics->pluck('id')->reject(fn ($id) => $id === $question->topic_id)->values(),
                'subscale' => $question->subscale,
                'is_reverse' => $question->is_reverse,
                'difficulty' => $question->difficulty,
                'question_text' => $question->question_text,
                'explanation' => $question->explanation,
                'source' => $question->source,
                'is_active' => $question->is_active,
                'in_pre_test' => $this->testQuestionIds(Test::KIND_PRE_TEST)->contains($question->id),
                'in_post_test' => $this->testQuestionIds(Test::KIND_POST_TEST)->contains($question->id),
                'material_id' => $question->material_id,
                'indicator_id' => $question->indicator_id,
                'practice_role' => $question->practice_role,
                'options' => $question->isAttitude()
                    ? ['', '', '', '']
                    : $question->options->pluck('option_text')->pad(4, '')->take(4)->values(),
                'correct_option' => max(0, (int) $question->options->search(fn ($o) => $o->is_correct)),
            ],
            'topics' => $this->topics(),
            'materials' => $this->materials(),
            'tes' => $request->query('tes'),
        ]);
    }

    public function update(QuestionRequest $request, Question $question): RedirectResponse
    {
        DB::transaction(function () use ($request, $question) {
            $question->update([
                ...$this->questionFields($request),
                'is_active' => $request->boolean('is_active'),
            ]);

            $this->syncContent($question, $request);
            $this->syncTest($question, Test::KIND_PRE_TEST, $request->boolean('in_pre_test'));
            $this->syncTest($question, Test::KIND_POST_TEST, $request->boolean('in_post_test'));
        });

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Soal berhasil diperbarui.']);

        return $this->backToIndex($request);
    }

    public function destroy(Question $question): RedirectResponse
    {
        $question->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Soal berhasil dihapus.']);

        return back();
    }

    /**
     * @return array<string, mixed>
     */
    private function questionFields(QuestionRequest $request): array
    {
        if ($request->validated('type') === Question::TYPE_ATTITUDE) {
            return [
                'type' => Question::TYPE_ATTITUDE,
                'topic_id' => null,
                'dimension' => 'sikap',
                'subscale' => $request->validated('subscale'),
                'is_reverse' => $request->boolean('is_reverse'),
                'difficulty' => 'sedang',
                'question_text' => $request->validated('question_text'),
                'explanation' => null,
                'source' => $request->validated('source'),
                'points' => 0,
                'material_id' => null,
                'indicator_id' => null,
                'practice_role' => null,
            ];
        }

        return [
            ...$request->safe()->only(['topic_id', 'difficulty', 'question_text', 'explanation', 'source']),
            ...$this->practiceFields($request),
            'type' => 'pilihan_ganda',
            'subscale' => null,
            'is_reverse' => false,
        ];
    }

    /**
     * Pilihan jawaban dan pemetaan modul. Soal sikap memakai skala 1–5; soal pengetahuan memakai A–D
     * dan dipetakan ke topik utama serta modul tambahan.
     */
    private function syncContent(Question $question, QuestionRequest $request): void
    {
        if ($question->isAttitude()) {
            $scale = ['Sangat Tidak Setuju', 'Tidak Setuju', 'Ragu-Ragu/Netral', 'Setuju', 'Sangat Setuju'];

            foreach ($scale as $idx => $text) {
                $question->options()->updateOrCreate(
                    ['label' => (string) ($idx + 1)],
                    ['option_text' => $text, 'is_correct' => false, 'order' => $idx + 1],
                );
            }

            $question->options()->whereNotIn('label', ['1', '2', '3', '4', '5'])->delete();
            $question->topics()->sync([]);

            return;
        }

        $this->syncOptions($question, $request->validated('options'), (int) $request->validated('correct_option'));
        $question->topics()->sync(
            collect([$question->topic_id])->concat($request->validated('module_ids') ?? [])->filter()->unique()->values()->all(),
        );
    }

    /**
     * Opsi diperbarui per label (A–D) agar jawaban mahasiswa yang lama tetap terhubung.
     *
     * @param  list<string>  $options
     */
    private function syncOptions(Question $question, array $options, int $correct): void
    {
        foreach (array_values($options) as $idx => $text) {
            $question->options()->updateOrCreate(
                ['label' => chr(65 + $idx)],
                ['option_text' => $text, 'is_correct' => $idx === $correct, 'order' => $idx + 1],
            );
        }

        $question->options()->whereNotIn('label', ['A', 'B', 'C', 'D'])->delete();
    }

    private function syncTest(Question $question, string $kind, bool $include): void
    {
        $test = $this->test($kind);

        if (! $test) {
            return;
        }

        $attached = $test->questions()->whereKey($question->id)->exists();

        if ($include && ! $attached) {
            $nextOrder = (int) DB::table('test_questions')->where('test_id', $test->id)->max('order') + 1;
            $test->questions()->attach($question->id, ['order' => $nextOrder]);
        } elseif (! $include && $attached) {
            $test->questions()->detach($question->id);
        }
    }

    /**
     * Soal latihan materi: terikat pada materi, indikator kompetensi, dan perannya (utama/penguatan/remedial).
     *
     * @return array{material_id: int|null, indicator_id: int|null, practice_role: string|null}
     */
    private function practiceFields(QuestionRequest $request): array
    {
        $role = $request->validated('practice_role');

        return [
            'material_id' => $request->validated('material_id'),
            'indicator_id' => $role ? (int) $request->validated('indicator_id') : null,
            'practice_role' => $role ?: null,
        ];
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function materials(): Collection
    {
        return Material::query()
            ->with('indicators:id,material_id,description,order')
            ->orderBy('topic_id')
            ->orderBy('order')
            ->get(['id', 'topic_id', 'title'])
            ->map(fn (Material $m) => [
                'id' => $m->id,
                'topic_id' => $m->topic_id,
                'title' => $m->title,
                'indicators' => $m->indicators->map(fn ($i) => ['id' => $i->id, 'description' => $i->description]),
            ]);
    }

    private function test(string $kind): ?Test
    {
        return Test::query()->where('kind', $kind)->first();
    }

    /**
     * @return Collection<int, int>
     */
    private function testQuestionIds(string $kind): Collection
    {
        return DB::table('test_questions')
            ->join('tests', 'tests.id', '=', 'test_questions.test_id')
            ->where('tests.kind', $kind)
            ->pluck('test_questions.question_id')
            ->unique()
            ->values();
    }

    /**
     * Kembali ke tab bank soal asal (semua / pre-test / post-test).
     */
    private function backToIndex(Request $request): RedirectResponse
    {
        return to_route('admin.questions.index', array_filter(['tes' => $request->input('tes')]));
    }

    /**
     * @return Collection<int, array{id: int, title: string}>
     */
    private function topics()
    {
        return Topic::query()->orderBy('order')->get(['id', 'code', 'title'])->map(fn (Topic $t) => [
            'id' => $t->id,
            'title' => $t->code.' · '.$t->title,
        ]);
    }
}
