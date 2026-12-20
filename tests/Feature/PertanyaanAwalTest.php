<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PertanyaanAwalTest extends TestCase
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
    public function pertanyaan_awal_muncul_sebelum_pre_test(): void
    {
        $this->assertTrue($this->mahasiswa->needsInitialSurvey());
        $this->actingAs($this->mahasiswa);

        $this->get(route('pre-test.index'))->assertRedirect(route('pertanyaan-awal.show'));
        $this->post(route('pre-test.start'))->assertRedirect(route('pertanyaan-awal.show'));
        $this->get(route('dashboard'))->assertRedirect(route('pre-test.index'));

        $this->get(route('pertanyaan-awal.show'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('pertanyaan-awal/Index'));
    }

    #[Test]
    public function jawaban_disimpan_lalu_lanjut_ke_pre_test(): void
    {
        $this->actingAs($this->mahasiswa)
            ->post(route('pertanyaan-awal.store'), [])
            ->assertSessionHasErrors(['pernah_pembelajaran_ppi', 'pernah_praktik_rs']);

        $this->post(route('pertanyaan-awal.store'), [
            'pernah_pembelajaran_ppi' => true,
            'pernah_praktik_rs' => false,
        ])->assertRedirect(route('pre-test.index'));

        $this->mahasiswa->refresh();
        $this->assertTrue($this->mahasiswa->pernah_pembelajaran_ppi);
        $this->assertFalse($this->mahasiswa->pernah_praktik_rs);
        $this->assertFalse($this->mahasiswa->needsInitialSurvey());

        // Sudah dijawab: halaman pertanyaan awal tidak muncul lagi.
        $this->get(route('pertanyaan-awal.show'))->assertRedirect(route('pre-test.index'));
        $this->get(route('pre-test.index'))->assertOk();
    }

    #[Test]
    public function admin_tidak_perlu_menjawab_pertanyaan_awal(): void
    {
        $admin = User::query()->where('role', 'admin')->firstOrFail();

        $this->assertFalse($admin->needsInitialSurvey());
    }
}
