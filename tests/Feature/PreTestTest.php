<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\Test as TestModel;
use App\Models\TestAttempt;
use App\Models\Topic;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PreTestTest extends TestCase
{
    use RefreshDatabase;

    private User $mahasiswa;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->mahasiswa = User::query()->where('email', 'mahasiswa@seruni-ipc.test')->firstOrFail();
        $this->mahasiswa->update(['pernah_pembelajaran_ppi' => true, 'pernah_praktik_rs' => false]);
    }

    #[Test]
    public function instrumen_berisi_25_soal_pengetahuan_dan_34_butir_sikap_asps(): void
    {
        $questions = $this->preTest()->questions()->with('topics:id,code')->get();
        [$attitude, $knowledge] = $questions->partition(fn (Question $q) => $q->isAttitude());

        $this->assertSame(25, $knowledge->count());
        $this->assertSame(34, $attitude->count());
        $this->assertSame(8, $attitude->where('is_reverse', true)->count());
        $this->assertSame('ABBBBDBBBBBCCBBBAABBBBCBB', $knowledge->map(fn (Question $q) => $q->options()->where('is_correct', true)->value('label'))->implode(''));

        // Soal No. 16 dipetakan ke dua modul (M9 Penempatan Pasien & M13 Kewaspadaan Transmisi).
        $this->assertEqualsCanonicalizing(['M9', 'M13'], $knowledge->values()[15]->topics->pluck('code')->all());

        // 4 komponen tanpa soal langsung = materi wajib pelengkap.
        $tagged = $knowledge->flatMap(fn (Question $q) => $q->topics->pluck('code'))->unique();
        $supplementary = Topic::query()->where('is_supplementary', true)->orderBy('order')->pluck('code');
        $this->assertSame(['M5', 'M7', 'M10', 'M12'], $supplementary->all());
        $this->assertEmpty($supplementary->intersect($tagged));
        $this->assertSame(13, Topic::query()->where('is_published', true)->count());

        // Post-test memakai butir yang sama dengan urutan yang sama.
        $postTest = TestModel::query()->where('kind', TestModel::KIND_POST_TEST)->firstOrFail();
        $this->assertSame($questions->pluck('id')->all(), $postTest->questions()->pluck('questions.id')->all());
        $this->assertSame(80, $this->preTest()->passing_score);
    }

    #[Test]
    public function mahasiswa_yang_belum_pre_test_diarahkan_ke_pre_test(): void
    {
        $this->actingAs($this->mahasiswa);

        $this->get(route('dashboard'))->assertRedirect(route('pre-test.index'));
        $this->get(route('materi.index'))->assertRedirect(route('pre-test.index'));

        $this->get(route('pre-test.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('pre-test/Index')
                ->where('test.question_count', 59)
                ->where('test.knowledge_count', 25)
                ->where('test.attitude_count', 34)
                ->has('test.topics', 9)
                ->where('test.topics.0.code', 'M1')
                ->has('test.supplementary', 4)
                ->where('inProgress', false)
                ->where('preTestDone', false));
    }

    #[Test]
    public function soal_ditampilkan_tanpa_kunci_jawaban(): void
    {
        $this->actingAs($this->mahasiswa)
            ->post(route('pre-test.start'))
            ->assertRedirect(route('pre-test.take'));

        $this->get(route('pre-test.take'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('pre-test/Take')
                ->has('questions', 59)
                ->where('questions.0.type', 'pengetahuan')
                ->has('questions.0.options', 4)
                ->missing('questions.0.options.0.is_correct')
                ->where('questions.25.type', 'sikap')
                ->where('questions.25.topic', 'Persepsi tentang Risiko')
                ->has('questions.25.options', 5)
                ->where('questions.25.options.0.label', '1')
                ->where('questions.25.options.4.text', 'Sangat Setuju')
                ->whereNot('deadline', null)
                ->etc());

        // Soal tidak diacak: Bagian I (pengetahuan No. 1–25), lalu Bagian II (sikap No. 1–34).
        $order = collect($this->get(route('pre-test.take'))->inertiaProps('questions'));
        $this->assertSame($this->preTest()->questions()->pluck('questions.id')->all(), $order->pluck('id')->all());
    }

    #[Test]
    public function jawaban_salah_menjadikan_modul_prioritas_dan_materi_pelengkap_tetap_wajib(): void
    {
        $this->actingAs($this->mahasiswa)->post(route('pre-test.start'));

        // Semua benar kecuali soal No. 1 (M1) dan No. 16 (M9 & M13); semua butir sikap dijawab 4 (Setuju).
        $this->post(route('pre-test.submit'), ['answers' => $this->answers(wrong: [1, 16], attitude: 4)])
            ->assertRedirect(route('pre-test.result'));

        $attempt = TestAttempt::query()->where('user_id', $this->mahasiswa->id)->firstOrFail();
        $this->assertSame('completed', $attempt->status);
        $this->assertSame(23, $attempt->correct_count);
        $this->assertSame(25, $attempt->total_questions);
        $this->assertEquals(92, (float) $attempt->score);
        $this->assertTrue($attempt->is_passed);
        // 26 butir positif × 4 + 8 butir hambatan (skor terbalik) × 2 = 120.
        $this->assertSame(120, $attempt->attitude_score);

        // Skor ≥ KKM tetap mempelajari modul dari soal yang salah, lalu 4 materi wajib pelengkap.
        $recommended = $this->mahasiswa->recommendations()->with('topic')->orderBy('priority')->get();
        $this->assertSame(['M1', 'M9', 'M5', 'M7', 'M10', 'M12', 'M13'], $recommended->pluck('topic.code')->all());
        $this->assertStringStartsWith('Prioritas belajar', $recommended[0]->reason);
        $this->assertStringStartsWith('Materi wajib pelengkap', $recommended[3]->reason);
        $this->assertNull($recommended[3]->ability_assessment_id);

        $this->get(route('pre-test.result'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('pre-test/Result')
                ->where('result.correct', 23)
                ->where('result.total', 25)
                ->where('result.percent', 92)
                ->where('result.is_passed', true)
                ->where('attitude.score', 120)
                ->where('attitude.min', 34)
                ->where('attitude.max', 170)
                ->has('attitude.dimensions', 5)
                ->has('modules', 13)
                ->where('modules.0.code', 'M1')
                ->where('modules.0.status', 'prioritas')
                ->where('modules.0.correct', 4)
                ->where('modules.0.total', 5)
                ->where('modules.1.status', 'dikuasai')
                ->where('modules.4.status', 'pelengkap')
                ->where('modules.8.status', 'prioritas')
                ->missing('next'));

        // Rencana belajar ditampilkan terpisah, lewat tombol "Langkah Berikutnya".
        $this->get(route('pre-test.plan'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('pre-test/Rencana')
                ->has('modules', 13)
                ->where('isPassed', true)
                ->where('next.slug', Topic::query()->where('code', 'M1')->firstOrFail()->materials()->first()->slug));

        $this->get(route('materi.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('materi/Index')
                ->has('topics', 13)
                ->where('topics.0.code', 'M1')
                ->where('topics.0.category', 'rendah')
                ->where('topics.1.code', 'M9')
                ->where('topics.2.code', 'M5')
                ->where('topics.2.supplementary', true)
                ->where('topics.2.recommended', true)
                ->where('topics.6.recommended', false)
                ->where('topics.6.category', 'tinggi')
                // Kewaspadaan Transmisi selalu paling akhir.
                ->where('topics.12.code', 'M13')
                ->where('topics.12.recommended', true)
                ->where('postTest.total', 7));

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('preTestDone', true)
                ->where('preTest.score', 92)
                ->where('progress.total', 7)
                ->etc());
    }

    #[Test]
    public function semua_benar_hanya_mewajibkan_materi_pelengkap(): void
    {
        $this->actingAs($this->mahasiswa)->post(route('pre-test.start'));
        $this->post(route('pre-test.submit'), ['answers' => $this->answers(wrong: [], attitude: 5)]);

        $attempt = TestAttempt::query()->where('user_id', $this->mahasiswa->id)->firstOrFail();
        $this->assertEquals(100, (float) $attempt->score);
        // 26 × 5 + 8 × 1 (skor terbalik) = 138.
        $this->assertSame(138, $attempt->attitude_score);

        $this->assertSame(['M5', 'M7', 'M10', 'M12'], $this->mahasiswa->recommendations()->with('topic')->orderBy('priority')->get()->pluck('topic.code')->all());
        $this->assertSame(0, $this->mahasiswa->abilityAssessments()->where('level', 'rendah')->count());
        $this->assertSame(['completed' => 0, 'total' => 4], $this->mahasiswa->materialCompletion());
    }

    #[Test]
    public function pre_test_hanya_dapat_dikerjakan_sekali(): void
    {
        $this->actingAs($this->mahasiswa)->post(route('pre-test.start'));
        $this->post(route('pre-test.submit'), ['answers' => []]);

        $this->get(route('pre-test.index'))->assertRedirect(route('pre-test.result'));
        $this->post(route('pre-test.start'))->assertRedirect(route('pre-test.result'));
        $this->post(route('pre-test.submit'), ['answers' => []])->assertRedirect(route('pre-test.index'));

        $this->assertSame(1, TestAttempt::query()->where('user_id', $this->mahasiswa->id)->count());
    }

    private function preTest(): TestModel
    {
        return TestModel::query()->where('kind', TestModel::KIND_PRE_TEST)->firstOrFail();
    }

    /**
     * Jawaban pre-test: soal pengetahuan benar kecuali nomor di $wrong, butir sikap dijawab $attitude (1–5).
     *
     * @param  list<int>  $wrong  nomor soal pengetahuan (1–25) yang dijawab salah
     * @return array<int, int>
     */
    private function answers(array $wrong, int $attitude): array
    {
        /** @var Collection<int, Question> $questions */
        $questions = $this->preTest()->questions()->with('options')->get();
        $number = 0;

        return $questions->mapWithKeys(function (Question $q) use (&$number, $wrong, $attitude) {
            if ($q->isAttitude()) {
                return [$q->id => $q->options->firstWhere('label', (string) $attitude)->id];
            }

            $number++;

            return [$q->id => $q->options->firstWhere('is_correct', ! in_array($number, $wrong, true))->id];
        })->all();
    }
}
