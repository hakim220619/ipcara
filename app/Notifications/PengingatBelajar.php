<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Email pengingat belajar harian (hari ke-1 s.d. 7 setelah pre-test, pukul 07.00 WIB).
 */
class PengingatBelajar extends Notification
{
    use Queueable;

    /**
     * @param  array{completed: int, total: int}  $progress
     */
    public function __construct(
        public int $day,
        public array $progress,
        public ?string $nextMaterial,
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $appUrl = rtrim((string) config('app.url'), '/');

        $mail = (new MailMessage)
            ->subject("Hari ke-{$this->day}: Waktunya belajar PPI di SERUNI-IPC")
            ->greeting('Selamat pagi, '.$notifiable->name.'!')
            ->line("Ini pengingat belajar hari ke-{$this->day} dari 7 hari setelah pre-test Anda.")
            ->line("Progres Anda: {$this->progress['completed']} dari {$this->progress['total']} materi wajib sudah tuntas.");

        if ($this->nextMaterial) {
            $mail->line("Materi berikutnya: **{$this->nextMaterial}**. Luangkan 10 menit hari ini untuk membaca materi dan mengerjakan latihannya.");
        }

        return $mail
            ->action('Belajar Sekarang di SERUNI-IPC', $appUrl.'/materi')
            ->line("Link aplikasi SERUNI-IPC: {$appUrl}")
            ->salutation('Semangat belajar! Salam, Tim SERUNI-IPC');
    }
}
