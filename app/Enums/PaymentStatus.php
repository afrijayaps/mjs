<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Unpaid = 'unpaid';
    case Paid = 'paid';

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            self::Unpaid->value => 'Unpaid',
            self::Paid->value => 'Paid',
        ];
    }
}
