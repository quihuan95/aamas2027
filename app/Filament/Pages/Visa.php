<?php

namespace App\Filament\Pages;

use App\Filament\StaffPage;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Visa extends StaffPage
{
    use \Livewire\WithFileUploads;
    protected string $view = 'filament.visa';
    public string $email = '';
    public $letter;
    public bool $signedWithQr = false;

    public function selectRequest(string $email): void
    {
        abort_unless(static::canAccess(), 403);
        $this->email = $email;
        $this->resetErrorBag();
    }

    public function approveBeforePayment(): void
    {
        abort_unless(static::canAccess() && auth()->user()->staff_role === 'admin', 403);
        $this->email = strtolower(trim($this->email));
        $this->validate(['email' => 'required|email|exists:delegate_profiles,email']);
        $logistics = $this->visaRequest();
        if (empty($logistics['visa']) || empty($logistics['before_payment'])) {
            $this->addError('email', 'Đại biểu chưa yêu cầu cấp thư trước thanh toán.');
            return;
        }

        DB::transaction(function () {
            DB::table('delegate_visa_letters')->insertOrIgnore([
                'email' => $this->email, 'verification' => (string) Str::uuid(), 'path' => '',
                'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('delegate_visa_letters')->where('email', $this->email)->whereNull('prepayment_approved_at')->update([
                'prepayment_approved_by' => auth()->id(), 'prepayment_approved_at' => now(), 'updated_at' => now(),
            ]);
        });
    }

    public function prepare(): void
    {
        abort_unless(static::canAccess(), 403);
        $this->email = strtolower(trim($this->email));
        $this->validate(['email' => 'required|email|exists:delegate_profiles,email']);

        if (!$this->canPrepareLetter()) {
            $this->addError('email', 'Cần đơn đã thanh toán hoặc yêu cầu cấp thư trước thanh toán đã được BTC duyệt.');
            return;
        }
        \Illuminate\Support\Facades\DB::table('delegate_visa_letters')->insertOrIgnore([
            'email' => $this->email,
            'verification' => (string) \Illuminate\Support\Str::uuid(),
            'path' => '',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    protected function getViewData(): array
    {
        $requests = DB::table('delegate_draft_steps as draft')->leftJoin('delegate_visa_letters as letter', 'letter.email', '=', 'draft.email')
            ->where('draft.step', 7)->where(function ($query) {
                $query->whereNull('letter.path')->orWhere('letter.path', '');
            })->select('draft.email', 'draft.payload', 'letter.prepayment_approved_at')
            ->selectRaw('EXISTS (SELECT 1 FROM accepted_paper_authors WHERE accepted_paper_authors.email = draft.email) AS is_author')
            ->selectRaw('EXISTS (
                SELECT 1 FROM delegate_charges AS individual WHERE individual.email = draft.email AND individual.paid_at IS NOT NULL
            ) OR EXISTS (
                SELECT 1 FROM registration_group_members AS member
                JOIN registration_groups AS team ON team.id = member.group_id
                JOIN delegate_charges AS payment ON payment.id = team.charge_id
                WHERE member.email = draft.email AND payment.paid_at IS NOT NULL
            ) AS paid')
            ->orderByDesc('is_author')->orderBy('draft.created_at')->cursor()->map(function ($item) {
                $logistics = json_decode(Crypt::decryptString($item->payload), true, flags: JSON_THROW_ON_ERROR);

                return [
                    'email' => $item->email, 'author' => (bool) $item->is_author, 'paid' => (bool) $item->paid,
                    'requested' => !empty($logistics['visa']),
                    'before_payment' => !empty($logistics['visa']) && !empty($logistics['before_payment']),
                    'approved' => (bool) $item->prepayment_approved_at,
                ];
            })->filter(fn ($item) => $item['requested'] && ($item['before_payment'] || $item['paid']))->take(50)->all();
        $selected = $this->email === '' ? null : DB::table('delegate_visa_letters')
            ->where('email', strtolower(trim($this->email)))->first();
        $verification = $selected?->verification;
        $data = [
            'requests' => $requests,
            'selectedRequest' => $this->email === '' ? [] : $this->visaRequest(),
            'approved' => $selected?->prepayment_approved_at,
        ];
        if (!$verification) {
            return $data + ['verificationUrl' => null, 'verificationQr' => null];
        }

        $url = route('visa.verify', $verification);
        $renderer = new \BaconQrCode\Renderer\ImageRenderer(
            new \BaconQrCode\Renderer\RendererStyle\RendererStyle(300),
            new \BaconQrCode\Renderer\Image\SvgImageBackEnd(),
        );

        return $data + [
            'verificationUrl' => $url,
            'verificationQr' => 'data:image/svg+xml;base64,'.base64_encode((new \BaconQrCode\Writer($renderer))->writeString($url)),
        ];
    }

    public function publish(): void
    {
        abort_unless(static::canAccess(),403);
        $this->email = strtolower(trim($this->email));
        $this->validate(['email'=>'required|email|exists:delegate_profiles,email','letter'=>'required|file|mimes:pdf|max:5120','signedWithQr'=>'accepted']);
        if (!$this->canPrepareLetter()) {
            $this->addError('email','Cần đơn đã thanh toán hoặc yêu cầu cấp thư trước thanh toán đã được BTC duyệt.');
            return;
        }
        $prepared = \Illuminate\Support\Facades\DB::table('delegate_visa_letters')->where('email', $this->email)->first();
        if (!$prepared) {
            $this->addError('email', 'Tạo mã QR xác thực trước khi phát hành thư.');
            return;
        }
        $path = $this->letter->store('visa-letters','local');
        abort_unless($path,503);
        \Illuminate\Support\Facades\DB::table('delegate_visa_letters')->where('email', $this->email)->update([
            'path'=>$path,'updated_at'=>now(),
        ]);
        $email = $this->email;
        dispatch(function () use ($email) {
            \Illuminate\Support\Facades\Mail::raw("Download your signed visa invitation in My Registration: ".route('delegate.account')
                ."\nVietnam e-visa instructions: https://evisa.xuatnhapcanh.gov.vn",
                fn ($mail)=>$mail->to($email)->subject('AAMAS 2027 · Visa invitation'));
        });
        $this->reset('email','letter','signedWithQr');
    }

    private function canPrepareLetter(): bool
    {
        $logistics = $this->visaRequest();

        return !empty($logistics['visa']) && (
            (!empty($logistics['before_payment']) && DB::table('delegate_visa_letters')->where('email', $this->email)
                ->whereNotNull('prepayment_approved_at')->exists())
            || \Illuminate\Support\Facades\DB::table('delegate_charges')->where('email',$this->email)->whereNotNull('paid_at')->exists()
            || \Illuminate\Support\Facades\DB::table('registration_group_members as member')
                ->join('registration_groups as team', 'team.id', '=', 'member.group_id')
                ->join('delegate_charges as charge', 'charge.id', '=', 'team.charge_id')
                ->where('member.email', $this->email)->whereNotNull('charge.paid_at')->exists());
    }

    private function visaRequest(): array
    {
        $payload = DB::table('delegate_draft_steps')->where(['email' => $this->email, 'step' => 7])->value('payload');

        return $payload ? json_decode(Crypt::decryptString($payload), true, flags: JSON_THROW_ON_ERROR) : [];
    }

    protected static ?string $title = 'Thư mời visa';

    protected static ?int $navigationSort = 5;
}
