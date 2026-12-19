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

    public function reconcile(int $id): void
    {
        abort_unless(static::canAccess(),403);
        DB::transaction(function () use ($id) {
            $charge = DB::table('delegate_charges')->where('id',$id)->lockForUpdate()->firstOrFail();
            if ($charge->paid_at) return;
            if (now()->subDays(10)->gt($charge->created_at)) {
                $this->addError('amount','Đơn đã hết hạn giữ giá. Kiểm tra quỹ phòng và số tiền trước khi lập khoản thu mới.');
                return;
            }
            $snapshot = $charge->invoice_snapshot ? json_decode(\Illuminate\Support\Facades\Crypt::decryptString($charge->invoice_snapshot),true) : [];
            if (($snapshot['billing']['payment_method'] ?? '') === 'International card') return;
            DB::table('delegate_charges')->where('id',$id)->update(['paid_at'=>now(),'updated_at'=>now()]);
            $email = $charge->email;
            dispatch(function () use ($email,$id) {
                \Illuminate\Support\Facades\Mail::raw('Payment received. '.route('delegate.confirmation',$id),
                    fn ($mail)=>$mail->to($email)->subject('AAMAS 2027 · Registration confirmation'));
            })->afterCommit();
        });
    }

    public function issue(): void
    {
        abort_unless(static::canAccess(), 403);
        $this->email = strtolower(trim($this->email));
        $this->validate([
            'email'=>'required|email|exists:delegate_profiles,email',
            'reference'=>'required|alpha_dash:ascii|max:34|unique:delegate_charges,invoice_ref',
            'amount'=>'required|integer|min:1|max:9999999999',
        ]);
        $steps = DB::table('delegate_draft_steps')->where('email', $this->email)
            ->whereIn('step', [3,4,5,6,8])->pluck('payload','step')
            ->map(fn ($payload) => json_decode(\Illuminate\Support\Facades\Crypt::decryptString($payload), true));
        $snapshot = [
            'quote' => \App\Support\RegistrationPricing::quote($steps->all()),
            'papers' => $steps->get(4,[])['selected'] ?? [],
            'billing' => $steps->get(8, []),
            'package' => $steps->get(5, [])['package'] ?? null,
            'services' => $steps->get(6, []),
            'extra_paper' => $steps->get(4, [])['extra_paper'] ?? 0,
        ];
        DB::table('delegate_charges')->insert([
            'invoice_snapshot'=>\Illuminate\Support\Facades\Crypt::encryptString(json_encode($snapshot, JSON_THROW_ON_ERROR)),
            'invoice_ref'=>$this->reference,'email'=>$this->email,'amount_vnd'=>$this->amount,
            'created_at'=>now(),'updated_at'=>now(),
        ]);
        $this->reset('email','reference','amount');
    }
}
