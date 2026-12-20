<?php

namespace Tests\Feature;

use App\Models\Material;
use App\Models\MaterialProgress;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class MateriTest extends TestCase
{
    use RefreshDatabase;

    private User $mahasiswa;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->mahasiswa = User::query()->where('email', 'mahasiswa@seruni-ipc.test')->firstOrFail();
        $this->mahasiswa->update(['pernah_pembelajaran_ppi' => true, 'pernah_praktik_rs' => false]);

        $this->actingAs($this->mahasiswa)->post(route('pre-test.start'));
        $this->post(route('pre-test.submit'), ['answers' => []]);
        auth()->logout();
    }

    #[Test]
    public function dashboard_menampilkan_statistik_dan_modul_ppi(): void
    {
        $this->actingAs($this->mahasiswa)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard')
                ->has('stats', fn (Assert $stats) => $stats
                    ->where('preTestDone', true)
                    ->etc())
                ->where('progress.total', 13)
                ->has('materials', 13)
                ->where('materials.0.status', 'belum')
                ->whereNot('nextMaterial', null)
                ->etc());
    }

    #[Test]
    public function daftar_materi_dikelompokkan_per_topik(): void
    {
        $this->actingAs($this->mahasiswa)
            ->get(route('materi.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('materi/Index')
                ->has('topics', 13)
                ->where('topics.0.code', 'M1')
                ->has('topics.0.materials', 1));
    }

    #[Test]
    public function membuka_materi_menandai_progres_dan_mencatat_aktivitas(): void
    {
        $material = Material::query()->firstOrFail();

        $this->actingAs($this->mahasiswa)
            ->get(route('materi.show', $material))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('materi/Show')
                ->where('material.id', $material->id)
                ->where('progress.status', 'sedang')
                ->missing('material.estimated_minutes')
                // Sitasi angka kecil di teks (dinomori otomatis), gambar ilustrasi, dan daftar pustaka ringkas.
                ->where('material.content', fn (string $html) => str_contains($html, '<sup>1</sup>')
                    && str_contains($html, '/images/materi/rantai-infeksi.jpg')
                    && ! str_contains($html, '{{cite'))
                ->has('material.references', 13)
                ->where('material.references.1', fn (string $ref) => str_contains($ref, 'Permenkes No. 27 Tahun 2017'))
                ->etc());

        $this->assertDatabaseHas('learning_activities', [
            'user_id' => $this->mahasiswa->id,
            'activity_type' => 'buka_materi',
            'subject_id' => $material->id,
        ]);
    }

    #[Test]
    public function menandai_materi_selesai_memperbarui_progres(): void
    {
        $material = Material::query()->firstOrFail();

        $this->actingAs($this->mahasiswa)
            ->post(route('materi.complete', $material))
            ->assertRedirect();

        $this->assertSame('selesai', MaterialProgress::query()
            ->where('user_id', $this->mahasiswa->id)
            ->where('material_id', $material->id)
            ->value('status'));
    }

    #[Test]
    public function tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('materi.index'))->assertRedirect(route('login'));
    }
}
