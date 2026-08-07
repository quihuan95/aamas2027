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

                    // Capture did not complete (e.g. insufficient funds) — mark Failed.
                    // User cannot reuse this registration; they must submit a new one.
                    if ($this->shouldMarkPaypalAttemptFailed($registration)) {
                        $registration = $this->registrations->markAsFailed(
                            $registration,
                            $registration->vnp_transaction_status ?: 'CAPTURE_INCOMPLETE',
                        );
                    }
                } catch (\Throwable $e) {
                    report($e);

                    // Capture API failed — sync from PayPal; if still not paid, mark Failed.
                    try {
                        if ($registration->isPending()) {
                            $registration = $this->paypal->syncRegistrationFromPaypal($registration, $orderId);
                        }

                        if ($wasPending && $registration->isPaid()) {
                            $this->registrations->sendConfirmationEmail($registration);
                            $message = null;
                        } elseif ($registration->isPaid() || $registration->status === RegistrationStatus::Cancelled) {
                            $message = null;
                        } elseif ($this->shouldMarkPaypalAttemptFailed($registration)) {
                            $reason = $registration->vnp_transaction_status ?: 'CAPTURE_FAILED';
                            $registration = $this->registrations->markAsFailed($registration, $reason);
                            $message = 'Your PayPal payment was unsuccessful. Please register again to retry. Contact support if money was deducted.';
                        } else {
                            $message = 'Unable to confirm PayPal payment yet. Please contact support if money was deducted.';
                        }
                    } catch (\Throwable $syncError) {
                        report($syncError);
                        $registration = $this->registrations->markAsFailed($registration, 'CAPTURE_FAILED');
                        $message = 'Your PayPal payment was unsuccessful. Please register again to retry. Contact support if money was deducted.';
                    }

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

    /**
     * Pending PayPal attempts that are not still awaiting processor confirmation
     * should be closed as Failed so the user registers a new submission.
     */
    private function shouldMarkPaypalAttemptFailed(?Registration $registration): bool
    {
        if (! $registration?->isPending()) {
            return false;
        }

        $paypalStatus = strtoupper((string) $registration->vnp_transaction_status);

        // Rare: capture accepted but still processing — keep Pending for admin follow-up.
        return $paypalStatus !== 'PENDING';
    }
}
