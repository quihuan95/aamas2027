<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Services\OnepayService;
use App\Services\RegistrationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OnepayCallbackController extends Controller
{
    public function __construct(
        private readonly OnepayService $onepay,
        private readonly RegistrationService $registrations,
    ) {}

    /**
     * OnePay redirects the user here after payment.
     *
     * Flow (per ONEPAY-GUIDE-GENERIC.md §7–§8):
     *   1. Verify vpc_SecureHash.
     *   2. Locate registration by txn_ref.
     *   3. Idempotency: skip side-effects if already paid.
     *   4. Read vpc_TxnResponseCode.
     *   5. Update status and send confirmation email.
     *   6. Render result view.
     */
    public function return(Request $request): View
    {
        $params = $request->query();
        $signatureValid = $this->onepay->verifyCallback($params);

        $this->onepay->logCallback($params, $signatureValid);

        $registration = null;
        $message = null;
        $wasPending = false;

        if (! $signatureValid) {
            $message = 'Invalid payment signature. Please contact support if money was deducted.';
        } else {
            $txnRef = $params['vpc_MerchTxnRef'] ?? ($request->query('txn_ref') ?? null);

            $registration = $txnRef
                ? Registration::query()->where('txn_ref', $txnRef)->first()
                : null;

            if (! $registration) {
                $message = 'Registration order not found.';
            } else {
                $wasPending = $registration->isPending();
                $responseCode = (string) ($params['vpc_TxnResponseCode'] ?? '');

                if (! $registration->isPending()) {
                    // Already processed — idempotent, just show current status.
                } elseif ($responseCode === '0') {
                    $registration = $this->registrations->markAsPaid($registration, sendEmail: false);

                    $registration->update([
                        'onepay_txn_ref'           => $params['vpc_TransactionNo'] ?? null,
                        'onepay_response_code'      => $responseCode,
                        'onepay_transaction_status' => 'SUCCESS',
                        'vnp_pay_date'              => now()->format('YmdHis'),
                    ]);

                    $registration = $registration->fresh();

                    if ($wasPending && $registration->isPaid()) {
                        $this->registrations->sendConfirmationEmail($registration);
                    }
                } elseif ($responseCode === '99') {
                    $registration->update([
                        'status'                    => \App\Enums\RegistrationStatus::Cancelled,
                        'onepay_response_code'      => $responseCode,
                        'onepay_transaction_status' => 'CANCELLED',
                    ]);
                    $registration = $registration->fresh();

                    if ($wasPending) {
                        $this->registrations->sendCancelledEmail($registration);
                    }
                } else {
                    $reason = $this->onepay->mapResponseCode($responseCode);

                    $registration->update([
                        'status'                    => \App\Enums\RegistrationStatus::Failed,
                        'onepay_response_code'      => $responseCode,
                        'onepay_transaction_status' => 'FAILED',
                    ]);
                    $registration = $registration->fresh();

                    if ($wasPending) {
                        $this->registrations->sendFailedEmail($registration, $reason);
                    }

                    $message = 'Payment was unsuccessful (' . $reason . '). Please register again.';
                }
            }
        }

        return view('registration.payment.return', [
            'signatureValid' => $signatureValid,
            'registration'   => $registration,
            'message'        => $message,
            'supportEmail'   => config('registration.support_email'),
        ]);
    }
}
