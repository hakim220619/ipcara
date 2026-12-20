<?php

namespace Tests\Feature;

use App\Models\Test as TestModel;
use App\Models\TestAttempt;
use App\Models\User;
use App\Notifications\PengingatBelajar;
use App\Services\PreTestGrader;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PengingatBelajarTest extends TestCase
{
    use RefreshDatabase;

    private User $mahasiswa;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        // Data demo tidak ikut menerima pengingat dalam tes ini.
        TestAttempt::query()->delete();
        $this->mahasiswa = User::query()->where('email', 'mahasiswa@seruni-ipc.test')->firstOrFail();
    }

    private function preTestOn(string $datetimeWib): void
    {
        $preTest = TestModel::query()->where('kind', TestModel::KIND_PRE_TEST)->firstOrFail();
        $finished = Carbon::parse($datetimeWib, 'Asia/Jakarta');
        $attempt = TestAttempt::query()->create([
            'user_id' => $this->mahasiswa->id,
            'test_id' => $preTest->id,
            'started_at' => $finished->copy()->subMinutes(20),
        ]);
        app(PreTestGrader::class)->grade($attempt, collect(), $finished);
    }

    #[Test]
    public function pengingat_dikirim_jam_7_pagi_selama_7_hari_setelah_pre_test(): void
    {
        Notification::fake();
        $this->preTestOn('2026-12-01 15:00');

        // Hari pre-test: belum ada pengingat.
        Carbon::setTestNow(Carbon::parse('2026-12-01 07:00', 'Asia/Jakarta'));
        $this->artisan('seruni:pengingat-belajar')->assertSuccessful();
        Notification::assertNothingSent();

        // Hari ke-1 s.d. 7: satu email per hari, berisi link aplikasi.
        foreach (range(2, 8) as $date) {
            Carbon::setTestNow(Carbon::parse(sprintf('2026-12-%02d 07:00', $date), 'Asia/Jakarta'));
            $this->artisan('seruni:pengingat-belajar')->assertSuccessful();
            $this->artisan('seruni:pengingat-belajar')->assertSuccessful(); // dijalankan ulang: tidak dobel
        }

        Notification::assertSentToTimes($this->mahasiswa, PengingatBelajar::class, 7);
        Notification::assertSentTo($this->mahasiswa, PengingatBelajar::class, function (PengingatBelajar $n) {
            $mail = $n->toMail($this->mahasiswa);

            return $n->day === 1
                && $mail->actionUrl === rtrim((string) config('app.url'), '/').'/materi'
                && str_contains(implode(' ', $mail->outroLines), (string) config('app.url'));
        });
        $this->assertSame(range(1, 7), DB::table('learning_reminders')->orderBy('day')->pluck('day')->all());

        // Hari ke-8: selesai.
        Carbon::setTestNow(Carbon::parse('2026-12-09 07:00', 'Asia/Jakarta'));
        $this->artisan('seruni:pengingat-belajar')->assertSuccessful();
        Notification::assertSentToTimes($this->mahasiswa, PengingatBelajar::class, 7);

        Carbon::setTestNow();
    }

    #[Test]
    public function pengingat_tetap_dikirim_walau_email_belum_diverifikasi(): void
    {
        Notification::fake();
        $this->mahasiswa->forceFill(['email_verified_at' => null])->save();
        $this->preTestOn('2026-12-01 15:00');

        Carbon::setTestNow(Carbon::parse('2026-12-02 07:00', 'Asia/Jakarta'));
        $this->artisan('seruni:pengingat-belajar')->assertSuccessful();
        Notification::assertSentToTimes($this->mahasiswa, PengingatBelajar::class, 1);

        Carbon::setTestNow();
    }

    #[Test]
    public function login_tanpa_verifikasi_email_tetap_bisa_membuka_aplikasi(): void
    {
        $this->mahasiswa->forceFill(['email_verified_at' => null])->save();

        foreach (['dashboard', 'pre-test.index', 'profile.edit'] as $route) {
            $response = $this->actingAs($this->mahasiswa)->get(route($route));
            $this->assertNotSame(route('verification.notice'), $response->headers->get('Location'), $route);
        }
    }

    #[Test]
    public function perintah_terjadwal_setiap_hari_jam_7_wib(): void
    {
        $event = collect(app(Schedule::class)->events())
            ->first(fn ($e) => str_contains($e->command ?? '', 'seruni:pengingat-belajar'));

        $this->assertNotNull($event);
        $this->assertSame('0 7 * * *', $event->expression);
        $this->assertSame('Asia/Jakarta', $event->timezone);
    }
}
