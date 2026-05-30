<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use App\Enums\RegistrationStatus;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = [
        'registration_id',
        'txn_ref',
        'title',
        'full_name',
        'email',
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
        'dietary_requirement',
        'dietary_other',
        'category',
        'participant_type',
        'amount_usd',
        'amount_vnd',
        'payment_method',
        'status',
        'vnp_response_code',
        'vnp_transaction_status',
        'vnp_transaction_no',
        'vnp_bank_code',
        'vnp_pay_date',
        'vnp_order_info',
        'paid_at',
        'ipn_confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => RegistrationStatus::class,
            'payment_method' => PaymentMethod::class,
            'paid_at' => 'datetime',
            'ipn_confirmed_at' => 'datetime',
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

    public function displayName(): string
    {
        return trim($this->title.' '.$this->full_name);
    }

    public function getRouteKeyName(): string
    {
        return 'txn_ref';
    }

    public function vnpTransactionDate(): string
    {
        if ($this->vnp_pay_date) {
            return $this->vnp_pay_date;
        }

        return $this->created_at->timezone('Asia/Ho_Chi_Minh')->format('YmdHis');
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
}
