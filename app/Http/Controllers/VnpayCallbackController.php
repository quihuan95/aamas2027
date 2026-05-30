<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Services\RegistrationService;
use App\Services\VnpayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VnpayCallbackController extends Controller
{
    public function __construct(
        private readonly VnpayService $vnpay,
        private readonly RegistrationService $registrations,
    ) {}

    public function return(Request $request): View
    {
        $inputData = $this->vnpay->extractVnpParams($request->query());
        $signatureValid = $this->vnpay->isValidSignature($inputData);
        $registration = null;
        $message = null;
        $wasPending = false;

        if (! $signatureValid) {
            $message = 'Invalid payment signature. Please contact support if money was deducted.';
        } else {
            $txnRef = $inputData['vnp_TxnRef'] ?? null;
            $registration = $txnRef
                ? Registration::query()->where('txn_ref', $txnRef)->first()
                : null;

            if (! $registration) {
                $message = 'Registration order not found.';
            } else {
                $wasPending = $registration->isPending();
                $vnpAmount = isset($inputData['vnp_Amount']) ? (int) $inputData['vnp_Amount'] / 100 : null;

                if ($vnpAmount !== null && $vnpAmount !== (int) $registration->amount_vnd) {
                    $message = 'Paid amount does not match the registration fee.';
                } else {
                    $registration = $this->vnpay->applyPaymentResult($registration, $inputData, fromIpn: false);

                    if ($wasPending && $registration->isPaid()) {
                        $this->registrations->sendConfirmationEmail($registration);
                    }
                }
            }
        }

        return view('registration.payment.return', [
            'signatureValid' => $signatureValid,
            'inputData' => $inputData,
            'registration' => $registration?->fresh(),
            'message' => $message,
            'supportEmail' => config('registration.support_email'),
        ]);
    }

    public function ipn(Request $request): JsonResponse
    {
        $inputData = $this->vnpay->extractVnpParams($request->query());
        $returnData = ['RspCode' => '99', 'Message' => 'Unknown error'];

        try {
            if (! $this->vnpay->isValidSignature($inputData)) {
                return response()->json(['RspCode' => '97', 'Message' => 'Invalid signature']);
            }

            $txnRef = $inputData['vnp_TxnRef'] ?? '';
            $registration = Registration::query()->where('txn_ref', $txnRef)->first();

            if (! $registration) {
                return response()->json(['RspCode' => '01', 'Message' => 'Order not found']);
            }

            $vnpAmount = isset($inputData['vnp_Amount']) ? (int) $inputData['vnp_Amount'] / 100 : 0;

            if ($vnpAmount !== (int) $registration->amount_vnd) {
                return response()->json(['RspCode' => '04', 'Message' => 'Invalid amount']);
            }

            if ($registration->isPaid() && $registration->ipn_confirmed_at) {
                return response()->json(['RspCode' => '02', 'Message' => 'Order already confirmed']);
            }

            $wasPending = $registration->isPending();
            $registration = $this->vnpay->applyPaymentResult($registration, $inputData, fromIpn: true);

            if ($wasPending && $registration->isPaid()) {
                $this->registrations->sendConfirmationEmail($registration);
            }

            return response()->json(['RspCode' => '00', 'Message' => 'Confirm Success']);
        } catch (\Throwable) {
            return response()->json($returnData);
        }
    }
}
