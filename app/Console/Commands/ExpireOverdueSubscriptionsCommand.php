<?php

namespace App\Console\Commands;

use App\Enums\SubscriptionStatus;
use App\Models\Subscription;
use Illuminate\Console\Command;

class ExpireOverdueSubscriptionsCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'subscriptions:expire';

    /**
     * @var string
     */
    protected $description = 'Marca como expiradas todas as assinaturas cujo período vigente já encerrou.';

    public function handle(): int
    {
        $expiredCount = Subscription::query()
            ->whereIn('status', [SubscriptionStatus::Active, SubscriptionStatus::Canceled])
            ->where('ends_at', '<=', now())
            ->update([
                'status' => SubscriptionStatus::Expired,
            ]);

        $this->info("Assinaturas expiradas atualizadas: {$expiredCount}.");

        return self::SUCCESS;
    }
}
