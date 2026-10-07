@extends('layouts.app')

@section('title', 'Payment Result - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-12">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
      @if ($message)
        <div class="mb-6 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-amber-900">{{ $message }}</div>
      @endif

      @if ($registration)
        @if ($registration->status->value === 'paid')
          <h1 class="text-3xl font-bold mb-4 uppercase">Thank you, your payment has been processed successfully</h1>
          <p class="text-gray-700 mb-6">
            You will be receiving an email shortly to confirm the transaction.
            Please check your Spam to ensure you will receive your Receipt.
            If you require additional assistance, please contact us at
            <a href="mailto:{{ $supportEmail }}" class="text-primary underline">{{ $supportEmail }}</a>
          </p>
        @elseif ($registration->status->value === 'cancelled')
          <h1 class="text-3xl font-bold text-amber-800 mb-4 uppercase">Your payment has been cancelled</h1>
          <p class="text-gray-700 mb-6">
            Your information was submitted to ICDSAIA 2026’s Secretariat Team.
            If you have any trouble during the registration process and pay the conference fee,
            please feel free to contact us at
            <a href="mailto:{{ $supportEmail }}" class="text-primary underline">{{ $supportEmail }}</a>
          </p>
        @elseif ($registration->status->value === 'failed')
          <h1 class="text-3xl font-bold text-red-800 mb-4 uppercase">Unfortunately, your payment has failed</h1>
          <p class="text-gray-700 mb-6">
            Your information was submitted to ICDSAIA 2026’s Secretariat Team.
            If you have any trouble during the registration process and pay the conference fee,
            please feel free to contact us at
            <a href="mailto:{{ $supportEmail }}" class="text-primary underline">{{ $supportEmail }}</a>
          </p>
        @else
          <h1 class="text-3xl font-bold text-amber-800 mb-4 uppercase">Your payment is pending confirmation</h1>
          <p class="text-gray-700 mb-6">
            Your information was submitted to ICDSAIA 2026’s Secretariat Team.
            If money was deducted but the status is still pending, please contact us at
            <a href="mailto:{{ $supportEmail }}" class="text-primary underline">{{ $supportEmail }}</a>
            with your Registration ID.
          </p>
        @endif

        <dl class="rounded-xl border border-gray-200 divide-y divide-gray-200 text-sm mb-8">
          <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600">Registration ID</dt><dd class="font-medium">{{ $registration->registration_id }}</dd></div>
          <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600">Name</dt><dd class="font-medium">{{ $registration->displayName() }}</dd></div>
          <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600">Amount</dt><dd class="font-medium">
            @if ($registration->isOnepay())
              {{ number_format($registration->payableVnd()) }} VND
            @else
              {{ number_format($registration->payableUsd(), 2) }} USD / {{ number_format($registration->payableVnd()) }} VND
            @endif
          </dd></div>
          <div class="flex justify-between px-4 py-3 gap-4"><dt class="text-gray-600">Payment status</dt><dd class="font-medium">{{ $registration->status->label() }}</dd></div>
        </dl>

        <div class="flex flex-wrap gap-4">
          <a href="{{ route('registration.payment.status', $registration) }}" class="inline-flex items-center justify-center rounded-lg bg-primary px-5 py-2.5 text-sm font-bold text-white hover:bg-primary-dark">View registration status</a>
          @unless ($registration->isPaid())
            <a href="{{ route('registration.payment.create') }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Try again</a>
          @endunless
        </div>
      @else
        <h1 class="text-3xl font-bold text-amber-800 mb-4 uppercase">Your payment has been cancelled</h1>
        <p class="text-gray-600">No registration record was found for this payment response. Please contact
          <a href="mailto:{{ $supportEmail }}" class="text-primary underline">{{ $supportEmail }}</a>
          if you need assistance.
        </p>
      @endif
    </div>
  </section>
@endsection
