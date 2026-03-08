<?php

namespace App\Enums;

enum SideType: string
{
    case Inti = 'inti';
    case Plasma = 'plasma';

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            self::Inti->value => 'Inti',
            self::Plasma->value => 'Plasma',
        ];
    }
}
