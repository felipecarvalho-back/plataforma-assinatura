<?php

namespace App\Notifications;

use App\Models\Subscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionActivatedNotification extends Notification implements ShouldQueue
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
        $planName = $this->subscription->plan->name;
        $endsAt = $this->subscription->ends_at->format('d/m/Y');

        return (new MailMessage)
            ->subject("Assinatura ativada: {$planName}")
            ->greeting('Sua assinatura está ativa!')
            ->line("O plano {$planName} foi liberado na sua conta.")
            ->line("Acesso garantido até {$endsAt}.")
            ->action('Ir para o meu painel', route('student.dashboard'));
    }
}
