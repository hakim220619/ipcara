<?php

namespace App\Console\Commands;

use App\Models\Test;
use App\Models\TestAttempt;
use App\Models\User;
use App\Notifications\PengingatBelajar;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Kirim email pengingat belajar setiap hari pukul 07.00 WIB selama 7 hari, dimulai sehari setelah pre-test.
 * Tidak dikirim bila post-test sudah dikerjakan; setiap hari hanya satu kali.
 */
#[Signature('seruni:pengingat-belajar')]
#[Description('Kirim email pengingat belajar PPI (hari ke-1 s.d. 7 setelah pre-test)')]
class KirimPengingatBelajar extends Command
{
    public const TIMEZONE = 'Asia/Jakarta';

    public const DAYS = 7;

    public function handle(): int
    {
        $today = Carbon::now(self::TIMEZONE)->startOfDay();
        $sent = 0;

        $attempts = TestAttempt::query()
            ->where('status', 'completed')
            ->whereHas('test', fn ($q) => $q->where('kind', Test::KIND_PRE_TEST))
            ->where('finished_at', '>=', $today->copy()->subDays(self::DAYS + 1)->utc())
            ->with('user')
            ->get();

        foreach ($attempts as $attempt) {
            $user = $attempt->user;
            $day = (int) $attempt->finished_at->copy()->setTimezone(self::TIMEZONE)->startOfDay()->diffInDays($today);

            if (! $user || ! $user->isMahasiswa() || $day < 1 || $day > self::DAYS || $this->postTestDone($user)) {
                continue;
            }

            if (DB::table('learning_reminders')->where('user_id', $user->id)->where('day', $day)->exists()) {
                continue;
            }

            $next = $user->recommendations()
                ->with('material:id,title')
                ->orderBy('priority')
                ->get()
                ->first(fn ($r) => $r->material && ! $user->materialProgress()->where('material_id', $r->material_id)->where('mastery_status', 'mastery')->exists());

            try {
                $user->notify(new PengingatBelajar($day, $user->materialCompletion(), $next?->material?->title));
            } catch (Throwable $e) {
                $this->error("Gagal mengirim ke {$user->email}: {$e->getMessage()}");

                continue;
            }

            DB::table('learning_reminders')->insert([
                'user_id' => $user->id,
                'day' => $day,
                'sent_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $sent++;
        }

        $this->info("Pengingat terkirim: {$sent}");

        return self::SUCCESS;
    }

    private function postTestDone(User $user): bool
    {
        return $user->testAttempts()
            ->where('status', 'completed')
            ->whereHas('test', fn ($q) => $q->where('kind', Test::KIND_POST_TEST))
            ->exists();
    }
}
