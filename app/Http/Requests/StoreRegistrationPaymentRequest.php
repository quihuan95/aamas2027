<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreRegistrationPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'invoice_required' => filter_var($this->input('invoice_required'), FILTER_VALIDATE_BOOLEAN),
            'certificate_required' => filter_var($this->input('certificate_required'), FILTER_VALIDATE_BOOLEAN),
            'consent' => filter_var($this->input('consent'), FILTER_VALIDATE_BOOLEAN),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $isVietnam = $this->input('country') === 'Vietnam';
        $isStudent = $this->input('participant_type') === 'student';
        $isBankTransfer = $this->input('payment_method') === PaymentMethod::BankTransfer->value;
        $needsInvoice = $this->boolean('invoice_required');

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
            'passport_number' => [$isVietnam ? 'nullable' : 'required', 'string', 'max:50'],
            'passport' => [$isVietnam ? 'nullable' : 'required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255'],
            'dietary_requirement' => ['required', Rule::in(config('registration.dietary_requirements'))],
            'dietary_other' => [Rule::requiredIf($this->input('dietary_requirement') === 'Other'), 'nullable', 'string', 'max:255'],
            'participant_type' => ['required', Rule::in(array_keys(config('registration.participant_types')))],
            'student_proof' => [$isStudent ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
            'bank_transfer_proof' => [$isBankTransfer ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'invoice_required' => ['required', 'boolean'],
            'invoice_name' => [$needsInvoice ? 'required' : 'nullable', 'string', 'max:255'],
            'invoice_tax_code' => [$needsInvoice ? 'required' : 'nullable', 'string', 'max:100'],
            'invoice_address' => [$needsInvoice ? 'required' : 'nullable', 'string', 'max:1000'],
            'certificate_required' => ['required', 'boolean'],
            'consent' => ['accepted'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($this->input('payment_method') === PaymentMethod::Paypal->value) {
                $mockEnabled = (bool) config('paypal.mock') && ! app()->environment('production');
                $configured = filled(config('paypal.client_id')) && filled(config('paypal.client_secret'));

                if (! $mockEnabled && ! $configured) {
                    $validator->errors()->add('payment_method', 'PayPal payment is not available at the moment. Please use bank transfer or contact support.');
                }
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'consent.accepted' => 'You must agree that your information may be used for conference organization purposes.',
            'passport_number.required' => 'Passport number is required.',
            'bank_transfer_proof.required' => 'Please upload proof of bank transfer.',
        ];
    }
}
