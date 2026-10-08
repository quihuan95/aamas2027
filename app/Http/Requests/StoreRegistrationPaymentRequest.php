<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use App\Services\RegistrationService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRegistrationPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $promoCode = $this->input('promo_code') ?: $this->input('staff_code');
        $isSpecialCode = app(RegistrationService::class)->isValidSpecialCode($promoCode);
        $isEautStaff = $this->input('participant_type') === 'eaut_staff';
        $isFree = $isEautStaff || $isSpecialCode;

        $this->merge([
            'invoice_required' => ! $isFree && filter_var($this->input('invoice_required'), FILTER_VALIDATE_BOOLEAN),
            'certificate_required' => filter_var($this->input('certificate_required'), FILTER_VALIDATE_BOOLEAN),
            'consent' => filter_var($this->input('consent'), FILTER_VALIDATE_BOOLEAN),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $promoCode = $this->input('promo_code') ?: $this->input('staff_code');
        $isSpecialCode = app(RegistrationService::class)->isValidSpecialCode($promoCode);
        $isStudent = $this->input('participant_type') === 'student';
        $isEautStaff = $this->input('participant_type') === 'eaut_staff';
        $isFree = $isEautStaff || $isSpecialCode;
        $needsInvoice = ! $isFree && $this->boolean('invoice_required');

        return [
            'title' => ['required', Rule::in(config('registration.titles'))],
            'other_title' => [Rule::requiredIf($this->input('title') === 'Other'), 'nullable', 'string', 'max:100'],
            'full_name' => ['required', 'string', 'max:255'],
            'affiliation' => ['required', 'string', 'max:255'],
            'home_address' => ['required', 'string', 'max:1000'],
            'bank_name' => ['required', 'string', 'max:255'],
            'swift_code' => ['required', 'string', 'max:50'],
            'bank_account_number' => ['required', 'string', 'max:100'],
            'account_holder_name' => ['required', 'string', 'max:255'],
            'iban' => ['nullable', 'string', 'max:50'],
            'country' => ['required', 'string', 'max:100'],
            'passport_number' => ['required', 'string', 'max:50'],
            'passport' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255'],
            'paper_id' => ['required', 'string', 'max:100'],
            'dietary_requirement' => ['required', Rule::in(config('registration.dietary_requirements'))],
            'dietary_other' => [Rule::requiredIf($this->input('dietary_requirement') === 'Other'), 'nullable', 'string', 'max:255'],
            'participant_type' => ['required', Rule::in(array_keys(config('registration.participant_types')))],
            'student_proof' => [$isStudent ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'promo_code' => [
                'nullable',
                'string',
                'max:100',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (filled($value)) {
                        $service = app(RegistrationService::class);
                        if (! $service->isValidSpecialCode($value) && ! $service->isValidStaffCode($value)) {
                            $fail('The promo / special code is invalid.');
                        }
                    }
                },
            ],
            'staff_code' => [
                $isEautStaff && ! $isSpecialCode ? 'required' : 'nullable',
                'string',
                'max:100',
                function (string $attribute, mixed $value, \Closure $fail) use ($isEautStaff, $isSpecialCode): void {
                    if ($isEautStaff && ! $isSpecialCode && ! app(RegistrationService::class)->isValidStaffCode($value)) {
                        $fail('The EAUT staff code is invalid.');
                    }
                },
            ],
            'payment_method' => [$isFree ? 'nullable' : 'required', Rule::in([PaymentMethod::BankTransfer->value, PaymentMethod::OnePay->value])],
            'invoice_required' => ['required', 'boolean'],
            'invoice_name' => [$needsInvoice ? 'required' : 'nullable', 'string', 'max:255'],
            'invoice_tax_code' => [$needsInvoice ? 'required' : 'nullable', 'string', 'max:100'],
            'invoice_address' => [$needsInvoice ? 'required' : 'nullable', 'string', 'max:1000'],
            'certificate_required' => ['required', 'boolean'],
            'consent' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'consent.accepted' => 'You must agree that your information may be used for conference organization purposes.',
            'passport_number.required' => 'Citizen ID (CCCD) / Passport number is required.',
            'passport.required' => 'Please upload your Citizen ID (CCCD) or Passport.',
            'passport.mimes' => 'The Citizen ID / Passport file must be a JPG, PNG or PDF.',
            'passport.max' => 'The Citizen ID / Passport file must not be larger than 5 MB.',
            'staff_code.required' => 'Please enter your EAUT staff code.',
            'paper_id.required' => 'Please enter your Paper ID.',
            'payment_method.in' => 'Please select a valid payment method (Bank Transfer or OnePay).',
        ];
    }
}
