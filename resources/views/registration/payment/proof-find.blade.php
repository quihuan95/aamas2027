@extends('layouts.app')

@section('title', 'Upload Payment Proof - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-12">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl font-bold text-gray-900 mb-2">Upload Payment Proof</h1>
      <p class="text-gray-600 mb-8">
        Enter the Registration ID from your confirmation email (e.g. ICDSAIA 2026 - 0001)
        and the email address you registered with.
      </p>

      <form action="{{ route('registration.payment.proof.lookup') }}" method="post" class="rounded-xl border border-gray-200 p-6 space-y-4 mb-8">
        @csrf
        <div>
          <label for="registration_id" class="block text-sm font-medium text-gray-700 mb-1">Registration ID *</label>
          <input type="text" name="registration_id" id="registration_id" value="{{ old('registration_id') }}" required
            placeholder="e.g. ICDSAIA 2026 - 0001"
            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm font-mono focus:border-primary focus:ring-primary">
          @error('registration_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
          <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Registered email *</label>
          <input type="email" name="email" id="email" value="{{ old('email') }}" required
            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-primary">
          @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <button type="submit"
          class="inline-flex items-center justify-center rounded-lg bg-primary px-5 py-2.5 text-sm font-bold text-white hover:bg-primary-dark">
          Continue
        </button>
      </form>

      <p class="text-sm text-gray-600">Need help? Contact <a href="mailto:{{ $supportEmail }}" class="text-primary underline">{{ $supportEmail }}</a></p>
    </div>
  </section>
@endsection
