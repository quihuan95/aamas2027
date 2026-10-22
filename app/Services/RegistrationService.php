<?php

namespace App\Services;

use App\Enums\PaymentMethod;
use App\Enums\RegistrationStatus;
use App\Http\Requests\StoreRegistrationPaymentRequest;
use App\Mail\RegistrationCancelledMail;
use App\Mail\RegistrationConfirmationMail;
use App\Mail\RegistrationFailedMail;
use App\Models\Registration;
use App\Services\OnepayService;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class RegistrationService
{
    public function __construct(
        private readonly OnepayService $onepay,
    ) {}

    public function normalizeCode(?string $value): string
    {
        return strtoupper((string) preg_replace('/\s+/u', '', (string) $value));
    }

    public function isValidSpecialCode(?string $code): bool
    {
        $expected = $this->normalizeCode(config('registration.special_code'));
        $actual = $this->normalizeCode($code);

        return $expected !== '' && hash_equals($expected, $actual);
    }

    public function isValidStaffCode(?string $code): bool
    {
        $expected = $this->normalizeCode(config('registration.eaut_staff_code'));
        $actual = $this->normalizeCode($code);

        if ($expected !== '' && hash_equals($expected, $actual)) {
            return true;
        }

        return $this->isValidSpecialCode($code);
    }

    /**
     * @return array{usd: float, vnd: int}
     */
    public function calculateFee(string $category, string $participantType, ?string $promoCode = null): array
    {
        if ($this->isValidSpecialCode($promoCode)) {
            return [
                'usd' => 0.0,
                'vnd' => 0,
            ];
        }

        $fee = config("registration.fees.{$category}.{$participantType}");

        if (! is_array($fee)) {
            throw new \InvalidArgumentException('Invalid registration category or participant type.');
        }

        return [
            'usd' => round((float) $fee['usd'], 2),
            'vnd' => (int) $fee['vnd'],
        ];
    }

    public function currentCategory(?Carbon $date = null): ?string
    {
        $date ??= now()->timezone('Asia/Ho_Chi_Minh');

        foreach (array_keys(config('registration.categories')) as $key) {
            $period = config("registration.categories.{$key}");

            if (! isset($period['start'], $period['end'])) {
                continue;
            }

            $start = Carbon::parse($period['start'], 'Asia/Ho_Chi_Minh')->startOfDay();
            $end = Carbon::parse($period['end'], 'Asia/Ho_Chi_Minh')->endOfDay();

            if ($date->betweenIncluded($start, $end)) {
                return $key;
            }
        }

        return null;
    }

    public function isRegistrationOpen(?Carbon $date = null): bool
    {
        return $this->currentCategory($date) !== null;
    }

    public function createFromRequest(StoreRegistrationPaymentRequest $request): Registration
    {
        $category = $this->currentCategory();

        if ($category === null) {
            throw ValidationException::withMessages([
                'category' => 'Registration is not open at this time.',
            ]);
        }

        $participantType = $request->string('participant_type')->toString();
        $promoCode = $request->filled('promo_code')
            ? $request->string('promo_code')->toString()
            : ($request->filled('staff_code') ? $request->string('staff_code')->toString() : null);

        $paymentMethod = PaymentMethod::tryFrom($request->string('payment_method')->toString()) ?? PaymentMethod::BankTransfer;
        $amounts = $this->calculateFee($category, $participantType, $promoCode);

        $isFree = $amounts['usd'] <= 0 && $amounts['vnd'] <= 0;
        $feeRate = (! $isFree && $paymentMethod === PaymentMethod::OnePay)
            ? (float) config('onepay.fee_rate', 0.06)
            : 0.0;

        $processingFeeUsd = $isFree ? 0.0 : round($amounts['usd'] * $feeRate, 2);
        $totalUsd = $isFree ? 0.0 : round($amounts['usd'] + $processingFeeUsd, 2);

        $processingFeeVnd = $isFree ? 0 : (int) round($amounts['vnd'] * $feeRate);
        $totalVnd = $isFree ? 0 : (int) ($amounts['vnd'] + $processingFeeVnd);

        $title = $request->string('title')->toString();
        if ($title === 'Other') {
            $title = $request->string('other_title')->toString();
        }

        $registration = Registration::query()->create([
            'txn_ref' => $this->generateTxnRef(),
            'title' => $title,
            'full_name' => $request->string('full_name')->toString(),
            'email' => $request->string('email')->toString(),
            'paper_id' => $request->string('paper_id')->trim()->toString(),
            'phone' => $request->string('phone')->toString(),
            'affiliation' => $request->string('affiliation')->toString(),
            'home_address' => $request->string('home_address')->toString(),
            'bank_name' => $request->string('bank_name')->toString(),
            'swift_code' => $request->string('swift_code')->toString(),
            'bank_account_number' => $request->string('bank_account_number')->toString(),
            'account_holder_name' => $request->string('account_holder_name')->toString(),
            'iban' => $request->string('iban')->toString() ?: null,
            'country' => $request->string('country')->toString(),
            'passport_number' => $request->string('passport_number')->toString() ?: null,
            'dietary_requirement' => $request->string('dietary_requirement')->toString(),
            'dietary_other' => $request->string('dietary_other')->toString() ?: null,
            'category' => $category,
            'participant_type' => $participantType,
            'promo_code' => $promoCode ?: null,
            'amount_usd' => $amounts['usd'],
            'processing_fee_usd' => $processingFeeUsd,
            'total_amount_usd' => $totalUsd,
            'amount_vnd' => $amounts['vnd'],
            'processing_fee_vnd' => $processingFeeVnd,
            'total_amount_vnd' => $totalVnd,
            'payment_method' => $paymentMethod,
            'invoice_required' => $needsInvoice = ($isFree ? false : $request->boolean('invoice_required')),
            'invoice_name' => $needsInvoice ? $request->input('invoice_name') : null,
            'invoice_tax_code' => $needsInvoice ? $request->input('invoice_tax_code') : null,
            'invoice_address' => $needsInvoice ? $request->input('invoice_address') : null,
            'certificate_required' => $request->boolean('certificate_required'),
            'status' => $isFree ? RegistrationStatus::Paid : RegistrationStatus::Pending,
            'paid_at' => $isFree ? now() : null,
            'vnp_order_info' => 'ICDSAIA2026 registration',
        ]);

        $registration->update([
            'registration_id' => $this->formatRegistrationId($registration->id),
        ]);

        if ($request->hasFile('passport')) {
            $registration->update([
                'passport_path' => $this->storeUpload($request->file('passport'), $registration, 'passport'),
            ]);
        }

        if ($request->hasFile('student_proof')) {
            $registration->update([
                'student_proof_path' => $this->storeUpload($request->file('student_proof'), $registration, 'student_proof'),
            ]);
        }

        return $registration->fresh();
    }

    public function attachBankTransferProof(Registration $registration, UploadedFile $file): Registration
    {
        $oldPath = $registration->bank_transfer_proof_path;
        $newPath = $this->storeUpload($file, $registration, 'bank_transfer_proof');

        if ($oldPath && $oldPath !== $newPath) {
            Storage::disk('public')->delete($oldPath);
        }

        $registration->update(['bank_transfer_proof_path' => $newPath]);

        return $registration->fresh();
    }

    public function createOnepayCheckout(Registration $registration): string
    {
        return $this->onepay->createPaymentUrl($registration);
    }

    public function formatRegistrationId(int $id): string
    {
        return sprintf('ICDSAIA 2026 - %04d', $id);
    }

    public function sendConfirmationEmail(Registration $registration, bool $force = false): bool
    {
        if (! $force && $registration->confirmation_email_sent_at) {
            return false;
        }

        try {
            Mail::to($registration->email)->send(new RegistrationConfirmationMail($registration));

            $registration->update([
                'confirmation_email_sent_at' => now(),
            ]);

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }

    public function sendCancelledEmail(Registration $registration): bool
    {
        try {
            Mail::to($registration->email)->send(new RegistrationCancelledMail($registration));

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }

    public function sendFailedEmail(Registration $registration, ?string $reason = null): bool
    {
        try {
            Mail::to($registration->email)->send(new RegistrationFailedMail($registration, $reason));

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }


    public function markAsPaid(Registration $registration, bool $sendEmail = true): Registration
    {
        $wasPaid = $registration->isPaid();

        $registration->update([
            'status' => RegistrationStatus::Paid,
            'paid_at' => $registration->paid_at ?? now(),
            'ipn_confirmed_at' => $registration->ipn_confirmed_at ?? now(),
        ]);

        $registration = $registration->fresh();

        if ($sendEmail && ! $wasPaid) {
            $this->sendConfirmationEmail($registration);
        }

        return $registration;
    }

    public function markAsFailed(Registration $registration, ?string $reason = null): Registration
    {
        if ($registration->isPaid()) {
            return $registration;
        }

        $registration->update([
            'status' => RegistrationStatus::Failed,
            'vnp_response_code' => '99',
            'vnp_transaction_status' => $reason ?: ($registration->vnp_transaction_status ?: 'FAILED'),
        ]);

        return $registration->fresh();
    }

    public function markAsPending(Registration $registration): Registration
    {
        $registration->update([
            'status' => RegistrationStatus::Pending,
            'paid_at' => null,
        ]);

        return $registration->fresh();
    }

    private function generateTxnRef(): string
    {
        return 'ICD'.now()->format('ymdHis').random_int(1000, 9999);
    }

    private function storeUpload(UploadedFile $file, Registration $registration, string $prefix): string
    {
        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension());

        return $file->storeAs(
            "registrations/{$registration->id}",
            "{$prefix}.{$extension}",
            'public',
        );
    }
}
