<?php

namespace App\Filament\Pages;

use App\Filament\StaffPage;

class Delegates extends StaffPage
{
    protected static ?string $title = 'Minh chứng đại biểu';

    protected string $view = 'filament.delegate-status';

    public array $rejectionReasons = [];

    public function review(string $email, bool $approved): void
    {
        abort_unless(static::canAccess(),403);
        $reason = $this->rejectionReasons[sha1($email)] ?? '';
        if (!$approved) {
            $reason = validator(['reason' => is_string($reason) ? trim($reason) : $reason], ['reason' => 'required|string|max:500'])
                ->validate()['reason'];
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($email,$approved,$reason) {
            $row = \Illuminate\Support\Facades\DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>3])->lockForUpdate()->firstOrFail();
            $data = json_decode(\Illuminate\Support\Facades\Crypt::decryptString($row->payload),true);
            if (($data['proof_status'] ?? '') !== 'pending') return;
            $data['proof_status'] = $approved ? 'approved' : 'rejected';
            if (!$approved) {
                $data['proof_reason'] = $reason;
            }
            if (!$approved && $data['category'] === 'Student') {
                $upgradeId = null;
                $profileId = \Illuminate\Support\Facades\DB::table('delegate_profiles')->where('email',$email)->value('id');
                $charge = \Illuminate\Support\Facades\DB::table('delegate_charges')->where('email',$email)
                    ->where('invoice_ref',sprintf('AAMAS27-%06d',$profileId))->whereNotNull('invoice_snapshot')->first();
                if ($charge) {
                    $snapshot = json_decode(\Illuminate\Support\Facades\Crypt::decryptString($charge->invoice_snapshot),true);
                    $package = $snapshot['package'] ?? null;
                    $base = $snapshot['quote']['rows'][0] ?? [];
                    $period = array_search(\Illuminate\Support\Str::afterLast($base[0] ?? '', ' · '),['Early','Late','On-site'],true);
                    $regular = $snapshot['quote']['regular_rate'] ?? ($period !== false
                        ? (\App\Support\RegistrationPricing::settings()['rates']['Regular'][$package][$period] ?? null)
                        : null);
                    if (is_numeric($regular) && is_numeric($base[2] ?? null) && !empty($snapshot['exchange_rate']) && $regular > $base[2]) {
                        $difference = $regular-$base[2];
                        $ref = 'UPGRADE-'.$charge->id;
                        \Illuminate\Support\Facades\DB::table('delegate_charges')->insertOrIgnore([
                            'invoice_ref'=>$ref,'email'=>$email,'amount_vnd'=>round($difference*$snapshot['exchange_rate']),
                            'invoice_snapshot'=>\Illuminate\Support\Facades\Crypt::encryptString(json_encode([
                                'billing'=>$snapshot['billing'],'quote'=>['rows'=>[['Upgrade to Regular',1,$difference,$difference]],'total'=>$difference],
                                'swift'=>$snapshot['swift'] ?? '', 'vietqr'=>$snapshot['vietqr'] ?? '', 'lang'=>$snapshot['lang'] ?? 'en',
                            ],JSON_THROW_ON_ERROR)),'created_at'=>now(),'updated_at'=>now(),
                            'transfer_hold_until' => in_array($snapshot['billing']['payment_method'] ?? '', ['International bank transfer', 'Domestic bank transfer'], true) ? now()->addDays(10) : null,
                        ]);
                        $upgradeId = \Illuminate\Support\Facades\DB::table('delegate_charges')->where('invoice_ref', $ref)->value('id');
                    }
                }
                dispatch(function () use ($email, $reason, $upgradeId) {
                    $url = route('delegate.account', $upgradeId ? ['invoice' => $upgradeId] : []);
                    \Illuminate\Support\Facades\Mail::raw("Your student evidence was declined.\nReason: $reason\nReview the difference due for Regular registration: $url",
                        fn ($mail)=>$mail->to($email)->subject('AAMAS 2027 · Student proof review'));
                })->afterCommit();
            }
            \Illuminate\Support\Facades\DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>3])->update([
                'payload'=>\Illuminate\Support\Facades\Crypt::encryptString(json_encode($data,JSON_THROW_ON_ERROR)),'updated_at'=>now(),
            ]);
        });
        unset($this->rejectionReasons[sha1($email)]);
    }

    public function evidence(string $email)
    {
        abort_unless(static::canAccess(),403);
        $payload = \Illuminate\Support\Facades\DB::table('delegate_draft_steps')->where(['step'=>3,'email'=>$email])->value('payload');
        $path = $payload ? json_decode(\Illuminate\Support\Facades\Crypt::decryptString($payload),true)['proof_path'] ?? null : null;
        abort_unless($path,404);
        return \Illuminate\Support\Facades\Storage::disk('local')->download($path);
    }

    protected static ?int $navigationSort = 2;
}
