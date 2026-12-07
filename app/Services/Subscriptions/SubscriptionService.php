<?php

namespace App\Services\Subscriptions;

use App\Contracts\SubscriptionGateway;
use App\Enums\SubscriptionStatus;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SubscriptionService
{
    public function __construct(
        private readonly SubscriptionGateway $gateway,
    ) {}

    public function subscribe(User $user, Plan $plan): Subscription
    {
        return DB::transaction(function () use ($user, $plan): Subscription {
            $user->subscriptions()
                ->valid()
                ->update([
                    'status' => SubscriptionStatus::Expired,
                    'ends_at' => now(),
                ]);

            $data = $this->gateway->subscribe($user, $plan);

            return Subscription::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'status' => SubscriptionStatus::Active,
                'gateway' => $data->gateway,
                'gateway_reference' => $data->gatewayReference,
                'starts_at' => $data->startsAt,
                'ends_at' => $data->endsAt,
                'canceled_at' => null,
            ]);
        });
    }

    public function cancel(Subscription $subscription): Subscription
    {
        $this->gateway->cancel($subscription);

        $subscription->update([
            'status' => SubscriptionStatus::Canceled,
            'canceled_at' => now(),
        ]);

        return $subscription->refresh();
    }
}
