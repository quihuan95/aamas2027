@extends('layouts.app')

@section('title', 'Bank Transfer Instructions - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-12">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
      @include('registration.payment.partials.flash')

      <h1 class="text-3xl font-bold text-gray-900 mb-4">Thank you for registering for ICDSAIA 2026.</h1>

      <p class="text-gray-700 mb-2">
        Your registration ID is <strong>{{ $registration->registration_id }}</strong>.
      </p>
      <p class="text-gray-700 mb-2">Please keep the registration number for your records.</p>
      <p class="text-gray-700 mb-8">
        The registration number is required for all communications with ICDSAIA 2026 regarding this registration.
      </p>

      @if ($registration->isFree())
      <div class="mb-8 rounded-xl border border-green-200 bg-green-50 p-6 text-sm text-green-900">
        <p class="font-semibold">No payment is required.</p>
        <p class="mt-1">
          Your registration as {{ $registration->participantTypeLabel() }} has been confirmed.
          A confirmation email with your Registration ID has been sent to your registered email address.
        </p>
      </div>

      <div class="flex flex-wrap gap-4">
        <a href="{{ route('home') }}"
          class="inline-flex items-center justify-center rounded-lg bg-primary px-5 py-2.5 text-sm font-bold text-white hover:bg-primary-dark">
          Back to home
        </a>
      </div>
      @else
      <h2 class="text-xl font-bold text-gray-900 mb-3">Please transfer the conference fee:</h2>
      <div class="rounded-xl border border-gray-200 p-6 space-y-2 text-sm text-gray-700 mb-6">
        <p class="font-semibold text-gray-900">Wire Transfer (Bank charges must be paid at your expense)</p>
        <p><strong>Account Holder:</strong> {{ $wireTransfer['account_holder'] }}</p>
        <p><strong>Account Number:</strong> {{ $wireTransfer['account_number'] }}</p>
        <p><strong>Bank:</strong> {{ $wireTransfer['bank'] }}</p>
        <p><strong>Bank Address:</strong> {{ $wireTransfer['bank_address'] }}</p>
        <p><strong>Bank code:</strong> {{ $wireTransfer['bank_code'] }}</p>
        <p><strong>SWIFT code:</strong> {{ $wireTransfer['swift_code'] }}</p>
        <p class="pt-2"><strong>Amount:</strong> {{ number_format((float) $registration->amount_usd, 2) }} USD / {{ number_format($registration->amount_vnd, 0, ',', '.') }} VND</p>
        <p class="pt-2"><strong>Payment reference:</strong> <span class="font-semibold text-gray-900">{{ $registration->bankTransferReference() }}</span></p>
      </div>

      <p class="text-sm text-gray-700 mb-8">
        Please use the payment reference above (includes your Registration ID) when making the transfer.
        @if ($registration->bank_transfer_proof_path)
          Your proof of bank transfer has been received. The EAUT accounting team will confirm the payment and update your Payment Status afterward.
        @else
          After making the transfer, please upload your proof of payment below.
          If you transfer later, use the upload link in your confirmation email or the
          <a href="{{ route('registration.payment.proof.find') }}" class="text-primary underline">Upload Payment Proof</a> page
          (with your Registration ID and email).
          The EAUT accounting team will confirm the payment and update your Payment Status afterward.
        @endif
        A confirmation email with your Registration ID has also been sent to your registered email address.
      </p>

      @include('registration.payment.partials.proof-upload-form')

      <div class="flex flex-wrap gap-4">
        @unless ($registration->isPaid())
          <button type="submit" form="proof-upload-form"
            class="inline-flex items-center justify-center rounded-lg bg-green-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-green-700">
            {{ $registration->bank_transfer_proof_path ? 'Replace Proof' : 'Complete Registration' }}
          </button>
        @endunless
        <a href="{{ route('home') }}"
          class="inline-flex items-center justify-center rounded-lg bg-primary px-5 py-2.5 text-sm font-bold text-white hover:bg-primary-dark">
          Back to home
        </a>
      </div>
      @endif
    </div>
  </section>
@endsection
