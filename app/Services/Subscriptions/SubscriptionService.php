<?php

namespace App\Services\Subscriptions;

use App\Contracts\SubscriptionGateway;
use App\Enums\SubscriptionStatus;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use App\Notifications\SubscriptionActivatedNotification;
use App\Notifications\SubscriptionCanceledNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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

            $subscription = Subscription::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'status' => SubscriptionStatus::Active,
                'gateway' => $data->gateway,
                'gateway_reference' => $data->gatewayReference,
                'starts_at' => $data->startsAt,
                'ends_at' => $data->endsAt,
                'canceled_at' => null,
            ]);

            $subscription->setRelation('plan', $plan);
            $user->notify((new SubscriptionActivatedNotification($subscription))->afterCommit());

            return $subscription;
        });
    }

    public function grantCourtesy(User $user, Plan $plan, int $days = 30): Subscription
    {
        return DB::transaction(function () use ($user, $plan, $days): Subscription {
            $user->subscriptions()
                ->valid()
                ->update([
                    'status' => SubscriptionStatus::Expired,
                    'ends_at' => now(),
                ]);

            $startsAt = now();
            $endsAt = $startsAt->addDays(max(1, $days));

            $subscription = Subscription::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'status' => SubscriptionStatus::Active,
                'gateway' => 'courtesy',
                'gateway_reference' => 'crt_'.Str::upper(Str::random(10)),
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'canceled_at' => null,
            ]);

            $subscription->setRelation('plan', $plan);
            $user->notify((new SubscriptionActivatedNotification($subscription))->afterCommit());

            return $subscription;
        });
    }

    public function cancel(Subscription $subscription): Subscription
    {
        $this->gateway->cancel($subscription);

        $subscription->update([
            'status' => SubscriptionStatus::Canceled,
            'canceled_at' => now(),
        ]);

        $subscription->loadMissing(['user', 'plan']);
        $subscription->user?->notify(new SubscriptionCanceledNotification($subscription));

        return $subscription->refresh();
    }

    public function expireNow(Subscription $subscription): Subscription
    {
        $subscription->update([
            'status' => SubscriptionStatus::Expired,
            'ends_at' => now()->subSecond(),
        ]);

        return $subscription->refresh();
    }
}
