<?php

namespace App\Enums;

enum SubscriptionStatus: string
{
    case Active = 'active';
    case Canceled = 'canceled';
    case Expired = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Ativa',
            self::Canceled => 'Cancelada',
            self::Expired => 'Expirada',
        };
    }
}
