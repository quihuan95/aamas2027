@extends('layouts.app')

@section('title', 'Registration Form - ICDSAIA 2026')

@section('content')
  @php
    $defaults = app()->environment('production') ? [
      'title' => '',
      'full_name' => '',
      'affiliation' => '',
      'home_address' => '',
      'bank_name' => '',
      'swift_code' => '',
      'bank_account_number' => '',
      'account_holder_name' => '',
      'iban' => '',
      'country' => '',
      'passport_number' => '',
      'phone' => '',
      'email' => '',
      'dietary_requirement' => '',
      'participant_type' => '',
      'payment_method' => 'paypal',
      'invoice_required' => '0',
      'certificate_required' => '0',
    ] : [
      'title' => 'Dr.',
      'full_name' => 'Test User',
      'affiliation' => 'East Asia University of Technology',
      'home_address' => '123 Test Street, Cau Giay, Hanoi, Vietnam',
      'bank_name' => 'Test Bank',
      'swift_code' => 'TESTVNVX',
      'bank_account_number' => '1234567890',
      'account_holder_name' => 'Test User',
      'iban' => '',
      'country' => 'Vietnam',
      'passport_number' => 'B12345678',
      'phone' => '+84 912 345 678',
      'email' => 'test@example.com',
      'dietary_requirement' => 'None',
      'participant_type' => 'delegate',
      'payment_method' => 'paypal',
      'invoice_required' => '0',
      'certificate_required' => '0',
    ];
  @endphp

  <section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"
      x-data="{
        title: '{{ old('title', $defaults['title']) }}',
        dietary_requirement: '{{ old('dietary_requirement', $defaults['dietary_requirement']) }}',
        payment_method: '{{ old('payment_method', $defaults['payment_method']) }}',
        invoice_required: '{{ old('invoice_required', $defaults['invoice_required']) }}',
        submitting: false
      }">
      <h1 class="text-4xl font-bold text-gray-900 mb-2">Registration Form</h1>
      <p class="text-gray-600 mb-8">
        Complete the form below to register for ICDSAIA 2026. Fields marked with * are required.
      </p>

      <form action="{{ route('registration.payment.store') }}" method="post" enctype="multipart/form-data"
        class="space-y-8"
        @submit="if (submitting) { $event.preventDefault(); return; } submitting = true">
        @csrf
        @if ($registrationOpen)
          <input type="hidden" name="category" id="category" value="{{ $currentCategory }}">
        @endif

        {{-- 1. General Information --}}
        <div class="rounded-xl border border-gray-200 p-6 space-y-4">
          <h2 class="text-xl font-bold text-gray-900">1. General Information</h2>

          <div class="grid gap-4 sm:grid-cols-2">
            <div>
              <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
              <select x-model="title" name="title" id="title" required
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                <option value="">Select title</option>
                @foreach ($titles as $title)
                  <option value="{{ $title }}" @selected(old('title', $defaults['title']) === $title)>{{ $title }}</option>
                @endforeach
              </select>
              @error('title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
              <label for="full_name" class="block text-sm font-medium text-gray-700 mb-1">Full name *</label>
              <input type="text" name="full_name" id="full_name" value="{{ old('full_name', $defaults['full_name']) }}" required
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
              @error('full_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
          </div>

          <div class="grid gap-4 sm:grid-cols-2" x-show="title === 'Other'" x-cloak>
            <div>
              <label for="other_title" class="block text-sm font-medium text-gray-700 mb-1">Other. Please specify: *</label>
              <input type="text" name="other_title" id="other_title" value="{{ old('other_title') }}"
                :required="title === 'Other'" :disabled="title !== 'Other'"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
              @error('other_title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
          </div>

          <div>
            <label for="affiliation" class="block text-sm font-medium text-gray-700 mb-1">Affiliation / Organization *</label>
            <input type="text" name="affiliation" id="affiliation" value="{{ old('affiliation', $defaults['affiliation']) }}" required
              class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
            @error('affiliation')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>

          <div>
            <label for="home_address" class="block text-sm font-medium text-gray-700 mb-1">Home Address / Residential Address *</label>
            <textarea name="home_address" id="home_address" rows="2" required
              class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">{{ old('home_address', $defaults['home_address']) }}</textarea>
            @error('home_address')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>

          <div class="grid gap-4 sm:grid-cols-2">
            <div>
              <label for="bank_name" class="block text-sm font-medium text-gray-700 mb-1">Bank Name *</label>
              <input type="text" name="bank_name" id="bank_name" value="{{ old('bank_name', $defaults['bank_name']) }}" required
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
              @error('bank_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
              <label for="swift_code" class="block text-sm font-medium text-gray-700 mb-1">SWIFT Code / SWIFT-BIC *</label>
              <input type="text" name="swift_code" id="swift_code" value="{{ old('swift_code', $defaults['swift_code']) }}" required
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
              @error('swift_code')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
          </div>

          <div class="grid gap-4 sm:grid-cols-2">
            <div>
              <label for="bank_account_number" class="block text-sm font-medium text-gray-700 mb-1">Bank Account Number *</label>
              <input type="text" name="bank_account_number" id="bank_account_number"
                value="{{ old('bank_account_number', $defaults['bank_account_number']) }}" required
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
              @error('bank_account_number')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
              <label for="account_holder_name" class="block text-sm font-medium text-gray-700 mb-1">Account Holder Name *</label>
              <input type="text" name="account_holder_name" id="account_holder_name"
                value="{{ old('account_holder_name', $defaults['account_holder_name']) }}" required
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
              @error('account_holder_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
          </div>

          <div>
            <label for="iban" class="block text-sm font-medium text-gray-700 mb-1">IBAN (if applicable)</label>
            <input type="text" name="iban" id="iban" value="{{ old('iban', $defaults['iban']) }}"
              class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
          </div>

          <div>
            <label for="country" class="block text-sm font-medium text-gray-700 mb-1">Country / Region *</label>
            <select name="country" id="country" required
              class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm sm:max-w-md">
              <option value="">Select country</option>
              @foreach (['Vietnam', 'Australia', 'Bangladesh', 'Canada', 'China', 'France', 'Germany', 'India', 'Japan', 'Singapore', 'South Korea', 'Thailand', 'United Kingdom', 'United States', 'Other'] as $country)
                <option value="{{ $country }}" @selected(old('country', $defaults['country']) === $country)>{{ $country }}</option>
              @endforeach
            </select>
            @error('country')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>

          <div id="passport-section" class="hidden space-y-4">
            <div class="grid gap-4 sm:grid-cols-2">
              <div>
                <label for="passport_number" class="block text-sm font-medium text-gray-700 mb-1">Passport Number *</label>
                <input type="text" name="passport_number" id="passport_number" value="{{ old('passport_number', $defaults['passport_number']) }}"
                  class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm" disabled>
                @error('passport_number')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
              </div>
            </div>
            <div>
              <label for="passport" class="block text-sm font-medium text-gray-700 mb-1">Upload your Passport *</label>
              <input type="file" name="passport" id="passport" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-sm" disabled>
              <p class="text-xs text-gray-500 mt-1">Allowed file formats: .jpg, .jpeg, .png, .pdf</p>
              @error('passport')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
          </div>

          <div class="grid gap-4 sm:grid-cols-2">
            <div>
              <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone number *</label>
              <input type="text" name="phone" id="phone" value="{{ old('phone', $defaults['phone']) }}" required
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
              @error('phone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
              <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
              <input type="email" name="email" id="email" value="{{ old('email', $defaults['email']) }}" required
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
              @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
          </div>

          <div class="grid gap-4 sm:grid-cols-2">
            <div>
              <label for="dietary_requirement" class="block text-sm font-medium text-gray-700 mb-1">Special dietary requirement *</label>
              <select x-model="dietary_requirement" name="dietary_requirement" id="dietary_requirement" required
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                @foreach ($dietaryRequirements as $option)
                  <option value="{{ $option }}" @selected(old('dietary_requirement', $defaults['dietary_requirement']) === $option)>{{ $option }}</option>
                @endforeach
              </select>
            </div>
            <div x-show="dietary_requirement === 'Other'" x-cloak>
              <label for="dietary_other" class="block text-sm font-medium text-gray-700 mb-1">Other. Please specify: *</label>
              <input type="text" name="dietary_other" id="dietary_other" value="{{ old('dietary_other') }}"
                :required="dietary_requirement === 'Other'" :disabled="dietary_requirement !== 'Other'"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
              @error('dietary_other')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
          </div>
        </div>

        {{-- 2. Conference Fee --}}
        <div class="rounded-xl border border-gray-200 p-6 space-y-4">
          <h2 class="text-xl font-bold text-gray-900">2. Conference Fee</h2>

          <div class="overflow-x-auto border border-gray-200 text-sm">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-primary/5">
                <tr>
                  <th class="px-3 py-2 text-left font-semibold">Registration Category</th>
                  @foreach ($categories as $category)
                    <th class="px-3 py-2 text-left font-semibold">{{ $category['label'] }}<br><span
                        class="font-normal text-xs">{{ $category['dates'] }}</span></th>
                  @endforeach
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200">
                @foreach ($participantTypes as $typeKey => $type)
                  <tr>
                    <td class="px-3 py-4 font-medium">{{ $type['label'] }}</td>
                    @foreach ($categories as $catKey => $category)
                      @php $fee = $fees[$catKey][$typeKey]; @endphp
                      <td class="px-3 py-2">{{ number_format((float) $fee['usd'], 2) }} USD<br><span class="text-xs text-gray-500">({{ number_format($fee['vnd'], 0, ',', '.') }} VND)</span></td>
                    @endforeach
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          <div class="grid gap-4 sm:grid-cols-2">
            <div>
              <label for="participant_type" class="block text-sm font-medium text-gray-700 mb-1">Participant type *</label>
              <select name="participant_type" id="participant_type" required
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                @foreach ($participantTypes as $key => $item)
                  <option value="{{ $key }}" @selected(old('participant_type', $defaults['participant_type']) === $key)>{{ $item['label'] }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <p id="selected-fee" class="text-sm font-semibold text-primary"></p>

          <div id="student-proof-section" class="hidden">
            <label for="student_proof" class="block text-sm font-medium text-gray-700 mb-1">Proof of Student Status (Enrollment Verification / Certificate of Enrollment) *</label>
            <input type="file" name="student_proof" id="student_proof" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-sm">
            <p class="text-xs text-gray-500 mt-1">Allowed file formats: .jpg, .jpeg, .png, .pdf</p>
            @error('student_proof')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>
        </div>

        {{-- 3. Payment Method --}}
        <div class="rounded-xl border border-gray-200 p-6 space-y-4">
          <h2 class="text-xl font-bold text-gray-900">3. Payment Method</h2>

          <div class="space-y-3">
            <label class="flex items-start gap-3 cursor-pointer rounded-lg border border-gray-200 p-4 has-[:checked]:border-primary has-[:checked]:bg-primary/5">
              <input type="radio" name="payment_method" value="paypal" class="mt-1" x-model="payment_method"
                @checked(old('payment_method', $defaults['payment_method']) === 'paypal')>
              <span>
                <span class="block text-sm font-semibold text-gray-900">Paypal (Pay securely online through PayPal)</span>
                <span class="block text-sm text-gray-600 mt-1">
                  Please note: An online payment processing fee will be added to the conference registration fee.
                  The applicable processing fee will be automatically calculated and displayed by the registration system before payment.
                </span>
                <span class="block text-sm text-gray-600 mt-1">
                  Payment amount via PayPal = Conference Registration Fee + Online Payment Processing Fee
                </span>
              </span>
            </label>

            <label class="flex items-start gap-3 cursor-pointer rounded-lg border border-gray-200 p-4 has-[:checked]:border-primary has-[:checked]:bg-primary/5">
              <input type="radio" name="payment_method" value="bank_transfer" class="mt-1" x-model="payment_method"
                @checked(old('payment_method', $defaults['payment_method']) === 'bank_transfer')>
              <span>
                <span class="block text-sm font-semibold text-gray-900">Wire Transfer (Bank charges must be paid at your expense)</span>
                <span class="block text-sm text-gray-600 mt-2 space-y-1">
                  <span class="block"><strong>Account Holder:</strong> {{ $wireTransfer['account_holder'] }}</span>
                  <span class="block"><strong>Account Number:</strong> {{ $wireTransfer['account_number'] }}</span>
                  <span class="block"><strong>Bank:</strong> {{ $wireTransfer['bank'] }}</span>
                  <span class="block"><strong>Bank Address:</strong> {{ $wireTransfer['bank_address'] }}</span>
                  <span class="block"><strong>Bank code:</strong> {{ $wireTransfer['bank_code'] }}</span>
                  <span class="block"><strong>SWIFT code:</strong> {{ $wireTransfer['swift_code'] }}</span>
                </span>
                <span class="block text-sm text-gray-600 mt-2">
                  After submitting, you will receive a Registration ID. Please use
                  "{{ $wireTransfer['reference_hint'] }}" as the transfer reference
                  (with your actual name and Registration ID), and upload your proof of payment below.
                  You may also email proof to
                  <a href="mailto:{{ $supportEmail }}" class="text-primary underline">{{ $supportEmail }}</a>
                  if needed.
                </span>
              </span>
            </label>
          </div>
          @error('payment_method')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror

          <div x-show="payment_method === 'bank_transfer'" x-cloak
            class="rounded-lg border border-green-200 bg-green-50 p-4 space-y-2">
            <label for="bank_transfer_proof" class="block text-sm font-semibold text-green-900">
              Upload Proof of Bank Transfer (receipt / screenshot) *
            </label>
            <p class="text-sm text-green-800/80">
              Please upload your payment receipt or screenshot before submitting.
            </p>
            <input type="file" name="bank_transfer_proof" id="bank_transfer_proof"
              accept=".jpg,.jpeg,.png,.pdf"
              class="block w-full text-sm file:mr-3 file:rounded-md file:border-0 file:bg-green-600 file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-white hover:file:bg-green-700"
              :required="payment_method === 'bank_transfer'"
              :disabled="payment_method !== 'bank_transfer'">
            <p class="text-xs text-green-700/70">Allowed file formats: .jpg, .jpeg, .png, .pdf (max 5 MB)</p>
            @error('bank_transfer_proof')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
          </div>

          <div x-show="payment_method === 'paypal'" x-cloak class="rounded-lg border border-primary/20 bg-primary/5 p-4 space-y-2 text-sm">
            @if (config('registration.test_fees.enabled') || config('paypal.mock'))
              <p class="text-xs font-semibold text-amber-800">
                @if (config('paypal.mock') && ! app()->environment('production'))
                  PayPal mock mode is ON (no real charge).
                @endif
                @if (config('registration.test_fees.enabled'))
                  Test fee: {{ number_format((float) ($fees[$currentCategory]['delegate']['usd'] ?? 0.01), 2) }} USD / {{ number_format((int) ($fees[$currentCategory]['delegate']['vnd'] ?? 100)) }} VND.
                @endif
              </p>
            @endif
            <div class="flex justify-between gap-4"><span>Conference Registration Fee:</span><span id="paypal-conference-fee" class="font-semibold">—</span></div>
            <div class="flex justify-between gap-4"><span>Online Payment Processing Fee:</span><span id="paypal-processing-fee" class="font-semibold">—</span></div>
            <div class="flex justify-between gap-4 border-t border-primary/20 pt-2"><span class="font-semibold">Total Amount Payable:</span><span id="paypal-total-fee" class="font-bold text-primary">—</span></div>
            <p class="text-xs text-gray-500 pt-1">PayPal Business Account: {{ config('paypal.business_name') }}</p>
          </div>
        </div>

        {{-- 4. Invoice & Certificate --}}
        <div class="rounded-xl border border-gray-200 p-6 space-y-4">
          <h2 class="text-xl font-bold text-gray-900">4. Invoice & Certificate</h2>

          <div>
            <p class="text-sm font-medium text-gray-700 mb-2">Do you require an Invoice?</p>
            <div class="flex flex-wrap gap-6">
              <label class="inline-flex items-center gap-2 text-sm">
                <input type="radio" name="invoice_required" value="1" x-model="invoice_required">
                Yes
              </label>
              <label class="inline-flex items-center gap-2 text-sm">
                <input type="radio" name="invoice_required" value="0" x-model="invoice_required">
                No
              </label>
            </div>
            @error('invoice_required')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>

          <div class="grid gap-4 sm:grid-cols-2" x-show="invoice_required === '1'" x-cloak>
            <div>
              <label for="invoice_name" class="block text-sm font-medium text-gray-700 mb-1">Invoice Name *</label>
              <input type="text" name="invoice_name" id="invoice_name" value="{{ old('invoice_name') }}"
                :required="invoice_required === '1'" :disabled="invoice_required !== '1'"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
              @error('invoice_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
              <label for="invoice_tax_code" class="block text-sm font-medium text-gray-700 mb-1">Tax Code *</label>
              <input type="text" name="invoice_tax_code" id="invoice_tax_code" value="{{ old('invoice_tax_code') }}"
                :required="invoice_required === '1'" :disabled="invoice_required !== '1'"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
              @error('invoice_tax_code')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
              <label for="invoice_address" class="block text-sm font-medium text-gray-700 mb-1">Address *</label>
              <textarea name="invoice_address" id="invoice_address" rows="2"
                :required="invoice_required === '1'" :disabled="invoice_required !== '1'"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">{{ old('invoice_address') }}</textarea>
              @error('invoice_address')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
          </div>

          <div>
            <p class="text-sm font-medium text-gray-700 mb-2">Certificate</p>
            <div class="flex flex-wrap gap-6">
              <label class="inline-flex items-center gap-2 text-sm">
                <input type="radio" name="certificate_required" value="1"
                  @checked(old('certificate_required', $defaults['certificate_required']) == '1')>
                Yes
              </label>
              <label class="inline-flex items-center gap-2 text-sm">
                <input type="radio" name="certificate_required" value="0"
                  @checked(old('certificate_required', $defaults['certificate_required']) != '1')>
                No
              </label>
            </div>
            @error('certificate_required')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>
        </div>

        {{-- 5. Consent --}}
        <div class="rounded-xl border border-gray-200 p-6 space-y-4">
          <h2 class="text-xl font-bold text-gray-900">5. Consent *</h2>
          <p class="text-sm text-gray-700">I agree that my information may be used for conference organization purposes.</p>
          <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-900">
            <input type="checkbox" name="consent" value="1" @checked(old('consent')) required
              class="rounded border-gray-300 text-primary focus:ring-primary">
            Agree
          </label>
          @error('consent')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="flex flex-wrap gap-4">
          <button type="submit" @disabled(!$registrationOpen)
            :disabled="submitting"
            class="inline-flex items-center justify-center rounded-lg bg-primary px-6 py-2.5 text-sm font-bold text-white hover:bg-primary-dark disabled:opacity-50 disabled:cursor-not-allowed">
            <span x-text="submitting ? 'Submitting…' : 'Register Now'">Register Now</span>
          </button>
        </div>
      </form>
    </div>
  </section>

  @push('scripts')
    <script>
      (function () {
        const fees = @json($fees);
        const paypalFees = @json($paypalFees);
        const currentCategory = @json($currentCategory);
        const testFeesEnabled = @json((bool) config('registration.test_fees.enabled'));
        const paypalCurrency = @json(config('registration.test_fees.enabled') ? config('registration.test_fees.paypal_currency', 'VND') : 'USD');
        const countryEl = document.getElementById('country');
        const participantEl = document.getElementById('participant_type');
        const passportSection = document.getElementById('passport-section');
        const studentSection = document.getElementById('student-proof-section');
        const selectedFeeEl = document.getElementById('selected-fee');
        const conferenceFeeEl = document.getElementById('paypal-conference-fee');
        const processingFeeEl = document.getElementById('paypal-processing-fee');
        const totalFeeEl = document.getElementById('paypal-total-fee');

        const money = (value) => Number(value).toLocaleString('en-US', {
          minimumFractionDigits: Number.isInteger(Number(value)) ? 0 : 2,
          maximumFractionDigits: 2,
        });

        const togglePassport = () => {
          const show = countryEl.value && countryEl.value !== 'Vietnam';
          passportSection.classList.toggle('hidden', !show);
          const passportInput = document.getElementById('passport');
          const passportNumberInput = document.getElementById('passport_number');
          passportInput.required = show;
          passportInput.disabled = !show;
          passportNumberInput.required = show;
          passportNumberInput.disabled = !show;
          if (!show) {
            passportNumberInput.value = '';
          }
        };

        const toggleStudentProof = () => {
          const show = participantEl.value === 'student';
          studentSection.classList.toggle('hidden', !show);
          const studentProofInput = document.getElementById('student_proof');
          studentProofInput.required = show;
          studentProofInput.disabled = !show;
        };

        const updateFee = () => {
          const category = currentCategory;
          const type = participantEl.value;
          const fee = category ? fees[category]?.[type] : null;
          const processing = category ? Number(paypalFees[category]?.[type] ?? 0) : 0;

          if (fee) {
            selectedFeeEl.textContent = `Selected conference fee: ${fee.usd} USD / ${new Intl.NumberFormat('en-US').format(fee.vnd)} VND`;
            if (testFeesEnabled && paypalCurrency === 'VND') {
              conferenceFeeEl.textContent = `${new Intl.NumberFormat('vi-VN').format(fee.vnd)} VND`;
              processingFeeEl.textContent = `0 VND`;
              totalFeeEl.textContent = `${new Intl.NumberFormat('vi-VN').format(fee.vnd)} VND`;
            } else {
              conferenceFeeEl.textContent = `USD ${money(fee.usd)}`;
              processingFeeEl.textContent = `USD ${money(processing)}`;
              totalFeeEl.textContent = `USD ${money(fee.usd + processing)}`;
            }
          }
        };

        countryEl.addEventListener('change', togglePassport);
        participantEl.addEventListener('change', () => { toggleStudentProof(); updateFee(); });

        togglePassport();
        toggleStudentProof();
        updateFee();
      })();
    </script>
  @endpush
@endsection
