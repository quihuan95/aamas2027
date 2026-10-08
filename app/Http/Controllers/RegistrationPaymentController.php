<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Http\Requests\StoreRegistrationPaymentRequest;
use App\Models\Registration;
use App\Services\RegistrationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrationPaymentController extends Controller
{
    public function __construct(
        private readonly RegistrationService $registrations,
    ) {}

    public function create(): View
    {
        $currentCategory = $this->registrations->currentCategory();

        return view('registration.payment.create', [
            'categories' => config('registration.categories'),
            'participantTypes' => config('registration.participant_types'),
            'fees' => config('registration.fees'),
            'titles' => config('registration.titles'),
            'dietaryRequirements' => config('registration.dietary_requirements'),
            'wireTransfer' => config('registration.wire_transfer'),
            'supportEmail' => config('registration.support_email'),
            'currentCategory' => $currentCategory,
            'registrationOpen' => $currentCategory !== null,
        ]);
    }

    public function store(StoreRegistrationPaymentRequest $request): RedirectResponse
    {
        $registration = $this->registrations->createFromRequest($request);

        $this->registrations->sendConfirmationEmail($registration);

        if ($registration->payment_method === PaymentMethod::BankTransfer) {
            return redirect()->route('registration.payment.bank-transfer', $registration);
        }

        if ($registration->payment_method === PaymentMethod::OnePay) {
            try {
                $approveUrl = $this->registrations->createOnepayCheckout($registration);
            } catch (\Throwable $e) {
                report($e);

                $message = 'Unable to start OnePay checkout. Please try again or use bank transfer.';

                if (app()->hasDebugModeEnabled()) {
                    $message .= ' (' . $e->getMessage() . ')';
                }

                return redirect()
                    ->route('registration.payment.status', $registration)
                    ->with('error', $message);
            }

            return redirect()->away($approveUrl);
        }

        return redirect()->route('registration.payment.status', $registration);
    }

    public function verifyStaffCode(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'staff_code' => ['required', 'string', 'max:100'],
        ]);

        $valid = $this->registrations->isValidStaffCode($validated['staff_code']);

        return response()->json([
            'valid' => $valid,
            'message' => $valid ? 'Staff code verified.' : 'The EAUT staff code is invalid.',
        ]);
    }

    public function verifyPromoCode(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'promo_code' => ['required', 'string', 'max:100'],
        ]);

        $code = $validated['promo_code'];
        $valid = $this->registrations->isValidSpecialCode($code) || $this->registrations->isValidStaffCode($code);

        return response()->json([
            'valid' => $valid,
            'is_free' => $valid,
            'message' => $valid
                ? 'Special code verified! 100% Free registration applied.'
                : 'The special / promo code is invalid.',
        ]);
    }

    public function bankTransfer(Registration $registration): View
    {
        abort_unless($registration->isBankTransfer(), 404);

        return view('registration.payment.bank-transfer', [
            'registration' => $registration,
            'wireTransfer' => config('registration.wire_transfer'),
            'supportEmail' => config('registration.support_email'),
        ]);
    }

    public function proofForm(Registration $registration): View
    {
        abort_unless($registration->isBankTransfer() && ! $registration->isFree(), 404);

        return view('registration.payment.proof', [
            'registration' => $registration,
            'wireTransfer' => config('registration.wire_transfer'),
            'supportEmail' => config('registration.support_email'),
        ]);
    }

    public function proofStore(Request $request, Registration $registration): RedirectResponse
    {
        abort_unless($registration->isBankTransfer() && ! $registration->isFree(), 404);

        if ($registration->isPaid()) {
            return back()->with('error', 'This registration has already been confirmed as paid.');
        }

        $request->validate([
            'bank_transfer_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'bank_transfer_proof.required' => 'Please upload proof of bank transfer.',
        ]);

        $this->registrations->attachBankTransferProof($registration, $request->file('bank_transfer_proof'));

        return back()
            ->with('success', 'Thank you. Your proof of bank transfer has been received. The EAUT accounting team will confirm the payment and update your Payment Status.');
    }

    public function proofFind(): View
    {
        return view('registration.payment.proof-find', [
            'supportEmail' => config('registration.support_email'),
        ]);
    }

    public function proofLookup(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'registration_id' => ['required', 'string', 'max:64'],
            'email' => ['required', 'email', 'max:255'],
        ]);

        $registrationId = trim($validated['registration_id']);

        $registration = Registration::query()
            ->where(function ($query) use ($registrationId) {
                $query->where('registration_id', $registrationId)
                    ->orWhere('txn_ref', $registrationId);
            })
            ->whereRaw('LOWER(email) = ?', [mb_strtolower(trim($validated['email']))])
            ->first();

        if (! $registration || ! $registration->isBankTransfer()) {
            return back()->withInput()->withErrors([
                'registration_id' => 'No bank transfer registration matches this Registration ID and email.',
            ]);
        }

        if ($registration->isFree()) {
            return back()->withInput()->withErrors([
                'registration_id' => 'No payment is required for this registration.',
            ]);
        }

        return redirect()->to($registration->bankTransferProofUploadUrl());
    }

    public function status(Registration $registration): View
    {
        return view('registration.payment.status', [
            'registration' => $registration,
            'supportEmail' => config('registration.support_email'),
            'wireTransfer' => config('registration.wire_transfer'),
        ]);
    }

    public function check(Request $request): View|RedirectResponse
    {
        // Prefer PRG: POST lookups redirect to GET so refresh never re-posts (avoids 419).
        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'txn_ref' => ['required', 'string', 'max:64'],
            ]);

            return redirect()->route('registration.payment.check', [
                'txn_ref' => $validated['txn_ref'],
            ]);
        }

        $txnRef = trim((string) $request->query('txn_ref', ''));

        if ($txnRef === '') {
            return view('registration.payment.check', [
                'txnRef' => '',
                'supportEmail' => config('registration.support_email'),
            ]);
        }

        if (strlen($txnRef) > 64) {
            return view('registration.payment.check', [
                'txnRef' => $txnRef,
                'registration' => null,
                'supportEmail' => config('registration.support_email'),
            ]);
        }

        $registration = Registration::query()
            ->where(function ($query) use ($txnRef) {
                $query->where('txn_ref', $txnRef)
                    ->orWhere('registration_id', $txnRef);
            })
            ->first();

        return view('registration.payment.check', [
            'txnRef' => $txnRef,
            'registration' => $registration,
            'supportEmail' => config('registration.support_email'),
        ]);
    }
}
