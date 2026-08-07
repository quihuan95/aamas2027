<?php

namespace App\Http\Controllers;

use App\Enums\RegistrationStatus;
use App\Models\Registration;
use App\Services\PaypalService;
use App\Services\RegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaypalCallbackController extends Controller
{
    public function __construct(
        private readonly PaypalService $paypal,
        private readonly RegistrationService $registrations,
    ) {}

    public function mock(Request $request): View
    {
        abort_unless($this->paypal->isMock(), 404);

        $registration = $this->findRegistration($request);

        abort_unless($registration, 404);

        return view('registration.payment.paypal-mock', [
            'registration' => $registration,
            'token' => $request->query('token', $registration->paypal_order_id),
            'supportEmail' => config('registration.support_email'),
        ]);
    }

    public function mockComplete(Request $request): RedirectResponse
    {
        abort_unless($this->paypal->isMock(), 404);

        $validated = $request->validate([
            'token' => ['required', 'string'],
            'result' => ['required', 'in:success,failed,cancelled'],
        ]);

        $registration = Registration::query()
            ->where('paypal_order_id', $validated['token'])
            ->firstOrFail();

        if ($validated['result'] === 'success') {
            return redirect()->route('payment.paypal.return', [
                'token' => $validated['token'],
            ]);
        }

        if ($validated['result'] === 'cancelled') {
            return redirect()->route('payment.paypal.cancel', [
                'registration_id' => $registration->registration_id,
            ]);
        }

        if ($registration->isPending()) {
            $registration->update([
                'status' => RegistrationStatus::Failed,
                'vnp_response_code' => '99',
                'vnp_transaction_status' => 'FAILED',
            ]);
        }

        return redirect()->route('registration.payment.status', $registration)
            ->with('error', 'Simulated unsuccessful PayPal payment.');
    }

    public function return(Request $request): View
    {
        $orderId = $request->query('token') ?: $request->query('order_id');
        $message = null;
        $registration = null;
        $wasPending = false;

        if (! $orderId) {
            $message = 'Missing PayPal order reference.';
        } else {
            $registration = Registration::query()
                ->where('paypal_order_id', $orderId)
                ->first();

            if (! $registration) {
                $message = 'Registration order not found.';
            } else {
                $wasPending = $registration->isPending();

                try {
                    if ($registration->isPending()) {
                        $capture = $this->paypal->captureOrder($orderId);
                        $registration = $this->paypal->applyCaptureResult($registration, $capture);
                    }

                    if ($wasPending && $registration->isPaid()) {
                        $this->registrations->sendConfirmationEmail($registration);
                    }
                } catch (\Throwable) {
                    $message = 'Unable to confirm PayPal payment. Please contact support if money was deducted.';
                    $registration = $registration->fresh();
                }
            }
        }

        return view('registration.payment.return', [
            'signatureValid' => true,
            'registration' => $registration,
            'message' => $message,
            'supportEmail' => config('registration.support_email'),
        ]);
    }

    public function cancel(Request $request): View
    {
        $registration = $this->findRegistration($request);

        if ($registration?->isPending()) {
            $registration = $this->paypal->markCancelled($registration);
        }

        return view('registration.payment.return', [
            'signatureValid' => true,
            'registration' => $registration,
            'message' => null,
            'supportEmail' => config('registration.support_email'),
        ]);
    }

    private function findRegistration(Request $request): ?Registration
    {
        $registrationId = $request->query('registration_id');
        $txnRef = $request->query('txn_ref');
        $token = $request->query('token');

        if (filled($registrationId)) {
            return Registration::query()
                ->where('registration_id', $registrationId)
                ->first();
        }

        if (filled($token)) {
            return Registration::query()
                ->where('paypal_order_id', $token)
                ->first();
        }

        if (filled($txnRef)) {
            return Registration::query()
                ->where('txn_ref', $txnRef)
                ->first();
        }

        return null;
    }
}
