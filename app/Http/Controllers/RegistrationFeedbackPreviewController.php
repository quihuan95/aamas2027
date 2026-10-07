<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Enums\RegistrationStatus;
use App\Models\Registration;
use Illuminate\Http\Response;
use Illuminate\View\View;

class RegistrationFeedbackPreviewController extends Controller
{
    public function index(): View
    {
        return view('registration.payment.preview-index', [
            'supportEmail' => config('registration.support_email'),
        ]);
    }

    public function ui(string $scenario): View
    {
        $registration = $this->sample($scenario);
        $supportEmail = config('registration.support_email');

        return match ($scenario) {
            'paypal-success' => view('registration.payment.return', [
                'signatureValid' => true,
                'registration' => $registration,
                'message' => null,
                'supportEmail' => $supportEmail,
            ]),
            'paypal-cancelled' => view('registration.payment.return', [
                'signatureValid' => true,
                'registration' => $registration,
                'message' => null,
                'supportEmail' => $supportEmail,
            ]),
            'paypal-failed' => view('registration.payment.return', [
                'signatureValid' => true,
                'registration' => $registration,
                'message' => null,
                'supportEmail' => $supportEmail,
            ]),
            'bank-transfer' => view('registration.payment.bank-transfer', [
                'registration' => $registration,
                'wireTransfer' => config('registration.wire_transfer'),
                'supportEmail' => $supportEmail,
            ]),
            'status-paypal-paid' => view('registration.payment.status', [
                'registration' => $registration,
                'supportEmail' => $supportEmail,
                'wireTransfer' => config('registration.wire_transfer'),
            ]),
            'status-bank-pending' => view('registration.payment.status', [
                'registration' => $registration,
                'supportEmail' => $supportEmail,
                'wireTransfer' => config('registration.wire_transfer'),
            ]),
            default => abort(404, 'Unknown preview scenario.'),
        };
    }

    public function email(string $scenario): Response
    {
        $registration = $this->sample($scenario);

        $view = match ($scenario) {
            'email-paypal', 'email-bank', 'email-success' => 'emails.registration-confirmation',
            'email-cancelled' => 'emails.registration-cancelled',
            'email-failed' => 'emails.registration-failed',
            default => abort(404, 'Unknown email preview scenario.'),
        };

        $html = view($view, [
            'registration' => $registration,
            'reason' => 'Bank declined transaction (Insufficient funds)',
        ])->render();

        return response($html);
    }

    private function sample(string $scenario): Registration
    {
        $registration = new Registration([
            'registration_id' => 'ICDSAIA 2026 - 0001',
            'txn_ref' => 'ICDPREVIEW0001',
            'title' => 'Dr.',
            'full_name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '+84 912 345 678',
            'affiliation' => 'East Asia University of Technology',
            'country' => 'Vietnam',
            'category' => 'early_bird',
            'participant_type' => 'delegate',
            'amount_usd' => 230,
            'processing_fee_usd' => 10.59,
            'total_amount_usd' => 240.59,
            'amount_vnd' => 6095000,
            'invoice_required' => false,
            'certificate_required' => true,
        ]);

        $registration->id = 1;
        $registration->created_at = now();
        $registration->updated_at = now();

        return match ($scenario) {
            'paypal-success', 'status-paypal-paid', 'email-paypal' => tap($registration, function (Registration $item): void {
                $item->payment_method = PaymentMethod::Paypal;
                $item->status = RegistrationStatus::Paid;
                $item->paid_at = now();
            }),
            'paypal-cancelled' => tap($registration, function (Registration $item): void {
                $item->payment_method = PaymentMethod::Paypal;
                $item->status = RegistrationStatus::Cancelled;
            }),
            'paypal-failed' => tap($registration, function (Registration $item): void {
                $item->payment_method = PaymentMethod::Paypal;
                $item->status = RegistrationStatus::Failed;
            }),
            'bank-transfer', 'status-bank-pending', 'email-bank' => tap($registration, function (Registration $item): void {
                $item->payment_method = PaymentMethod::BankTransfer;
                $item->status = RegistrationStatus::Pending;
                $item->processing_fee_usd = 0;
                $item->total_amount_usd = 230;
            }),
            default => abort(404, 'Unknown preview scenario.'),
        };
    }
}
