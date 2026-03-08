<?php

namespace App\Enums;

enum ContractStatus: string
{
    case Draft = 'draft';
    case Active = 'active';
    case Closed = 'closed';
    case Canceled = 'canceled';

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            self::Draft->value => 'Draft',
            self::Active->value => 'Active',
            self::Closed->value => 'Closed',
            self::Canceled->value => 'Canceled',
        ];
    }
}
