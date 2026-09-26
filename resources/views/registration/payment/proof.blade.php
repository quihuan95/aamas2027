@extends('layouts.app')

@section('title', 'Upload Proof of Bank Transfer - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-12">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
      @include('registration.payment.partials.flash')

      <h1 class="text-3xl font-bold text-gray-900 mb-6">Upload Proof of Bank Transfer</h1>

      <dl class="rounded-xl border border-gray-200 divide-y divide-gray-200 text-sm mb-6">
        <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">Registration ID</dt><dd class="font-medium text-right">{{ $registration->registration_id }}</dd></div>
        <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">Name</dt><dd class="font-medium text-right">{{ $registration->displayName() }}</dd></div>
        <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">Amount</dt><dd class="font-medium text-right">{{ number_format((float) $registration->amount_usd, 2) }} USD / {{ number_format($registration->amount_vnd, 0, ',', '.') }} VND</dd></div>
        <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600 shrink-0">Payment status</dt><dd class="font-medium text-right">{{ $registration->status->label() }}</dd></div>
      </dl>

      @unless ($registration->isPaid())
        <div class="rounded-xl border border-gray-200 p-6 space-y-2 text-sm text-gray-700 mb-6">
          <p class="font-semibold text-gray-900">International Bank Transfer (SWIFT) – Bank charges must be paid at your expense</p>
          <p><strong>Account Holder:</strong> {{ $wireTransfer['account_holder'] }}</p>
          <p><strong>Account Number:</strong> {{ $wireTransfer['account_number'] }}</p>
          <p><strong>Bank:</strong> {{ $wireTransfer['bank'] }}</p>
          <p><strong>Bank Address:</strong> {{ $wireTransfer['bank_address'] }}</p>
          <p><strong>SWIFT Code:</strong> {{ $wireTransfer['swift_code'] }}</p>
          <p class="pt-2"><strong>Payment reference:</strong> <span class="font-semibold text-gray-900">{{ $registration->bankTransferReference() }}</span></p>
        </div>
      @endunless

      @include('registration.payment.partials.proof-upload-form')

      <p class="text-sm text-gray-600 mb-6">Need help? Contact <a href="mailto:{{ $supportEmail }}" class="text-primary underline">{{ $supportEmail }}</a></p>

      <div class="flex flex-wrap gap-4">
        @unless ($registration->isPaid())
          <button type="submit" form="proof-upload-form"
            class="inline-flex items-center justify-center rounded-lg bg-green-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-green-700">
            {{ $registration->bank_transfer_proof_path ? 'Replace Proof' : 'Complete Registration' }}
          </button>
        @endunless
        <a href="{{ route('home') }}" class="inline-flex items-center justify-center rounded-lg bg-primary px-5 py-2.5 text-sm font-bold text-white hover:bg-primary-dark">Back to home</a>
      </div>
    </div>
  </section>
@endsection
