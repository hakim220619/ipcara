<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ProfilMahasiswaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    #[Test]
    public function registrasi_menyimpan_nama_usia_jenis_kelamin_nim_semester_email(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Rina Kartika',
            'usia' => 19,
            'jenis_kelamin' => 'P',
            'nim' => '2025010',
            'semester' => 1,
            'email' => 'Rina.Kartika@Gmail.com',
            'password' => 'password',
        ])->assertSessionHasNoErrors();

        $user = User::query()->where('nim', '2025010')->firstOrFail();
        $this->assertSame('Rina Kartika', $user->name);
        $this->assertSame('rina.kartika@gmail.com', $user->email);
        $this->assertSame(19, $user->usia);
        $this->assertSame('P', $user->jenis_kelamin);
        $this->assertSame(1, $user->semester);
        // NIM sekaligus menjadi nama pengguna.
        $this->assertSame('2025010', $user->username);
        $this->assertTrue($user->isMahasiswa());
        $this->assertTrue($user->needsInitialSurvey());
    }

    #[Test]
    public function registrasi_wajib_lengkap_dan_semester_1_sampai_8(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Duplikat',
            'usia' => 10,
            'jenis_kelamin' => 'X',
            'email' => 'dup@kampus.ac.id', // bukan Gmail
            'nim' => '2024001',
            'semester' => 9,
            'password' => 'password',
        ])->assertSessionHasErrors(['usia', 'jenis_kelamin', 'nim', 'semester', 'email']);

        $this->post(route('register.store'), [
            'name' => 'Kosong',
            'email' => 'kosong@kampus.ac.id',
            'password' => 'password',
        ])->assertSessionHasErrors(['usia', 'jenis_kelamin', 'nim', 'semester']);
    }

    #[Test]
    public function mahasiswa_dapat_masuk_dengan_username_atau_email(): void
    {
        $this->post(route('login.store'), ['email' => 'mahasiswa', 'password' => 'password'])
            ->assertSessionHasNoErrors();
        $this->assertAuthenticated();

        auth()->logout();

        $this->post(route('login.store'), ['email' => 'MAHASISWA@seruni-ipc.test', 'password' => 'password'])
            ->assertSessionHasNoErrors();
        $this->assertAuthenticated();

        auth()->logout();

        $this->post(route('login.store'), ['email' => '2024001', 'password' => 'password'])
            ->assertSessionHasNoErrors();
        $this->assertAuthenticated();

        auth()->logout();

        $this->post(route('login.store'), ['email' => 'mahasiswa', 'password' => 'salah']);
        $this->assertGuest();
    }

    #[Test]
    public function dashboard_menampilkan_data_profil_mahasiswa(): void
    {
        $user = User::query()->where('username', 'aisyah_putri')->firstOrFail();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard')
                ->where('auth.user.name', 'Aisyah Putri')
                ->where('auth.user.nim', '2024101')
                ->where('auth.user.semester', 3)
                ->where('auth.user.username', 'aisyah_putri')
                ->where('auth.user.email', 'demo1@demo.seruni-ipc.test')
                ->missing('auth.user.password'));
    }

    #[Test]
    public function mahasiswa_dapat_mengubah_username_dan_semester_tetapi_bukan_nim(): void
    {
        $user = User::query()->where('username', 'aisyah_putri')->firstOrFail();

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => 'Aisyah Putri',
                'username' => 'aisyah',
                'email' => 'demo1@demo.seruni-ipc.test',
                'semester' => 4,
                'nim' => '9999999',
            ])
            ->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertSame('aisyah', $user->username);
        $this->assertSame(4, $user->semester);
        $this->assertSame('2024101', $user->nim);

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => 'Aisyah Putri',
                'username' => 'budi_santoso',
                'email' => 'demo1@demo.seruni-ipc.test',
            ])
            ->assertSessionHasErrors(['username', 'semester']);
    }
}
