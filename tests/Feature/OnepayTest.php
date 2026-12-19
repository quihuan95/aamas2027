<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class OnepayTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_and_repeated_signed_notifications(): void
    {
        $key = bin2hex(random_bytes(32));
        config(['onepay.secret'=>$key,'onepay.merchant'=>'TEST','onepay.access_code'=>'test-code']);
        $email = 'a@example.org';
        $id = DB::table('delegate_charges')->insertGetId(['email'=>$email,'invoice_ref'=>'INV1','amount_vnd'=>45000]);
        $profileId = DB::table('delegate_profiles')->insertGetId(['email'=>$email,'given_name'=>'An','family_name'=>'Le',
            'badge_name'=>'An Le','affiliation'=>'University','position'=>'Researcher','country'=>'VN']);
        $url = route('onepay.start',$id);
        $this->post($url)->assertForbidden();
        $this->withSession(['delegate_email'=>'b@example.org'])->post($url)->assertNotFound();
        $result = $this->withSession(['delegate_email'=>$email])->post($url)->assertRedirect();
        parse_str(parse_url($result->headers->get('Location'),PHP_URL_QUERY),$request);
        $this->assertSame('4500000',$request['vpc_Amount']);
        $this->assertSame('VND',$request['vpc_Currency']);
        $this->assertSame(route('delegate.invoice',$id),$request['AgainLink']);
        $this->assertSame('AAMAS 2027',$request['Title']);
        $this->post($url)->assertRedirect();
        $this->assertDatabaseCount('onepay_attempts',1);
        $params = ['vpc_Amount'=>'4500000','vpc_MerchTxnRef'=>$request['vpc_MerchTxnRef'],'vpc_Merchant'=>'TEST',
            'vpc_OrderInfo'=>'INV1','vpc_TransactionNo'=>'100','vpc_TxnResponseCode'=>'0'];
        $sign = function (array $p) use ($key) {
            ksort($p);
            $pairs = [];
            foreach ($p as $name=>$value) $pairs[] = "$name=$value";
            return $p + ['vpc_SecureHash'=>strtoupper(hash_hmac('sha256',implode('&',$pairs),hex2bin($key)))];
        };
        $this->get(route('onepay.ipn',$params))->assertStatus(400);
        $this->get(route('onepay.ipn',$sign(['vpc_Amount'=>'2']+$params)))->assertStatus(400);
        $this->get(route('onepay.ipn',$sign(['vpc_CurrencyCode'=>'USD']+$params)))->assertStatus(400);
        $this->assertDatabaseHas('delegate_charges',['id'=>$id,'paid_at'=>null]);
        $invoice = route('delegate.invoice',[$id,'lang'=>'en']);
        foreach (['300'=>'OnePay is processing your payment','99'=>'Payment cancelled','21'=>'Payment failed'] as $code=>$message) {
            $notification = $sign(['vpc_TxnResponseCode'=>(string) $code]+$params);
            $this->get(route('onepay.return',$notification))->assertRedirect($invoice);
            $this->get($invoice)->assertOk()->assertSeeText($message)->assertSee('<dialog id="payment-result-dialog"',false);
            $this->get($invoice)->assertDontSee('<dialog id="payment-result-dialog"',false);
            if ($code === 99) {
                $retry = $this->post($url)->assertRedirect();
                parse_str(parse_url($retry->headers->get('Location'),PHP_URL_QUERY),$newRequest);
                $params['vpc_MerchTxnRef'] = $newRequest['vpc_MerchTxnRef'];
            }
        }
        $this->get(route('onepay.ipn',$sign($params)))->assertSeeText('responsecode=1&desc=confirm-success',false);
        $this->get(route('onepay.return',$sign($params)))->assertRedirect(route('delegate.confirmation',['charge'=>$id,'lang'=>'en']));
        $this->get(route('delegate.confirmation',$id))->assertOk()->assertSeeText(sprintf('AAMAS27-%06d',$profileId))->assertSeeText('Payment successful')->assertSeeText('Download receipt')->assertSee('<dialog id="payment-result-dialog"',false);
        $this->get(route('delegate.document',[$id,'qr']))->assertOk()->assertSee('<svg',false);
        $this->get(route('delegate.document',[$id,'calendar']))->assertOk()->assertSee('BEGIN:VEVENT');
        $this->get(route('delegate.receipt',$id))->assertOk()->assertSee('INV1');
        $this->assertDatabaseHas('onepay_attempts',['status'=>'paid','transaction_no'=>'100']);
        $this->post($url)->assertStatus(409);
        $this->withSession(['delegate_email'=>'other@example.org'])->get(route('delegate.confirmation',$id))->assertNotFound();
        $this->get(route('delegate.document',[$id,'qr']))->assertNotFound();
    }
}
