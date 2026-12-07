<?php

namespace App\Livewire\Student;

use App\Enums\SubscriptionStatus;
use App\Models\Plan;
use App\Services\Subscriptions\SubscriptionService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Minha Assinatura')]
class SubscriptionPage extends Component
{
    public function cancelSubscription(SubscriptionService $service): void
    {
        $user = Auth::user();

        if ($user === null) {
            abort(401);
        }

        $subscription = $user->activeSubscription();

        if ($subscription === null || $subscription->status !== SubscriptionStatus::Active) {
            session()->flash('error', 'Nenhuma assinatura ativa elegível para cancelamento.');

            return;
        }

        $service->cancel($subscription);

        session()->flash('success', 'Renovação cancelada. Você mantém acesso completo até '.$subscription->ends_at->format('d/m/Y').'.');
    }

    public function render(): View
    {
        $user = Auth::user();

        if ($user === null) {
            abort(401);
        }

        $activeSubscription = $user->activeSubscription();
        $subscriptions = $user->subscriptions()
            ->with('plan')
            ->orderByDesc('id')
            ->get();

        $availablePlans = Plan::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('price_cents')
            ->get();

        return view('livewire.student.subscription-page', [
            'activeSubscription' => $activeSubscription,
            'subscriptions' => $subscriptions,
            'availablePlans' => $availablePlans,
        ]);
    }
}
