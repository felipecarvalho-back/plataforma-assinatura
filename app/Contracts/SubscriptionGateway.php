<?php

namespace App\Contracts;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use App\Services\Subscriptions\SubscriptionData;

interface SubscriptionGateway
{
    public function subscribe(User $user, Plan $plan): SubscriptionData;

    public function cancel(Subscription $subscription): void;
}
