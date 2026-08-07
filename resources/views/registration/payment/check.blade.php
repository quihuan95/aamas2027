@extends('layouts.app')

@section('title', 'Check Payment Status - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl font-bold text-gray-900 mb-2">Check Payment Status</h1>
      <p class="text-gray-600 mb-8">
        Enter your Registration ID from the confirmation email (e.g. ICDSAIA 2026 - 0001).
      </p>

      <form action="{{ route('registration.payment.check.submit') }}" method="post" class="rounded-xl border border-gray-200 p-6 space-y-4 mb-8">
        @csrf
        <div>
          <label for="txn_ref" class="block text-sm font-medium text-gray-700 mb-1">Registration ID *</label>
          <input type="text" name="txn_ref" id="txn_ref" value="{{ old('txn_ref', $txnRef ?? '') }}" required
            placeholder="e.g. ICDSAIA 2026 - 0001"
            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm font-mono focus:border-primary focus:ring-primary">
          @error('txn_ref')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <button type="submit"
          class="inline-flex items-center justify-center rounded-lg bg-primary px-5 py-2.5 text-sm font-bold text-white hover:bg-primary-dark">
          Check status
        </button>
      </form>

      @isset($registration)
        @if ($registration)
          <div class="rounded-xl border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Registration record</h2>
            <p class="mb-4 {{ $registration->isPaid() ? 'text-green-700 font-semibold' : 'text-amber-700 font-semibold' }}">
              {{ $registration->status->label() }}
            </p>
            <dl class="text-sm space-y-2">
              <div class="flex justify-between gap-4"><dt class="text-gray-600">Name</dt><dd class="font-medium">{{ $registration->displayName() }}</dd></div>
              <div class="flex justify-between gap-4"><dt class="text-gray-600">Email</dt><dd class="font-medium">{{ $registration->email }}</dd></div>
              <div class="flex justify-between gap-4"><dt class="text-gray-600">Payment type</dt><dd class="font-medium">{{ $registration->paymentMethodLabel() }}</dd></div>
              <div class="flex justify-between gap-4"><dt class="text-gray-600">Total amount</dt><dd class="font-medium">{{ number_format($registration->payableUsd(), 2) }} USD</dd></div>
              <div class="flex justify-between gap-4"><dt class="text-gray-600">Created</dt><dd>{{ $registration->created_at->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i') }}</dd></div>
            </dl>
            <a href="{{ route('registration.payment.status', $registration) }}" class="mt-4 inline-block text-primary font-medium underline">
              Full status page
            </a>
          </div>
        @else
          <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-amber-900 text-sm">
            No registration found for reference <strong class="font-mono">{{ $txnRef }}</strong>.
          </div>
        @endif
      @endisset
    </div>
  </section>
@endsection
