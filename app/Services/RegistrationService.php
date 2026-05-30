<?php

namespace App\Services;

use App\Enums\PaymentMethod;
use App\Enums\RegistrationStatus;
use App\Http\Requests\StoreRegistrationPaymentRequest;
use App\Mail\RegistrationConfirmationMail;
use App\Models\Registration;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class RegistrationService
{
    public function __construct(
        private readonly VnpayService $vnpay,
    ) {}

    /**
     * @return array{usd: int, vnd: int}
     */
    public function calculateFee(string $category, string $participantType): array
    {
        $fee = config("registration.fees.{$category}.{$participantType}");

        if (! is_array($fee)) {
            throw new \InvalidArgumentException('Invalid registration category or participant type.');
        }

        return [
            'usd' => (int) $fee['usd'],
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

        $amounts = $this->calculateFee(
            $category,
            $request->string('participant_type')->toString(),
        );

        $registration = Registration::query()->create([
            'txn_ref' => $this->vnpay->generateTxnRef(),
            'title' => $request->string('title')->toString(),
            'full_name' => $request->string('full_name')->toString(),
            'email' => $request->string('email')->toString(),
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
            'participant_type' => $request->string('participant_type')->toString(),
            'amount_usd' => $amounts['usd'],
            'amount_vnd' => $amounts['vnd'],
            'payment_method' => PaymentMethod::Online,
            'status' => RegistrationStatus::Pending,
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

    public function formatRegistrationId(int $id): string
    {
        return sprintf('ICDSAIA 2026 - %04d', $id);
    }

    public function sendConfirmationEmail(Registration $registration): void
    {
        Mail::to($registration->email)->send(new RegistrationConfirmationMail($registration));
    }

    private function storeUpload(UploadedFile $file, Registration $registration, string $prefix): string
    {
        $extension = $file->getClientOriginalExtension();

        return $file->storeAs(
            "registrations/{$registration->id}",
            "{$prefix}.{$extension}",
            'public',
        );
    }
}
