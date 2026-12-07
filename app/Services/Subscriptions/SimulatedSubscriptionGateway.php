<?php

namespace App\Services\Subscriptions;

use App\Contracts\SubscriptionGateway;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Str;

class SimulatedSubscriptionGateway implements SubscriptionGateway
{
    public function subscribe(User $user, Plan $plan): SubscriptionData
    {
        $startsAt = now();
        $endsAt = $startsAt->addDays($plan->billing_cycle->durationInDays());

        return new SubscriptionData(
            gateway: 'simulated',
            gatewayReference: 'sim_'.Str::upper(Str::random(12)),
            startsAt: $startsAt,
            endsAt: $endsAt,
        );
    }

    public function cancel(Subscription $subscription): void
    {
        // Hook para notificar o gateway externo quando houver integração real.
    }
}
