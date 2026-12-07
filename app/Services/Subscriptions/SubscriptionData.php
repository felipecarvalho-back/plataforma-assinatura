<?php

namespace App\Services\Subscriptions;

use Carbon\CarbonImmutable;
use Illuminate\Support\Carbon;

final readonly class SubscriptionData
{
    public function __construct(
        public string $gateway,
        public string $gatewayReference,
        public CarbonImmutable|Carbon $startsAt,
        public CarbonImmutable|Carbon $endsAt,
    ) {}
}
