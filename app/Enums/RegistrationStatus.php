<?php

namespace App\Enums;

enum RegistrationStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Failed = 'failed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Paid => 'Successful payment',
            self::Failed => 'Unsuccessful payment',
            self::Cancelled => 'Cancel payment',
        };
    }

    public function emailLabel(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Paid => 'Successful payment',
            self::Failed => 'Unsuccessful payment',
            self::Cancelled => 'Cancel payment',
        };
    }
}
