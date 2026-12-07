<?php

namespace App\Filament\Pages;

use App\Filament\StaffPage;
use Illuminate\Support\Facades\DB;

class Payments extends StaffPage
{
    protected static ?string $title = 'Thanh toán & Hóa đơn';
    protected static ?int $navigationSort = 3;
    protected string $view = 'filament.payments';
    public string $email = '';
    public string $reference = '';
    public string $amount = '';

    public function issue(): void
    {
        abort_unless(static::canAccess(), 403);
        $this->email = strtolower(trim($this->email));
        $this->validate([
            'email'=>'required|email|exists:delegate_profiles,email',
            'reference'=>'required|alpha_dash:ascii|max:34|unique:delegate_charges,invoice_ref',
            'amount'=>'required|integer|min:1|max:9999999999',
        ]);
        DB::table('delegate_charges')->insert([
            'invoice_ref'=>$this->reference,'email'=>$this->email,'amount_vnd'=>$this->amount,
            'created_at'=>now(),'updated_at'=>now(),
        ]);
        $this->reset('email','reference','amount');
    }
}
