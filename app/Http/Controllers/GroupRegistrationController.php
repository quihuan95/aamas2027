<?php

namespace App\Http\Controllers;

use App\Mail\RegistrationNotices;
use App\Support\RegistrationPricing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class GroupRegistrationController extends Controller
{
    public function show(Request $request)
    {
        app()->setLocale($request->query('lang') === 'vi' ? 'vi' : 'en');
        $payer = $request->session()->get('delegate_email');
        $group = $payer ? DB::table('registration_groups')->where('payer',$payer)->latest('id')->first() : null;
        $members = $group ? json_decode(Crypt::decryptString($group->roster),true) : [];
        $groupPaid = $group?->charge_id && DB::table('delegate_charges')->where('id',$group->charge_id)->whereNotNull('paid_at')->exists();
        $completed = DB::table('delegate_draft_steps')->whereIn('email', array_column($members,'email'))
            ->where('step',7)->pluck('email')->all();
        return response()->view('registration.group',compact('payer','group','members','completed','groupPaid'))->header('Cache-Control','private, no-store');
    }

    public function save(Request $request)
    {
        $payer = $request->session()->get('delegate_email');
        abort_unless($payer,403);
        $lang = $request->query('lang') === 'vi' ? 'vi' : 'en';
        $rules = [
            'members'=>'required|array|min:1|max:100',
            'members.*.email'=>'required|email|max:254|distinct:ignore_case',
            'members.*.name'=>'required|string|max:255',
            'members.*.category'=>['required',Rule::in(array_diff(config('delegate_steps.3.2.category.3'),['Student/Retired']))],
            'members.*.package'=>['required',Rule::in(array_keys(config('registration_fees.Regular')))],
        ];
        $pay = $request->input('action') === 'checkout';
        if ($pay && !config('aamas.payments_enabled')) {
            return back()->withInput()->withErrors(['members' => __('Payment awaits approved fees for every delegate.')]);
        }
        if ($pay) {
            $rules += [
                'buyer' => 'required|string|max:255',
                'address' => 'required|string|max:1000',
                'billing_email' => 'required|email|max:254',
                'tax_id' => 'nullable|string|max:120',
                'po' => 'nullable|string|max:120',
                'payment_method' => ['required', Rule::in(array_keys(config('delegate_choices.payment_method')))],
            ];
        }
        $data = $request->validate($rules);
        $members = array_values(array_map(fn ($row)=>array_intersect_key($row,array_flip(['email','name','category','package'])), $data['members']));
        foreach ($members as &$member) $member['email'] = strtolower($member['email']);
        unset($member);
        $exchange = $pay ? RegistrationPricing::exchangeRate(RegistrationPricing::settings()) : null;
        $id = DB::transaction(function () use ($payer,$members,$pay,$data,$lang,$exchange) {
            $group = DB::table('registration_groups')->where('payer',$payer)->latest('id')->lockForUpdate()->first();
            if ($group?->charge_id) return $group->charge_id;
            $newData = ['roster'=>Crypt::encryptString(json_encode($members,JSON_THROW_ON_ERROR)),'updated_at'=>now()];
            if ($group) {
                DB::table('registration_groups')->where('id',$group->id)->update($newData);
                $groupId = $group->id;
            } else {
                $groupId = DB::table('registration_groups')->insertGetId($newData+['payer'=>$payer,'created_at'=>now()]);
            }
            if (!$pay) return null;
            $settings = RegistrationPricing::settings();
            $testQuote = RegistrationPricing::testCheckout();
            if ($exchange === null) {
                throw \Illuminate\Validation\ValidationException::withMessages(['members'=>__('The Vietcombank exchange rate is temporarily unavailable. Please try again shortly.')]);
            }
            $bankTransfer = $data['payment_method'] !== 'International card';
            if (!$testQuote && (($data['payment_method'] === 'International bank transfer' && empty($settings['swift']))
                || ($data['payment_method'] === 'Domestic bank transfer' && empty($settings['vietqr'])))) {
                throw \Illuminate\Validation\ValidationException::withMessages(['payment_method' => __('Bank transfer instructions await confirmation.')]);
            }
            $total = 0;
            $rows = [];
            foreach ($members as $member) {
                if (DB::table('registration_group_members')->where('email',$member['email'])->exists()) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['members'=>__('A delegate already has a group registration.')]);
                }
                DB::table('registration_group_members')->insert(['email'=>$member['email'],'group_id'=>$groupId,'category'=>$member['category'],'package'=>$member['package']]);
                if ($testQuote) continue;
                $quote = RegistrationPricing::quote([3=>$member,5=>$member]);
                if (!$settings['rates_approved'] || $quote['total'] === null) throw \Illuminate\Validation\ValidationException::withMessages(['members'=>__('Payment awaits approved fees for every delegate.')]);
                $total += $quote['total'];
                $rows[] = [$member['name'].' · '.$quote['rows'][0][0],1,$quote['total'],$quote['total']];
            }
            $quote = $testQuote ?? RegistrationPricing::withOnepayFee(['rows'=>$rows,'total'=>$total], $data['payment_method']);
            $total = $quote['total'];
            $snapshot = ['billing'=>array_intersect_key($data,array_flip(['buyer','address','billing_email','po','tax_id','payment_method'])),
                'quote'=>$quote,'exchange_rate'=>$exchange,'group_id'=>$groupId,
                'swift' => $settings['swift'], 'vietqr' => $settings['vietqr'], 'lang' => $lang, 'test_mode' => $testQuote !== null];
            $id = DB::table('delegate_charges')->insertGetId(['invoice_ref'=>'AAMAS27-G'.$groupId,'email'=>$payer,
                'amount_vnd'=>round($exchange*$total),'invoice_snapshot'=>Crypt::encryptString(json_encode($snapshot,JSON_THROW_ON_ERROR)),
                'paid_at' => $total == 0 ? now() : null,
                'transfer_hold_until' => $bankTransfer && $total > 0 ? now()->addDays(10) : null,
                'created_at'=>now(),'updated_at'=>now()]);
            DB::table('registration_groups')->where('id',$groupId)->update(['charge_id'=>$id]);
            if ($bankTransfer && $total > 0) {
                dispatch(fn () => RegistrationNotices::bankOrder($id, $lang))->afterCommit();
            } elseif ($total == 0) {
                dispatch(fn () => RegistrationNotices::paymentConfirmed($id, $lang))->afterCommit();
            } else {
                dispatch(fn () => RegistrationNotices::cardOrder($id, $lang))->afterCommit();
            }
            foreach ($members as $member) {
                $url = route('delegate.show',compact('lang'));
                $body = $lang === 'vi' ? "Bạn có tên trong đăng ký nhóm AAMAS 2027. Dùng email này để bổ sung thông tin cá nhân, bài báo, chế độ ăn và visa. $url"
                    : "You are included in an AAMAS 2027 group registration. Sign in with this email to complete your personal, paper, dietary and visa details. $url";
                dispatch(function () use ($member,$body,$testQuote) {
                    $subject = $testQuote ? '[TEST] AAMAS 2027 · Group registration' : 'AAMAS 2027 · Group registration';
                    Mail::raw($body,fn ($mail)=>$mail->to($member['email'])->subject($subject));
                })->afterCommit();
            }
            return $id;
        },3);
        if ($id && $pay && ($data['payment_method'] ?? null) === 'International card'
            && config('onepay.merchant') && config('onepay.access_code') && config('onepay.secret')
            && DB::table('delegate_charges')->where('id', $id)->whereNull('paid_at')->exists()) {
            return app(OnepayController::class)->start($request, $id);
        }

        return $id ? redirect()->route('delegate.account',compact('lang')) : redirect()->route('group.show',compact('lang'));
    }
}
