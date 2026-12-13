<?php

namespace App\Notifications;

use App\Models\Certificate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CertificateIssuedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Certificate $certificate,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $courseTitle = $this->certificate->course->title;

        return (new MailMessage)
            ->subject("Certificado emitido: {$courseTitle}")
            ->greeting('Parabéns pela conclusão do curso!')
            ->line("Seu certificado oficial do curso \"{$courseTitle}\" (código {$this->certificate->code}) já está disponível.")
            ->action('Visualizar certificado', route('certificates.verify', $this->certificate->code));
    }
}
