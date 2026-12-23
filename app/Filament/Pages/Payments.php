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

    public function changeEvidence(int $id)
    {
        abort_unless(static::canAccess(), 403);
        $path = DB::table('registration_change_requests')->where('id', $id)->value('evidence_path');
        abort_unless($path, 404);

        return \Illuminate\Support\Facades\Storage::disk('local')->download($path, null, ['Cache-Control' => 'private, no-store']);
    }

    public function reviewChange(int $id, bool $completed): void
    {
        abort_unless(static::canAccess(), 403);

        DB::transaction(function () use ($id, $completed) {
            $change = DB::table('registration_change_requests')->where('id', $id)->lockForUpdate()->firstOrFail();
            if ($change->status !== 'pending') {
                return;
            }

            if ($completed && in_array($change->kind, ['cancel', 'visa_denial', 'downgrade_student'], true)) {
                $charge = DB::table('delegate_charges')->where('id', $change->charge_id)->lockForUpdate()->firstOrFail();
                \App\Http\Controllers\RegistrationChangeController::requireTransferOfCoverage($charge);
            }

            DB::table('registration_change_requests')->where('id', $id)->update([
                'status' => $completed ? 'completed' : 'declined',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'updated_at' => now(),
            ]);
        }, 3);
    }

    public function reconcile(int $id): void
    {
        abort_unless(static::canAccess(),403);
        abort_unless(config('aamas.payments_enabled'), 503);
        DB::transaction(function () use ($id) {
            $charge = DB::table('delegate_charges')->where('id',$id)->lockForUpdate()->firstOrFail();
            if ($charge->paid_at) return;
            if ($charge->transfer_hold_until ? now()->greaterThanOrEqualTo($charge->transfer_hold_until) : now()->subDays(10)->gt($charge->created_at)) {
                $this->addError('amount','Đơn đã hết hạn giữ giá. Kiểm tra quỹ phòng và số tiền trước khi lập khoản thu mới.');
                return;
            }
            $snapshot = $charge->invoice_snapshot ? json_decode(\Illuminate\Support\Facades\Crypt::decryptString($charge->invoice_snapshot),true) : [];
            abort_unless((\App\Support\RegistrationPricing::testCheckout() !== null) === !empty($snapshot['test_mode']), 409);
            if (($snapshot['billing']['payment_method'] ?? '') === 'International card') return;
            DB::table('delegate_charges')->where('id',$id)->update(['paid_at'=>now(),'updated_at'=>now()]);
            $lang = ($snapshot['lang'] ?? '') === 'vi' ? 'vi' : 'en';
            dispatch(fn () => \App\Mail\RegistrationNotices::paymentConfirmed($id, $lang))->afterCommit();
        });
    }

    public function issue(): void
    {
        abort_unless(static::canAccess(), 403);
        abort_unless(config('aamas.payments_enabled'), 503);
        abort_if(\App\Support\RegistrationPricing::testCheckout() !== null, 409);
        $this->email = strtolower(trim($this->email));
        $this->validate([
            'email'=>'required|email|exists:delegate_profiles,email',
            'reference'=>'required|alpha_dash:ascii|max:34|unique:delegate_charges,invoice_ref',
            'amount'=>'required|integer|min:1|max:9999999999',
        ]);
        $steps = DB::table('delegate_draft_steps')->where('email', $this->email)
            ->whereIn('step', [3,4,5,6,8])->pluck('payload','step')
            ->map(fn ($payload) => json_decode(\Illuminate\Support\Facades\Crypt::decryptString($payload), true));
        if (empty($steps->get(3, [])['author'])) {
            $steps->forget(4);
        }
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
