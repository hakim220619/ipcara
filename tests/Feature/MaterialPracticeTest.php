<?php

namespace Tests\Feature;

use App\Models\Material;
use App\Models\MaterialPracticeAnswer;
use App\Models\MaterialPracticeAttempt;
use App\Models\MaterialProgress;
use App\Models\Question;
use App\Models\Test as TestModel;
use App\Models\TestAttempt;
use App\Models\Topic;
use App\Models\User;
use App\Services\PreTestGrader;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class MaterialPracticeTest extends TestCase
{
    use RefreshDatabase;

    private User $mahasiswa;

    private Material $material;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->mahasiswa = User::query()->where('email', 'mahasiswa@seruni-ipc.test')->firstOrFail();
        $this->material = Topic::query()->where('code', 'M1')->firstOrFail()->materials()->where('is_published', true)->firstOrFail();

        $preTest = TestModel::query()->where('kind', TestModel::KIND_PRE_TEST)->firstOrFail();
        $attempt = TestAttempt::query()->create([
            'user_id' => $this->mahasiswa->id,
            'test_id' => $preTest->id,
            'started_at' => now()->subHour(),
        ]);
        app(PreTestGrader::class)->grade($attempt, collect());
    }

    private function currentAttempt(): MaterialPracticeAttempt
    {
        return MaterialPracticeAttempt::query()->where('user_id', $this->mahasiswa->id)->latest('id')->firstOrFail();
    }

    /**
     * Jawab soal ronde berjalan; $correct = jumlah soal (dari awal) yang dijawab benar.
     */
    private function answerRound(int $correct): MaterialPracticeAttempt
    {
        $attempt = $this->currentAttempt();

        foreach ($attempt->question_ids as $i => $questionId) {
            $options = Question::query()->findOrFail($questionId)->options;
            $option = $i < $correct ? $options->firstWhere('is_correct', true) : $options->firstWhere('is_correct', false);

            $this->post(route('materi.latihan.answer', $this->material), [
                'question_id' => $questionId,
                'option_id' => $option->id,
                'time_spent' => 12,
            ]);
        }

        $this->post(route('materi.latihan.finish', $this->material))
            ->assertRedirect(route('materi.latihan.result', [$this->material, $attempt]));

        return $attempt->refresh();
    }

    private function startNext(): MaterialPracticeAttempt
    {
        $this->post(route('materi.latihan.start', $this->material))->assertRedirect(route('materi.latihan.take', $this->material));

        return $this->currentAttempt();
    }

    #[Test]
    public function setiap_modul_memiliki_soal_latihan_pengertian_dan_kasus(): void
    {
        $materials = Material::query()->where('is_published', true)->with('indicators.questions')->get();

        $this->assertCount(13, $materials);
        $this->assertSame(26, $materials->sum(fn (Material $m) => $m->practiceQuestions()->count()));

        foreach ($materials as $material) {
            $this->assertCount(2, $material->indicators);
            $this->assertStringStartsWith('Soal pengertian', $material->indicators[0]->description);
            $this->assertStringStartsWith('Soal kasus', $material->indicators[1]->description);
            $this->assertNotEmpty($material->references);

            foreach ($material->indicators as $indicator) {
                $question = $indicator->questions->sole();
                $this->assertSame('utama', $question->practice_role);
                $this->assertNotNull($question->explanation);
                $this->assertNotNull($question->source);
            }
        }
    }

    #[Test]
    public function menyelesaikan_materi_langsung_menampilkan_2_soal_latihan_dengan_umpan_balik(): void
    {
        $this->actingAs($this->mahasiswa)
            ->post(route('materi.complete', $this->material))
            ->assertRedirect(route('materi.latihan.take', $this->material));

        $attempt = $this->currentAttempt();
        $this->assertSame('utama', $attempt->round);
        $this->assertCount(2, $attempt->question_ids);

        $this->get(route('materi.latihan.take', $this->material))
            ->assertInertia(fn (Assert $page) => $page
                ->component('materi/latihan/Take')
                ->has('questions', 2)
                ->where('questions.0.feedback', null)
                ->missing('questions.0.options.0.is_correct'));

        $questionId = $attempt->question_ids[0];
        $wrong = Question::query()->findOrFail($questionId)->options->firstWhere('is_correct', false);
        $this->post(route('materi.latihan.answer', $this->material), ['question_id' => $questionId, 'option_id' => $wrong->id, 'time_spent' => 20]);

        $this->get(route('materi.latihan.take', $this->material))
            ->assertInertia(fn (Assert $page) => $page
                ->where('questions.0.feedback.is_correct', false)
                ->where('questions.0.feedback.chosen_option_id', $wrong->id)
                ->whereNot('questions.0.feedback.explanation', null)
                ->whereNot('questions.0.feedback.source', null));

        // Data yang disimpan: mahasiswa, materi, soal, jawaban, benar/salah, waktu.
        $this->assertDatabaseHas('material_practice_answers', [
            'user_id' => $this->mahasiswa->id,
            'material_id' => $this->material->id,
            'question_id' => $questionId,
            'question_option_id' => $wrong->id,
            'is_correct' => false,
            'time_spent_seconds' => 20,
        ]);

        // Belum semua dijawab: skor belum dihitung.
        $this->post(route('materi.latihan.finish', $this->material))->assertRedirect(route('materi.latihan.take', $this->material));
        $this->assertSame('in_progress', $attempt->refresh()->status);
    }

    #[Test]
    public function dua_benar_mencapai_mastery_dan_lanjut_ke_materi_wajib_berikutnya(): void
    {
        $this->actingAs($this->mahasiswa)->post(route('materi.complete', $this->material));
        $attempt = $this->answerRound(2);

        $this->assertSame('mastery', $attempt->outcome);
        $this->assertEquals(100.0, (float) $attempt->score);
        $this->assertNotNull($attempt->duration_seconds);

        $progress = MaterialProgress::query()->where('user_id', $this->mahasiswa->id)->where('material_id', $this->material->id)->firstOrFail();
        $this->assertSame('mastery', $progress->mastery_status);
        $this->assertSame(1, $progress->practice_attempts);
        $this->assertNotNull($progress->mastered_at);

        // Materi wajib berikutnya sesuai urutan prioritas (pre-test kosong → M1, M2, ...).
        $next = Topic::query()->where('code', 'M2')->firstOrFail()->materials()->where('is_published', true)->firstOrFail();
        $this->get(route('materi.latihan.result', [$this->material, $attempt]))
            ->assertInertia(fn (Assert $page) => $page
                ->component('materi/latihan/Result')
                ->where('result.outcome', 'mastery')
                ->where('next.type', 'materi')
                ->where('next.slug', $next->slug));

        // Materi yang sudah mastery tidak otomatis masuk latihan lagi.
        $this->post(route('materi.complete', $this->material))->assertRedirect();
        $this->assertSame(1, MaterialPracticeAttempt::query()->count());
    }

    #[Test]
    public function skor_di_bawah_80_masuk_remedial_loop_dengan_soal_yang_sama(): void
    {
        $this->actingAs($this->mahasiswa)->post(route('materi.complete', $this->material));
        $utama = $this->answerRound(1);

        // 1 dari 2 benar = 50 (< 80): kembali ke materi, lalu ulangi latihan.
        $this->assertSame('remedial', $utama->outcome);
        $this->assertEquals(50.0, (float) $utama->score);
        $this->assertSame('remedial', MaterialProgress::query()->where('material_id', $this->material->id)->value('mastery_status'));

        $this->get(route('materi.latihan.result', [$this->material, $utama]))
            ->assertInertia(fn (Assert $page) => $page
                ->where('result.outcome', 'remedial')
                ->where('result.next_count', 2)
                ->has('focus', 1)
                ->whereNot('focus.0.anchor', null));

        $this->get(route('materi.show', $this->material))
            ->assertInertia(fn (Assert $page) => $page
                ->where('practice.next_round', 'remedial')
                ->where('practice.next_count', 2)
                ->etc());

        $remedial = $this->startNext();
        $this->assertSame('remedial', $remedial->round);
        $this->assertSame($utama->question_ids, $remedial->question_ids);

        $this->assertSame('mastery', $this->answerRound(2)->outcome);
        $this->assertSame('mastery', MaterialProgress::query()->where('material_id', $this->material->id)->value('mastery_status'));
    }

    #[Test]
    public function post_test_terkunci_sampai_semua_materi_mastery_dan_latihan_tidak_mengubah_post_test(): void
    {
        $this->actingAs($this->mahasiswa);

        $this->mahasiswa->requiredMaterialIds()->each(fn ($id) => MaterialProgress::query()->updateOrCreate(
            ['user_id' => $this->mahasiswa->id, 'material_id' => $id],
            ['status' => 'selesai', 'progress_percent' => 100, 'completed_at' => now()],
        ));
        $this->assertFalse($this->mahasiswa->canTakePostTest());

        MaterialProgress::query()->update(['mastery_status' => 'mastery']);
        $this->assertTrue($this->mahasiswa->canTakePostTest());

        $this->post(route('post-test.start'))->assertRedirect(route('post-test.take'));
        $this->post(route('post-test.submit'), ['answers' => []]);

        $postAttempt = TestAttempt::query()->whereHas('test', fn ($q) => $q->where('kind', TestModel::KIND_POST_TEST))->firstOrFail();
        $this->assertEquals(0.0, (float) $postAttempt->score);

        $this->post(route('materi.latihan.start', $this->material));
        $this->answerRound(2);
        $this->assertEquals(0.0, (float) $postAttempt->refresh()->score);

        $this->get(route('post-test.result'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('post-test/Result')
                ->has('topics', 9)
                ->has('criteria')
                ->where('result.pre_percent', 0)
                ->where('report.postTest.score', 0)
                ->where('report.practice.mastered', 13)
                ->where('report.practice.attempts', 1)
                ->has('report.practice.materials', 13)
                ->has('report.topics', 9)
                ->where('report.conclusion.verdict', 'Perlu Peningkatan')
                ->where('report.conclusion.tone', 'low')
                ->where('report.conclusion.recommendation', fn ($text) => str_contains($text, 'Pelajari kembali topik'))
                ->has('report.conclusion.points'));
    }

    #[Test]
    public function hasil_latihan_mahasiswa_lain_tidak_dapat_dibuka(): void
    {
        $this->actingAs($this->mahasiswa)->post(route('materi.complete', $this->material));
        $attempt = $this->answerRound(2);

        $admin = User::query()->where('role', 'admin')->firstOrFail();
        $this->actingAs($admin)->get(route('materi.latihan.result', [$this->material, $attempt]))->assertNotFound();
        $this->assertSame(2, MaterialPracticeAnswer::query()->count());
    }

    #[Test]
    public function admin_dapat_menambah_soal_latihan_materi(): void
    {
        $admin = User::query()->where('role', 'admin')->firstOrFail();
        $indicator = $this->material->indicators()->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.questions.index', ['tes' => 'latihan']))
            ->assertInertia(fn (Assert $page) => $page->where('latihanCount', 26));

        $this->post(route('admin.questions.store'), [
            'topic_id' => $this->material->topic_id,
            'difficulty' => 'mudah',
            'question_text' => 'Soal latihan tambahan',
            'explanation' => 'Pembahasan.',
            'options' => ['A', 'B', 'C', 'D'],
            'correct_option' => 1,
            'is_active' => true,
            'in_pre_test' => false,
            'practice_role' => 'penguatan',
            'material_id' => $this->material->id,
            'indicator_id' => $indicator->id,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('questions', [
            'question_text' => 'Soal latihan tambahan',
            'material_id' => $this->material->id,
            'indicator_id' => $indicator->id,
            'practice_role' => 'penguatan',
        ]);

        // Indikator harus milik materi yang dipilih.
        $otherIndicator = Material::query()->whereKeyNot($this->material->id)->firstOrFail()->indicators()->firstOrFail();
        $this->post(route('admin.questions.store'), [
            'topic_id' => $this->material->topic_id,
            'difficulty' => 'mudah',
            'question_text' => 'Soal salah indikator',
            'options' => ['A', 'B', 'C', 'D'],
            'correct_option' => 1,
            'practice_role' => 'utama',
            'material_id' => $this->material->id,
            'indicator_id' => $otherIndicator->id,
        ])->assertSessionHasErrors('indicator_id');
    }
}
