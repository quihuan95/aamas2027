@extends('layouts.app')

@section('title', 'Registration Status - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-12">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl font-bold text-gray-900 mb-6">Registration Status</h1>

      @if (session('error'))
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">{{ session('error') }}</div>
      @endif

      <div class="mb-6 rounded-lg border px-4 py-3 {{ $registration->isPaid() ? 'border-green-200 bg-green-50 text-green-900' : ($registration->status->value === 'failed' ? 'border-red-200 bg-red-50 text-red-900' : ($registration->status->value === 'cancelled' ? 'border-amber-200 bg-amber-50 text-amber-900' : 'border-blue-200 bg-blue-50 text-blue-900')) }}">
        <p class="font-semibold text-lg">{{ $registration->status->label() }}</p>
        @if ($registration->isBankTransfer() && $registration->isPending())
          <p class="text-sm mt-1">
            @if ($registration->bank_transfer_proof_path)
              Awaiting bank transfer confirmation. Your proof of payment has been received.
            @else
              Awaiting bank transfer confirmation. Please send proof of payment to {{ $supportEmail }}.
            @endif
          </p>
        @elseif ($registration->isFree())
          <p class="text-sm mt-1">No payment is required for this registration.</p>
        @elseif ($registration->isPaid() && $registration->paid_at)
          <p class="text-sm mt-1">Paid at {{ $registration->paid_at->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i') }}.</p>
        @endif
      </div>

      <dl class="rounded-xl border border-gray-200 divide-y divide-gray-200 text-sm mb-8">
        <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">Registration ID</dt><dd class="font-medium text-right">{{ $registration->registration_id }}</dd></div>
        <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">Name</dt><dd class="font-medium text-right">{{ $registration->displayName() }}</dd></div>
        <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">Email</dt><dd class="font-medium text-right">{{ $registration->email }}</dd></div>
        @if (filled($registration->paper_id))
          <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">Paper ID</dt><dd class="font-medium text-right">{{ $registration->paper_id }}</dd></div>
        @endif
        <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">Country</dt><dd class="font-medium text-right">{{ $registration->country }}</dd></div>
        <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">Conference type</dt><dd class="font-medium text-right">{{ $registration->participantTypeLabel() }}</dd></div>
        <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">Registration period</dt><dd class="font-medium text-right">{{ $registration->categoryLabel() }}</dd></div>
        <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">Conference fee</dt><dd class="font-medium text-right">{{ number_format((float) $registration->amount_usd, 2) }} USD / {{ number_format($registration->amount_vnd) }} VND</dd></div>
        @if ((float) $registration->processing_fee_usd > 0 || (int) $registration->processing_fee_vnd > 0)
          <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">OnePay platform fee (6%)</dt><dd class="font-medium text-right">{{ number_format((float) $registration->processing_fee_usd, 2) }} USD / {{ number_format($registration->processing_fee_vnd) }} VND</dd></div>
          <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-900 font-semibold shrink-0">Total amount</dt><dd class="font-bold text-right text-primary">{{ number_format((float) $registration->payableUsd(), 2) }} USD / {{ number_format($registration->payableVnd()) }} VND</dd></div>
        @endif
        @unless ($registration->isFree())
          <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">Payment type</dt><dd class="font-medium text-right">{{ $registration->paymentMethodLabel() }}</dd></div>
        @endunless
        @unless ($registration->isFree())
          <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">Invoice</dt><dd class="font-medium text-right">{{ $registration->invoice_required ? 'Yes' : 'No' }}</dd></div>
        @endunless
        <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">Certificate</dt><dd class="font-medium text-right">{{ $registration->certificate_required ? 'Yes' : 'No' }}</dd></div>
      </dl>

      @if ($registration->isBankTransfer() && $registration->isPending())
        <div class="rounded-xl border border-gray-200 p-6 text-sm text-gray-700 space-y-2 mb-8">
          <p class="font-semibold text-gray-900">Wire Transfer details</p>
          <p><strong>Account Holder:</strong> {{ $wireTransfer['account_holder'] }}</p>
          <p><strong>Account Number:</strong> {{ $wireTransfer['account_number'] }}</p>
          <p><strong>Bank:</strong> {{ $wireTransfer['bank'] }}</p>
          <p><strong>SWIFT code:</strong> {{ $wireTransfer['swift_code'] }}</p>
          <p><strong>Payment reference:</strong> {{ $registration->bankTransferReference() }}</p>
          <p class="text-xs text-gray-500">Use this reference (includes your Paper ID) so we can match your payment.</p>
        </div>
      @endif

      <p class="text-sm text-gray-600 mb-6">Need help? Contact <a href="mailto:{{ $supportEmail }}" class="text-primary underline">{{ $supportEmail }}</a></p>

      <div class="flex flex-wrap gap-4">
        <a href="{{ route('home') }}" class="inline-flex items-center justify-center rounded-lg bg-primary px-5 py-2.5 text-sm font-bold text-white hover:bg-primary-dark">Back to home</a>
      </div>
    </div>
  </section>
@endsection
