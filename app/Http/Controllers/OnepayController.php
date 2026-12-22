<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OnepayController extends Controller
{
    private function assertPaymentMode(array $snapshot): void
    {
        $testMode = \App\Support\RegistrationPricing::testCheckout() !== null;
        abort_unless($testMode === !empty($snapshot['test_mode']), 409);
        if ($testMode) {
            abort_unless(config('onepay.endpoint') === 'https://mtf.onepay.vn/paygate/vpcpay.op', 503);
        }
    }

    private function signature(array $params): string
    {
        $key = (string) config('onepay.secret');
        abort_unless($key !== '' && strlen($key) % 2 === 0 && ctype_xdigit($key), 503);
        unset($params['vpc_SecureHash'], $params['vpc_SecureHashType']);
        ksort($params);
        $fields = [];
        foreach ($params as $name => $value) {
            if (!Str::startsWith($name, ['vpc_', 'user_'])) continue;
            abort_unless(is_string($value), 400);
            if ($value !== '') $fields[] = "$name=$value";
        }
        return strtoupper(hash_hmac('sha256', implode('&', $fields), hex2bin($key)));
    }

    public function start(Request $request, int $charge)
    {
        abort_unless(config('aamas.payments_enabled'), 503);
        $email = $request->session()->get('delegate_email');
        abort_unless($email, 403);
        abort_unless(config('onepay.merchant') && config('onepay.access_code'), 503);
        return DB::transaction(function () use ($request, $charge, $email) {
            $bill = DB::table('delegate_charges')->where(['id'=>$charge,'email'=>$email])->lockForUpdate()->first();
            abort_unless($bill, 404);
            abort_if($bill->paid_at || !$bill->amount_vnd || ($bill->invoice_snapshot && now()->subDays(10)->gt($bill->created_at)), 409);
            $snapshot = $bill->invoice_snapshot ? json_decode(\Illuminate\Support\Facades\Crypt::decryptString($bill->invoice_snapshot),true) : [];
            $this->assertPaymentMode($snapshot);
            abort_if(in_array($snapshot['billing']['payment_method'] ?? '', ['International bank transfer','Domestic bank transfer']),409);
            $processing = DB::table('onepay_attempts')->where(['charge_id'=>$charge,'status'=>'processing'])->exists();
            if ($processing) return redirect()->route('delegate.invoice',[$charge,'lang'=>$request->query('lang')]);
            $pending = DB::table('onepay_attempts')->where(['charge_id'=>$charge,'status'=>'pending'])->first();
            $ref = $pending?->reference ?? (string) Str::ulid();
            if (!$pending) DB::table('onepay_attempts')->insert([
                'charge_id'=>$charge,'reference'=>$ref,'created_at'=>now(),'updated_at'=>now(),
            ]);
            $params = [
                'vpc_Currency'=>'VND','Title'=>'AAMAS 2027','AgainLink'=>isset($snapshot['choices'])
                    ? route('draft.edit',[8,'lang'=>$request->query('lang') === 'vi' ? 'vi' : 'en'])
                    : route('delegate.invoice',$charge),
                'vpc_Version'=>'2','vpc_Command'=>'pay','vpc_AccessCode'=>config('onepay.access_code'),
                'vpc_Merchant'=>config('onepay.merchant'),'vpc_Locale'=>$request->query('lang')==='vi'?'vn':'en',
                'vpc_ReturnURL'=>route('onepay.return'),'vpc_CallbackURL'=>route('onepay.ipn'),
                'vpc_MerchTxnRef'=>$ref,'vpc_OrderInfo'=>$bill->invoice_ref,
                'vpc_Amount'=>(string) ($bill->amount_vnd * 100),'vpc_TicketNo'=>$request->ip(),
            ];
            $params['vpc_SecureHash'] = $this->signature($params);
            return redirect()->away(config('onepay.endpoint').'?'.http_build_query($params));
        }, 3);
    }

    public function receive(Request $request)
    {
        $params = $request->query();
        abort_unless(is_string($params['vpc_SecureHash'] ?? null) &&
            hash_equals($this->signature($params), strtoupper($params['vpc_SecureHash'])), 400);
        abort_unless(filled(config('onepay.merchant')) && ($params['vpc_Merchant'] ?? null) === config('onepay.merchant'), 400);
        $bill = DB::transaction(function () use ($params) {
            $ref = $params['vpc_MerchTxnRef'] ?? '';
            $chargeId = DB::table('onepay_attempts')->where('reference',$ref)->value('charge_id');
            abort_unless($chargeId, 404);
            $bill = DB::table('delegate_charges')->where('id',$chargeId)->lockForUpdate()->first();
            $this->assertPaymentMode($bill->invoice_snapshot
                ? json_decode(\Illuminate\Support\Facades\Crypt::decryptString($bill->invoice_snapshot), true, flags: JSON_THROW_ON_ERROR) : []);
            $attempt = DB::table('onepay_attempts')->where('reference',$ref)->first();
            abort_unless(($params['vpc_Currency'] ?? 'VND') === 'VND'
                && ($params['vpc_CurrencyCode'] ?? 'VND') === 'VND'
                && ($params['vpc_Amount'] ?? null) === (string) ($bill->amount_vnd * 100)
                && ($params['vpc_OrderInfo'] ?? null) === $bill->invoice_ref, 400);
            $code = $params['vpc_TxnResponseCode'] ?? '';
            abort_if($code === '', 400);
            if ($attempt->status === 'paid') return $bill;
            if ($code === '0') {
                $number = $params['vpc_TransactionNo'] ?? '';
                abort_if($number === '', 400);
                if (!$bill->paid_at) {
                    $lang = ($params['vpc_Locale'] ?? '') === 'vn' ? 'vi' : 'en';
                    dispatch(fn () => \App\Mail\RegistrationNotices::paymentConfirmed($chargeId, $lang))->afterCommit();
                } else {
                    \Illuminate\Support\Facades\Log::channel('registration')->warning('payment.additional_settlement', ['charge' => $chargeId]);
                }
                $bill->paid_at ??= now();
                DB::table('delegate_charges')->where('id',$chargeId)->whereNull('paid_at')->update(['paid_at'=>$bill->paid_at,'updated_at'=>now()]);
                DB::table('onepay_attempts')->where('reference',$ref)->update(['status'=>'paid','transaction_no'=>$number,'updated_at'=>now()]);
            } else {
                $status = match ($code) {
                    '100', '300' => 'processing',
                    '98', '99' => 'cancelled',
                    default => 'failed',
                };
                if (in_array($attempt->status, ['pending','processing'], true)) {
                    DB::table('onepay_attempts')->where('reference',$ref)->update(['status'=>$status,'updated_at'=>now()]);
                }
            }
            return $bill;
        }, 3);
        if ($request->routeIs('onepay.return') && $request->session()->get('delegate_email') === $bill->email) {
            $request->session()->flash('onepay_result_invoice', $bill->id);
        }
        if ($request->routeIs('onepay.return') && $bill->paid_at
            && $request->session()->get('delegate_email') === $bill->email) {
            return redirect()->route('delegate.confirmation', ['charge'=>$bill->id,'lang'=>($params['vpc_Locale'] ?? '') === 'vn' ? 'vi' : 'en']);
        }
        if ($request->routeIs('onepay.return') && $request->session()->get('delegate_email') === $bill->email
            && preg_match('/^AAMAS27-\d+$/D', $bill->invoice_ref)) {
            return redirect()->route('draft.edit',[8,'lang'=>($params['vpc_Locale'] ?? '') === 'vn' ? 'vi' : 'en']);
        }
        if ($request->routeIs('onepay.return') && $request->session()->get('delegate_email') === $bill->email) {
            return redirect()->route('delegate.invoice',[$bill->id,'lang'=>($params['vpc_Locale'] ?? '') === 'vn' ? 'vi' : 'en']);
        }
        return $request->routeIs('onepay.ipn')
            ? response('responsecode=1&desc=confirm-success',200,['Content-Type'=>'text/plain'])
            : redirect()->route('delegate.account');
    }
}
