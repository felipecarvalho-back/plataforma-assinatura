<?php

namespace App\Notifications;

use App\Models\Subscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionCanceledNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Subscription $subscription,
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
        $endsAt = $this->subscription->ends_at->format('d/m/Y');

        return (new MailMessage)
            ->subject('Confirmação de cancelamento de renovação — DevStream')
            ->greeting('Renovação automática cancelada')
            ->line("Confirmamos o cancelamento da renovação da sua assinatura. Você mantém acesso integral às aulas até {$endsAt}.")
            ->action('Gerenciar assinatura', route('student.subscription'));
    }
}
