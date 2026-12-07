<?php

namespace App\Enums;

enum BillingCycle: string
{
    case Monthly = 'monthly';
    case Yearly = 'yearly';

    public function label(): string
    {
        return match ($this) {
            self::Monthly => 'Mensal',
            self::Yearly => 'Anual',
        };
    }

    public function durationInDays(): int
    {
        return match ($this) {
            self::Monthly => 30,
            self::Yearly => 365,
        };
    }

    public function shortSuffix(): string
    {
        return match ($this) {
            self::Monthly => '/mês',
            self::Yearly => '/ano',
        };
    }
}
