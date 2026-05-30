<?php

namespace App\Http\Controllers;

use App\Enums\RegistrationStatus;
use App\Http\Requests\StoreRegistrationPaymentRequest;
use App\Models\Registration;
use App\Services\RegistrationService;
use App\Services\VnpayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrationPaymentController extends Controller
{
    public function __construct(
        private readonly VnpayService $vnpay,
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
            'vnpayBankCodes' => config('registration.vnpay_bank_codes'),
            'supportEmail' => config('registration.support_email'),
            'currentCategory' => $currentCategory,
            'registrationOpen' => $currentCategory !== null,
        ]);
    }

    public function store(StoreRegistrationPaymentRequest $request): RedirectResponse
    {
        $registration = $this->registrations->createFromRequest($request);

        $paymentUrl = $this->vnpay->buildPaymentUrl(
            $registration,
            $request->string('language')->toString(),
            $request->string('bank_code')->toString(),
        );

        return redirect()->away($paymentUrl);
    }

    public function status(Registration $registration): View
    {
        return view('registration.payment.status', [
            'registration' => $registration,
            'supportEmail' => config('registration.support_email'),
        ]);
    }

    public function autoCheck(Registration $registration): JsonResponse
    {
        if (! $registration->isPending()) {
            return response()->json([
                'status' => $registration->status->value,
                'label' => $registration->status->label(),
                'paid_at' => $registration->paid_at?->toIso8601String(),
                'ipn_confirmed_at' => $registration->ipn_confirmed_at?->toIso8601String(),
            ]);
        }

        $query = $this->vnpay->queryTransaction($registration);
        $responseCode = $query['data']['vnp_ResponseCode'] ?? null;
        $transactionStatus = $query['data']['vnp_TransactionStatus'] ?? null;
        $wasPending = $registration->isPending();

        if ($responseCode === '00' && $transactionStatus === '00') {
            $registration->status = RegistrationStatus::Paid;
            $registration->paid_at = now();
            $registration->vnp_response_code = $responseCode;
            $registration->vnp_transaction_status = $transactionStatus;
            $registration->vnp_transaction_no = $query['data']['vnp_TransactionNo'] ?? $registration->vnp_transaction_no;
            $registration->vnp_pay_date = $query['data']['vnp_PayDate'] ?? $registration->vnp_pay_date;
            $registration->save();
            $registration->refresh();

            if ($wasPending) {
                $this->registrations->sendConfirmationEmail($registration);
            }
        } elseif ($responseCode === '24' && $registration->isPending()) {
            $registration->status = RegistrationStatus::Cancelled;
            $registration->vnp_response_code = $responseCode;
            $registration->save();
            $registration->refresh();
        } elseif ($responseCode !== null && $responseCode !== '00' && $registration->isPending()) {
            $registration->status = RegistrationStatus::Failed;
            $registration->vnp_response_code = $responseCode;
            $registration->vnp_transaction_status = $transactionStatus;
            $registration->save();
            $registration->refresh();
        }

        return response()->json([
            'status' => $registration->status->value,
            'label' => $registration->status->label(),
            'paid_at' => $registration->paid_at?->toIso8601String(),
            'ipn_confirmed_at' => $registration->ipn_confirmed_at?->toIso8601String(),
            'vnp_response_code' => $query['data']['vnp_ResponseCode'] ?? $registration->vnp_response_code,
            'vnp_transaction_status' => $query['data']['vnp_TransactionStatus'] ?? $registration->vnp_transaction_status,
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
            'query_vnpay' => ['nullable', 'boolean'],
        ]);

        $registration = Registration::query()
            ->where(function ($query) use ($validated) {
                $query->where('txn_ref', $validated['txn_ref'])
                    ->orWhere('registration_id', $validated['txn_ref']);
            })
            ->first();

        $vnpayQuery = null;

        if ($registration && $request->boolean('query_vnpay')) {
            $vnpayQuery = $this->vnpay->queryTransaction($registration);

            $transactionStatus = $vnpayQuery['data']['vnp_TransactionStatus'] ?? null;
            $responseCode = $vnpayQuery['data']['vnp_ResponseCode'] ?? null;
            $wasPending = $registration->isPending();

            if ($responseCode === '00' && $transactionStatus === '00' && $wasPending) {
                $registration->status = RegistrationStatus::Paid;
                $registration->paid_at = now();
                $registration->vnp_response_code = $responseCode;
                $registration->vnp_transaction_status = $transactionStatus;
                $registration->save();
                $registration->refresh();
                $this->registrations->sendConfirmationEmail($registration);
            }
        }

        return view('registration.payment.check', [
            'txnRef' => $validated['txn_ref'],
            'registration' => $registration,
            'vnpayQuery' => $vnpayQuery,
            'supportEmail' => config('registration.support_email'),
        ]);
    }
}
