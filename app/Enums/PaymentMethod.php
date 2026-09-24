<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PaymentMethod: string implements HasLabel
{
    case Paypal = 'paypal';
    case BankTransfer = 'bank_transfer';
    /** @deprecated Legacy VNPAY orders */
    case Online = 'online';

    public function getLabel(): ?string
    {
        return $this->label();
    }

    public function label(): string
    {
        return match ($this) {
            self::Paypal, self::Online => 'Online Payment',
            self::BankTransfer => 'International Bank Transfer (SWIFT)',
        };
    }
}
