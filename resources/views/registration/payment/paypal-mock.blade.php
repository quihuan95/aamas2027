@extends('layouts.app')

@section('title', 'PayPal Mock Checkout - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-12">
    <div class="mx-auto max-w-xl px-4 sm:px-6 lg:px-8 space-y-6">
      <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
        <p class="font-semibold">PayPal mock mode (local testing)</p>
        <p class="mt-1">No real money is charged. Choose a simulated payment result below.</p>
      </div>

      <div class="rounded-xl border border-gray-200 p-6 space-y-2 text-sm">
        <p><strong>Registration ID:</strong> {{ $registration->registration_id }}</p>
        <p><strong>Name:</strong> {{ $registration->displayName() }}</p>
        <p><strong>Amount:</strong> {{ number_format($registration->payableUsd(), 2) }} USD / {{ number_format($registration->amount_vnd) }} VND</p>
        <p><strong>Mock order:</strong> <span class="font-mono">{{ $token }}</span></p>
      </div>

      <form action="{{ route('payment.paypal.mock.complete') }}" method="post" class="space-y-3">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <button type="submit" name="result" value="success"
          class="w-full inline-flex items-center justify-center rounded-lg bg-green-700 px-5 py-2.5 text-sm font-bold text-white hover:bg-green-800">
          Simulate successful payment
        </button>
        <button type="submit" name="result" value="cancelled"
          class="w-full inline-flex items-center justify-center rounded-lg border border-amber-300 bg-amber-50 px-5 py-2.5 text-sm font-semibold text-amber-900 hover:bg-amber-100">
          Simulate cancelled payment
        </button>
        <button type="submit" name="result" value="failed"
          class="w-full inline-flex items-center justify-center rounded-lg border border-red-300 bg-red-50 px-5 py-2.5 text-sm font-semibold text-red-900 hover:bg-red-100">
          Simulate failed payment
        </button>
      </form>
    </div>
  </section>
@endsection
