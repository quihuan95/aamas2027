<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use App\Enums\RegistrationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class Registration extends Model
{
    protected $fillable = [
        'registration_id',
        'txn_ref',
        'title',
        'full_name',
        'email',
        'paper_id',
        'phone',
        'affiliation',
        'home_address',
        'bank_name',
        'swift_code',
        'bank_account_number',
        'account_holder_name',
        'iban',
        'country',
        'passport_number',
        'passport_path',
        'student_proof_path',
        'bank_transfer_proof_path',
        'dietary_requirement',
        'dietary_other',
        'category',
        'participant_type',
        'promo_code',
        'amount_usd',
        'processing_fee_usd',
        'total_amount_usd',
        'amount_vnd',
        'processing_fee_vnd',
        'total_amount_vnd',
        'payment_method',
        'invoice_required',
        'invoice_name',
        'invoice_tax_code',
        'invoice_address',
        'certificate_required',
        'status',
        'vnp_response_code',
        'vnp_transaction_status',
        'vnp_transaction_no',
        'vnp_bank_code',
        'vnp_pay_date',
        'vnp_order_info',
        'paypal_order_id',
        'onepay_txn_ref',
        'onepay_response_code',
        'onepay_transaction_status',
        'paid_at',
        'ipn_confirmed_at',
        'confirmation_email_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => RegistrationStatus::class,
            'payment_method' => PaymentMethod::class,
            'amount_usd' => 'decimal:2',
            'processing_fee_usd' => 'decimal:2',
            'total_amount_usd' => 'decimal:2',
            'amount_vnd' => 'integer',
            'processing_fee_vnd' => 'integer',
            'total_amount_vnd' => 'integer',
            'invoice_required' => 'boolean',
            'certificate_required' => 'boolean',
            'paid_at' => 'datetime',
            'ipn_confirmed_at' => 'datetime',
            'confirmation_email_sent_at' => 'datetime',
        ];
    }

    public function isPaid(): bool
    {
        return $this->status === RegistrationStatus::Paid;
    }

    public function isPending(): bool
    {
        return $this->status === RegistrationStatus::Pending;
    }

    public function isPaypal(): bool
    {
        return $this->payment_method === PaymentMethod::Paypal;
    }

    public function isOnepay(): bool
    {
        return $this->payment_method === PaymentMethod::OnePay;
    }

    public function isBankTransfer(): bool
    {
        return $this->payment_method === PaymentMethod::BankTransfer;
    }

    public function isFree(): bool
    {
        return $this->payableUsd() <= 0 && $this->payableVnd() <= 0;
    }

    public function displayName(): string
    {
        return trim($this->title.' '.$this->full_name);
    }

    public function getRouteKeyName(): string
    {
        return 'txn_ref';
    }

    public function payableUsd(): float
    {
        return (float) ($this->total_amount_usd ?? ($this->amount_usd + ($this->processing_fee_usd ?? 0)));
    }

    public function payableVnd(): int
    {
        return (int) ($this->total_amount_vnd ?? ($this->amount_vnd + ($this->processing_fee_vnd ?? 0)));
    }

    public function categoryLabel(): string
    {
        $category = config('registration.categories.'.$this->category);

        return is_array($category) ? $category['label'] : $this->category;
    }

    public function participantTypeLabel(): string
    {
        return config('registration.participant_types.'.$this->participant_type.'.label', $this->participant_type);
    }

    public function paymentMethodLabel(): string
    {
        return $this->payment_method?->label() ?? '';
    }

    public function bankTransferReference(): string
    {
        $template = (string) config(
            'registration.wire_transfer.reference_hint',
            'Full Name – Paper ID – ICDSAIA 2026',
        );

        $paperId = filled($this->paper_id) ? (string) $this->paper_id : (string) $this->registration_id;

        return str_replace(
            ['Full Name', 'Full name', 'Paper ID', 'Registration ID'],
            [$this->displayName(), $this->displayName(), $paperId, (string) $this->registration_id],
            $template,
        );
    }

    public function passportDocumentUrl(): ?string
    {
        return $this->documentPublicUrl($this->passport_path);
    }

    public function studentProofDocumentUrl(): ?string
    {
        return $this->documentPublicUrl($this->student_proof_path);
    }

    public function bankTransferProofDocumentUrl(): ?string
    {
        return $this->documentPublicUrl($this->bank_transfer_proof_path);
    }

    public function bankTransferProofUploadUrl(): string
    {
        return URL::signedRoute('registration.payment.proof', ['registration' => $this]);
    }

    public function vnpTransactionDate(): string
    {
        return ($this->paid_at ?? $this->created_at)->timezone('Asia/Ho_Chi_Minh')->format('YmdHis');
    }

    private function documentPublicUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        return Storage::disk('public')->url($path);
    }
}
