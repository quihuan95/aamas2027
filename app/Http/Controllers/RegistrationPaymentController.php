<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Http\Requests\StoreRegistrationPaymentRequest;
use App\Models\Registration;
use App\Services\RegistrationService;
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
            'paypalFees' => config('registration.paypal_fees'),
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

        if ($registration->payment_method === PaymentMethod::BankTransfer) {
            $this->registrations->sendConfirmationEmail($registration);

            return redirect()->route('registration.payment.bank-transfer', $registration);
        }

        try {
            $approveUrl = $this->registrations->createPaypalCheckout($registration);
        } catch (\Throwable $e) {
            report($e);

            $message = 'Unable to start PayPal checkout. Please try again or use bank transfer.';

            if (app()->hasDebugModeEnabled()) {
                $message .= ' ('.$e->getMessage().')';
            }

            return redirect()
                ->route('registration.payment.status', $registration)
                ->with('error', $message);
        }

        return redirect()->away($approveUrl);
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

    public function status(Registration $registration): View
    {
        return view('registration.payment.status', [
            'registration' => $registration,
            'supportEmail' => config('registration.support_email'),
            'wireTransfer' => config('registration.wire_transfer'),
        ]);
    }

    public function checkForm(Request $request): View
    {
        return view('registration.payment.check', [
            'txnRef' => $request->query('txn_ref', ''),
            'supportEmail' => config('registration.support_email'),
        ]);
    }

    public function check(Request $request): View
    {
        $validated = $request->validate([
            'txn_ref' => ['required', 'string', 'max:64'],
        ]);

        $registration = Registration::query()
            ->where(function ($query) use ($validated) {
                $query->where('txn_ref', $validated['txn_ref'])
                    ->orWhere('registration_id', $validated['txn_ref']);
            })
            ->first();

        return view('registration.payment.check', [
            'txnRef' => $validated['txn_ref'],
            'registration' => $registration,
            'supportEmail' => config('registration.support_email'),
        ]);
    }
}
