<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreRegistrationPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $isVietnam = $this->input('country') === 'Vietnam';
        $isStudent = $this->input('participant_type') === 'student';

        return [
            'title' => ['required', Rule::in(config('registration.titles'))],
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
            'language' => ['required', Rule::in(['vn', 'en'])],
            'bank_code' => ['required', 'string', Rule::in(array_keys(config('registration.vnpay_bank_codes')))],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if (! config('vnpay.tmn_code') || ! config('vnpay.hash_secret')) {
                $validator->errors()->add('bank_code', 'VNPAY payment is not available at the moment. Please contact support.');
            }
        });
    }
}
