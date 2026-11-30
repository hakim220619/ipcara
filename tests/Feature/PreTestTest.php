<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\Test as TestModel;
use App\Models\TestAttempt;
use App\Models\Topic;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
    }

    #[Test]
    public function pre_test_berisi_55_soal_dari_11_kewaspadaan_standar(): void
    {
        $preTest = TestModel::query()->where('kind', TestModel::KIND_PRE_TEST)->firstOrFail();

        $this->assertSame(55, $preTest->questions()->count());
        $this->assertSame([
            'Hand Hygiene', 'Penggunaan APD', 'Pengelolaan Peralatan Perawatan Pasien', 'Pengendalian Lingkungan',
            'Pengelolaan Limbah', 'Pengelolaan Linen', 'Perlindungan Kesehatan Petugas', 'Penempatan Pasien',
            'Etika Batuk', 'Praktik Penyuntikan yang Aman', 'Pungsi Lumbal yang Aman',
        ], $this->preTestTopics()->pluck('title')->all());

        // Tiap kewaspadaan standar: 2 soal pengetahuan + 3 soal keterampilan.
        foreach ($preTest->questions()->get()->groupBy('topic_id') as $questions) {
            $this->assertSame(['keterampilan' => 3, 'pengetahuan' => 2], $questions->countBy('dimension')->sortKeys()->all());
        }

        $this->assertSame(0, Question::query()->whereDoesntHave('options', fn ($q) => $q->where('is_correct', true))->count());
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
                ->where('test.question_count', 55)
                ->has('test.topics', 11)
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
                ->has('questions', 55)
                ->has('questions.0.options', 4)
                ->missing('questions.0.options.0.is_correct')
                ->whereNot('deadline', null)
                ->etc());

        // Soal tidak diacak: urut per topik sesuai nomor soal pre-test.
        $order = collect($this->get(route('pre-test.take'))->inertiaProps('questions'));
        $preTest = TestModel::query()->where('kind', TestModel::KIND_PRE_TEST)->firstOrFail();
        $this->assertSame($preTest->questions()->pluck('questions.id')->all(), $order->pluck('id')->all());
        $this->assertSame('Hand Hygiene', $order->first()['topic']);
        $this->assertSame('Pungsi Lumbal yang Aman', $order->last()['topic']);
    }

    #[Test]
    public function mengirim_jawaban_menghitung_skor_persentase_dan_rekomendasi(): void
    {
        $this->actingAs($this->mahasiswa)->post(route('pre-test.start'));

        $topics = $this->preTestTopics();
        $strongTopicIds = $topics->take(2)->pluck('id');

        $answers = Question::query()->with('options')->get()->mapWithKeys(fn (Question $q) => [
            $q->id => $q->options->firstWhere('is_correct', $strongTopicIds->contains($q->topic_id))->id,
        ]);

        $this->post(route('pre-test.submit'), ['answers' => $answers->all()])
            ->assertRedirect(route('pre-test.result'));

        $attempt = TestAttempt::query()->where('user_id', $this->mahasiswa->id)->firstOrFail();
        $this->assertSame('completed', $attempt->status);
        $this->assertSame(10, $attempt->correct_count);
        $this->assertEquals(18.18, (float) $attempt->score);
        $this->assertFalse($attempt->is_passed);

        $this->assertSame(11, $this->mahasiswa->abilityAssessments()->count());
        // Rekomendasi hanya untuk topik lemah yang sudah memiliki materi: Pengelolaan Limbah dan Etika Batuk.
        // Pengetahuan dan keterampilan sama-sama salah → materi dasar (pengetahuan) + materi kasus (keterampilan).
        $recommendations = $this->mahasiswa->recommendations()->with('material', 'topic')->get();
        $this->assertEqualsCanonicalizing(['Pengelolaan Limbah', 'Pengelolaan Limbah', 'Etika Batuk', 'Etika Batuk'], $recommendations->pluck('topic.title')->all());
        foreach ($recommendations->groupBy('topic_id') as $perTopic) {
            $this->assertEqualsCanonicalizing(['dasar', 'lanjut'], $perTopic->pluck('material.level')->all());
            $this->assertContains('kasus', $perTopic->pluck('material.type')->all());
        }

        $this->get(route('pre-test.result'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('pre-test/Result')
                ->where('result.correct', 10)
                ->where('result.total', 55)
                ->where('result.percent', 18.18)
                ->where('result.total_points', 200)
                ->where('result.max_points', 1100)
                ->has('topics', 11)
                ->where('topics.0.title', 'Hand Hygiene')
                ->where('topics.0.percent', 100)
                ->where('topics.0.recommended', false)
                ->where('topics.1.score', 100)
                ->where('topics.2.percent', 0)
                ->where('topics.2.recommended', true));

        $this->get(route('materi.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('materi/Index')
                ->has('topics', 5)
                ->where('topics.0.recommended', true)
                ->where('topics.1.recommended', true)
                ->where('topics.2.recommended', false));

        $this->get(route('materi.show', $topics->first()->materials()->first()))->assertOk();
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('preTestDone', true)
                ->where('preTestSummary.correct', 10)
                ->where('preTestSummary.total', 55)
                ->etc());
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

    #[Test]
    public function adaptive_learning_mengelompokkan_topik_berdasarkan_nilai_pre_test(): void
    {
        $this->actingAs($this->mahasiswa)->post(route('pre-test.start'));

        $preTest = TestModel::query()->where('kind', TestModel::KIND_PRE_TEST)->firstOrFail();
        $topics = $this->preTestTopics()->keyBy('title');
        // Jumlah jawaban benar per topik (dari 5 soal); topik lain dijawab benar semua.
        $correctPerTopic = $topics->map(fn () => 5)->merge([
            'Penggunaan APD' => 4,          // 80%
            'Pengelolaan Limbah' => 3,      // 60%
            'Pengendalian Lingkungan' => 2, // 40%, belum ada materi
            'Etika Batuk' => 0,             // 0%
        ])->mapWithKeys(fn (int $n, string $title) => [$topics[$title]->id => $n])->all();

        $answers = [];
        foreach ($preTest->questions()->with('options')->get()->groupBy('topic_id') as $topicId => $questions) {
            foreach ($questions->values() as $i => $question) {
                $answers[$question->id] = $question->options->firstWhere('is_correct', $i < $correctPerTopic[$topicId])->id;
            }
        }

        $this->post(route('pre-test.submit'), ['answers' => $answers]);

        $assessments = $this->mahasiswa->abilityAssessments()->with('topic')->get()->keyBy('topic.title');
        $levels = $assessments->map->level;
        // 5/5 sudah dikuasai, 3–4/5 perlu penguatan, 0–2/5 perlu dipelajari.
        $this->assertSame('tinggi', $levels['Hand Hygiene']);
        $this->assertSame('sedang', $levels['Penggunaan APD']);
        $this->assertSame('sedang', $levels['Pengelolaan Limbah']);
        $this->assertSame('rendah', $levels['Pengendalian Lingkungan']);
        $this->assertSame('rendah', $levels['Etika Batuk']);

        // Profil dimensi: soal pengetahuan (2) dijawab lebih dulu, lalu keterampilan (3).
        $this->assertSame(['pengetahuan' => ['correct' => 2, 'total' => 2], 'keterampilan' => ['correct' => 2, 'total' => 3]], $assessments['Penggunaan APD']->detail['dimensions']);
        $this->assertSame('keterampilan', $assessments['Penggunaan APD']->detail['focus']);
        $this->assertSame('keterampilan', $assessments['Pengelolaan Limbah']->detail['focus']);
        $this->assertSame('keduanya', $assessments['Etika Batuk']->detail['focus']);
        $this->assertNull($assessments['Hand Hygiene']->detail['focus']);

        // Prioritas dari nilai terendah. Keterampilan lemah → materi simulasi/kasus; keduanya lemah → materi dasar + kasus.
        $recommendations = $this->mahasiswa->recommendations()->with('material')->orderBy('priority')->get();
        $this->assertSame(
            [$topics['Etika Batuk']->id, $topics['Etika Batuk']->id, $topics['Pengelolaan Limbah']->id, $topics['Penggunaan APD']->id],
            $recommendations->pluck('topic_id')->all(),
        );
        $this->assertSame(['teks', 'kasus', 'kasus', 'kasus'], $recommendations->pluck('material.type')->all());
        $this->assertSame('dasar', $recommendations[0]->material->level);
        $this->assertStringStartsWith('Perlu dipelajari', $recommendations[0]->reason);
        $this->assertStringEndsWith('penguatan pengetahuan', $recommendations[0]->reason);
        $this->assertStringStartsWith('Perlu penguatan', $recommendations[3]->reason);
        $this->assertStringEndsWith('penguatan keterampilan (simulasi/kasus tindakan)', $recommendations[3]->reason);

        $this->get(route('pre-test.result'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('criteria.0.label', 'Perlu dipelajari')
                ->where('criteria.1.label', 'Perlu penguatan')
                ->where('criteria.2.label', 'Sudah dikuasai')
                ->where('topics.0.level', 'tinggi')
                ->where('topics.0.recommended', false)
                ->where('topics.0.focus', null)
                ->where('topics.1.level', 'sedang')
                ->where('topics.1.recommended', true)
                ->where('topics.1.focus', 'keterampilan')
                ->where('topics.1.dimensions.keterampilan.correct', 2)
                ->where('topics.8.focus', 'keduanya')
                ->where('topics.8.start_material.slug', $recommendations[0]->material->slug)
                ->where('topics.3.start_material', null)
                ->whereNot('topics.0.start_material', null));

        $this->get(route('materi.index'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('topics.0.category', 'rendah')
                ->where('topics.0.title', 'Etika Batuk')
                ->where('topics.1.category', 'sedang')
                ->where('topics.2.title', 'Penggunaan APD')
                ->where('topics.4.category', 'tinggi'));
    }

    /**
     * Topik yang diujikan di pre-test, sesuai urutan kewaspadaan standar.
     *
     * @return Collection<int, Topic>
     */
    private function preTestTopics(): Collection
    {
        return Topic::query()->whereHas('questions.tests', fn ($q) => $q->where('kind', TestModel::KIND_PRE_TEST))->orderBy('order')->get();
    }
}
