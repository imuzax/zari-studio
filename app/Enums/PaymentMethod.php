<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Cod = 'cod';
    case Upi = 'upi';
    case Bank = 'bank';

    public function label(): string
    {
        return match ($this) {
            self::Cod => 'Cash on delivery',
            self::Upi => 'UPI',
            self::Bank => 'Bank transfer',
        };
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
