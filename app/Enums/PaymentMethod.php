<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Online = 'online';

    public function label(): string
    {
        return 'VNPAY';
    }
}
