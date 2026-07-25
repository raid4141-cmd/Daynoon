<?php

namespace App\Enums;

enum InstallmentStatus: string
{
    case Pending = 'pending';
    case Partial = 'partial';
    case Paid = 'paid';
    case Overdue = 'overdue';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'معلق',
            self::Partial => 'جزئي',
            self::Paid => 'مدفوع',
            self::Overdue => 'متأخر',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending => 'gray',
            self::Partial => 'yellow',
            self::Paid => 'green',
            self::Overdue => 'red',
        };
    }
}
