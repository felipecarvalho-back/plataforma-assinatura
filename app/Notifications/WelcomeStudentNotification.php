<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeStudentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $name = property_exists($notifiable, 'name') ? (string) $notifiable->name : 'Aluno';

        return (new MailMessage)
            ->subject('Bem-vindo(a) à DevStream!')
            ->greeting("Olá, {$name}!")
            ->line('Sua conta na DevStream foi criada com sucesso.')
            ->line('Você já pode assistir às prévias gratuitas ou assinar um plano para desbloquear todas as trilhas e certificados.')
            ->action('Explorar catálogo', route('courses.index'));
    }
}
