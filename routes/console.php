<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

\Illuminate\Support\Facades\Schedule::call(function () {
    foreach ([5,9] as $age) {
        $day = now()->subDays($age);
        $charges = \Illuminate\Support\Facades\DB::table('delegate_charges')->whereNull('paid_at')
            ->whereBetween('created_at',[$day->copy()->startOfDay(),$day->copy()->endOfDay()])->whereNotNull('invoice_snapshot')->cursor();
        foreach ($charges as $charge) {
            $data = json_decode(\Illuminate\Support\Facades\Crypt::decryptString($charge->invoice_snapshot),true);
            if (!in_array($data['billing']['payment_method'] ?? '', ['International bank transfer','Domestic bank transfer'])) continue;
            $key = ['charge_id'=>$charge->id,'kind'=>'reminder-'.$age];
            if (\Illuminate\Support\Facades\DB::table('registration_notices')->where($key)->exists()) continue;
            $url = route('delegate.invoice',$charge->id);
            \Illuminate\Support\Facades\Mail::raw("Payment is pending for your AAMAS 2027 registration. The price is held for ten days. $url",
                fn ($mail)=>$mail->to($charge->email)->subject('AAMAS 2027 · Payment reminder'));
            \Illuminate\Support\Facades\DB::table('registration_notices')->insertOrIgnore($key);
        }
    }
})->name('registration-transfer-reminders')->hourly()->withoutOverlapping();
