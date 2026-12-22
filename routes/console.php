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
            ->where('transfer_hold_until', '>', now())
            ->whereBetween('created_at',[$day->copy()->startOfDay(),$day->copy()->endOfDay()])->whereNotNull('invoice_snapshot')->cursor();
        foreach ($charges as $charge) {
            $data = json_decode(\Illuminate\Support\Facades\Crypt::decryptString($charge->invoice_snapshot),true);
            if (!in_array($data['billing']['payment_method'] ?? '', ['International bank transfer','Domestic bank transfer'])) continue;
            $key = ['charge_id'=>$charge->id,'kind'=>'reminder-'.$age];
            if (\Illuminate\Support\Facades\DB::table('registration_notices')->where($key)->exists()) continue;
            $vi = ($data['lang'] ?? '') === 'vi';
            $url = route('delegate.account', ['lang' => $vi ? 'vi' : 'en']);
            $amount = number_format($charge->amount_vnd).' VND';
            $deadline = \Carbon\CarbonImmutable::parse($charge->transfer_hold_until)->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i');
            $subject = $vi ? 'AAMAS 2027 · Nhắc thanh toán' : 'AAMAS 2027 · Payment reminder';
            if (!empty($data['test_mode'])) $subject = '[TEST] '.$subject;
            $body = $vi ? "Khoản thanh toán $amount của đơn {$charge->invoice_ref} đang chờ đối soát. Giữ giá đến $deadline (giờ Hà Nội). $url"
                : "Payment of $amount is pending for {$charge->invoice_ref}. The price is held until $deadline (Hanoi time). $url";
            \Illuminate\Support\Facades\Mail::raw($body, fn ($mail) => $mail->to($charge->email)->subject($subject));
            \Illuminate\Support\Facades\DB::table('registration_notices')->insertOrIgnore($key);
        }
    }
})->name('registration-transfer-reminders')->hourly()->withoutOverlapping()->when(fn () => config('aamas.payments_enabled'));

\Illuminate\Support\Facades\Schedule::call(\App\Support\RegistrationPricing::releaseExpiredPaperHolds(...))
    ->name('release-expired-paper-holds')->everyFifteenMinutes()->withoutOverlapping();
