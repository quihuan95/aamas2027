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
        $url = route('onepay.start',$id);
        $this->post($url)->assertForbidden();
        $this->withSession(['delegate_email'=>'b@example.org'])->post($url)->assertNotFound();
        $result = $this->withSession(['delegate_email'=>$email])->post($url)->assertRedirect();
        parse_str(parse_url($result->headers->get('Location'),PHP_URL_QUERY),$request);
        $this->assertSame('4500000',$request['vpc_Amount']);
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
        $this->assertDatabaseHas('delegate_charges',['id'=>$id,'paid_at'=>null]);
        $this->get(route('onepay.ipn',$sign($params)))->assertSeeText('responsecode=1&desc=confirm-success',false);
        $this->get(route('onepay.return',$sign($params)))->assertRedirect(route('delegate.account'));
        $this->assertDatabaseHas('onepay_attempts',['status'=>'paid','transaction_no'=>'100']);
        $this->post($url)->assertStatus(409);
    }
}
