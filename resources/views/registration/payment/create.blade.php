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
      'paper_id' => '',
      'dietary_requirement' => '',
      'participant_type' => '',
      'payment_method' => 'bank_transfer',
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
      'paper_id' => '123',
      'dietary_requirement' => 'None',
      'participant_type' => 'delegate',
      'payment_method' => 'bank_transfer',
      'invoice_required' => '0',
      'certificate_required' => '0',
    ];
  @endphp

  <section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"
      x-data="{
        title: '{{ old('title', $defaults['title']) }}',
        dietary_requirement: '{{ old('dietary_requirement', $defaults['dietary_requirement']) }}',
        invoice_required: '{{ old('invoice_required', $defaults['invoice_required']) }}',
        participant_type: '{{ old('participant_type', $defaults['participant_type']) }}',
        payment_method: '{{ old('payment_method', $defaults['payment_method']) }}',
        staff_code: @js(old('staff_code', '')),
        staff_verified: false,
        staff_checking: false,
        staff_message: '',
        promo_code: @js(old('promo_code', '')),
        promo_verified: false,
        promo_checking: false,
        promo_message: '',
        is_free_promo: false,
        isFreeRegistration() {
          return this.participant_type === 'eaut_staff' || this.is_free_promo;
        },
        async verifyStaffCode() {
          if (!this.staff_code.trim()) {
            this.staff_verified = false;
            this.staff_message = 'Please enter your EAUT staff code.';
            return;
          }
          this.staff_checking = true;
          try {
            const response = await fetch(@js(route('registration.payment.verify-staff-code')), {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value,
              },
              body: JSON.stringify({ staff_code: this.staff_code }),
            });
            const data = await response.json();
            this.staff_verified = response.ok && data.valid === true;
            this.staff_message = response.status === 429
              ? 'Too many attempts. Please wait a minute and try again.'
              : (data.message || 'The EAUT staff code is invalid.');
          } catch (e) {
            this.staff_verified = false;
            this.staff_message = 'Unable to verify the staff code. Please try again.';
          } finally {
            this.staff_checking = false;
          }
        },
        async verifyPromoCode() {
          if (!this.promo_code.trim()) {
            this.promo_verified = false;
            this.is_free_promo = false;
            window.__isFreePromo = false;
            this.promo_message = 'Please enter a promo / special code.';
            if (window.__updateRegistrationFee) window.__updateRegistrationFee();
            return;
          }
          this.promo_checking = true;
          try {
            const response = await fetch(@js(route('registration.payment.verify-promo-code')), {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value,
              },
              body: JSON.stringify({ promo_code: this.promo_code }),
            });
            const data = await response.json();
            this.promo_verified = response.ok && data.valid === true;
            this.is_free_promo = this.promo_verified && (data.is_free === true || data.valid === true);
            window.__isFreePromo = this.is_free_promo;
            this.promo_message = response.status === 429
              ? 'Too many attempts. Please wait a minute and try again.'
              : (data.message || (this.promo_verified ? 'Special code applied! 100% Free registration applied.' : 'The code is invalid.'));
          } catch (e) {
            this.promo_verified = false;
            this.is_free_promo = false;
            window.__isFreePromo = false;
            this.promo_message = 'Unable to verify the code. Please try again.';
          } finally {
            this.promo_checking = false;
            if (window.__updateRegistrationFee) window.__updateRegistrationFee();
          }
        },
        submitting: false
      }"
      x-init="
        const syncRestoredFields = () => {
          const type = document.getElementById('participant_type');
          const sCode = document.getElementById('staff_code');
          const pCode = document.getElementById('promo_code');
          if (type && type.value && type.value !== participant_type) participant_type = type.value;
          if (sCode && sCode.value !== staff_code) staff_code = sCode.value;
          if (pCode && pCode.value !== promo_code) promo_code = pCode.value;
          const checkedPayment = document.querySelector('input[name=payment_method]:checked');
          if (checkedPayment && checkedPayment.value !== payment_method) payment_method = checkedPayment.value;
        };
        syncRestoredFields();
        setTimeout(syncRestoredFields, 0);
        window.addEventListener('pageshow', syncRestoredFields);
        $nextTick(() => {
          if (participant_type === 'eaut_staff' && staff_code) verifyStaffCode();
          if (promo_code) verifyPromoCode();
        });
      ">
      @include('registration.payment.partials.flash')

      @if (!$registrationOpen)
        <div role="alert" class="mb-8 flex items-start gap-3 rounded-xl border-2 border-amber-500 bg-amber-50 p-5 text-amber-900 shadow-sm">
          <span class="material-symbols-outlined text-3xl text-amber-600 shrink-0">event_busy</span>
          <div>
            <p class="text-base font-bold">Online registration is currently closed</p>
            <p class="text-sm mt-1">The registration period for ICDSAIA 2026 has ended. If you need assistance or wish to request late registration, please contact the secretariat at <a href="mailto:{{ $supportEmail }}" class="font-semibold underline">{{ $supportEmail }}</a>.</p>
          </div>
        </div>
      @endif

      <h1 class="text-4xl font-bold text-gray-900 mb-2">Registration Form</h1>
      <p class="text-gray-600 mb-8">
        Complete the form below to register for ICDSAIA 2026. Fields marked with * are required.
      </p>

      <form action="{{ route('registration.payment.store') }}" method="post" enctype="multipart/form-data"
        class="space-y-8"
        @submit="if (submitting) { $event.preventDefault(); return; }
          if (participant_type === 'eaut_staff' && !staff_verified && !is_free_promo) {
            $event.preventDefault();
            staff_message = staff_message || 'Please verify your EAUT staff code before submitting.';
            $refs.staffCode.focus();
            return;
          }
          submitting = true">
        @csrf
        @if ($registrationOpen)
          <input type="hidden" name="category" id="category" value="{{ $currentCategory }}">
        @endif
        @error('category')
          <div class="rounded-lg border border-red-300 bg-red-50 p-3 text-sm text-red-700">
            {{ $message }}
          </div>
        @enderror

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

          <div id="passport-section" class="space-y-4">
            <div class="grid gap-4 sm:grid-cols-2">
              <div>
                <label for="country" class="block text-sm font-medium text-gray-700 mb-1">Country / Region *</label>
                <select name="country" id="country" required
                  class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                  <option value="">Select country</option>
                  @foreach (['Vietnam', 'Australia', 'Bangladesh', 'Canada', 'China', 'France', 'Germany', 'India', 'Japan', 'Singapore', 'South Korea', 'Thailand', 'United Kingdom', 'United States', 'Other'] as $country)
                    <option value="{{ $country }}" @selected(old('country', $defaults['country']) === $country)>{{ $country }}</option>
                  @endforeach
                </select>
                @error('country')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
              </div>
              <div>
                <label for="passport_number" class="block text-sm font-medium text-gray-700 mb-1">Citizen ID (CCCD) / Passport Number *</label>
                <input type="text" name="passport_number" id="passport_number" value="{{ old('passport_number', $defaults['passport_number']) }}"
                  required maxlength="50"
                  class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                @error('passport_number')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
              </div>
            </div>
            <div>
              <label for="passport" class="block text-sm font-medium text-gray-700 mb-1">Upload your Citizen ID (CCCD) / Passport *</label>
              <x-file-input name="passport" variant="gray" accept=".jpg,.jpeg,.png,.pdf" required />
              <p class="text-xs text-gray-500 mt-1">Vietnamese participants may upload their Citizen ID (CCCD); international participants please upload their Passport. Allowed file formats: .jpg, .jpeg, .png, .pdf (max 5 MB)</p>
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
              <label for="paper_id" class="block text-sm font-medium text-gray-700 mb-1">Paper ID *</label>
              <input type="text" name="paper_id" id="paper_id" value="{{ old('paper_id', $defaults['paper_id']) }}" required maxlength="100"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
              @error('paper_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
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
              @error('dietary_requirement')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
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
                      @if ((float) $fee['usd'] <= 0)
                        <td class="px-3 py-2 font-semibold text-green-700">Free</td>
                      @else
                        <td class="px-3 py-2">{{ number_format((float) $fee['usd'], 2) }} USD<br><span class="text-xs text-gray-500">({{ number_format($fee['vnd'], 0, ',', '.') }} VND)</span></td>
                      @endif
                    @endforeach
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          <div class="grid gap-4 sm:grid-cols-2">
            <div>
              <label for="participant_type" class="block text-sm font-medium text-gray-700 mb-1">Participant type *</label>
              <select name="participant_type" id="participant_type" required x-model="participant_type"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                @foreach ($participantTypes as $key => $item)
                  <option value="{{ $key }}" @selected(old('participant_type', $defaults['participant_type']) === $key)>{{ $item['label'] }}</option>
                @endforeach
              </select>
              @error('participant_type')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div x-show="participant_type === 'eaut_staff'" x-cloak>
              <label for="staff_code" class="block text-sm font-medium text-gray-700 mb-1">EAUT staff code *</label>
              <div class="flex gap-2">
                <input type="text" name="staff_code" id="staff_code" x-ref="staffCode" x-model="staff_code"
                  @input="staff_verified = false; staff_message = ''"
                  @keydown.enter.prevent="verifyStaffCode()"
                  :required="participant_type === 'eaut_staff'" :disabled="participant_type !== 'eaut_staff'"
                  autocomplete="off"
                  class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                <button type="button" @click="verifyStaffCode()" :disabled="staff_checking"
                  class="shrink-0 rounded-lg bg-primary px-4 py-2 text-sm font-bold text-white hover:bg-primary-dark disabled:opacity-50">
                  <span x-text="staff_checking ? 'Verifying…' : 'Verify'">Verify</span>
                </button>
              </div>
              <p x-show="staff_message" x-text="staff_message"
                :class="staff_verified ? 'text-green-700' : 'text-red-600'" class="mt-1 text-sm"></p>
              @error('staff_code')<p class="mt-1 text-sm text-red-600" x-show="!staff_message">{{ $message }}</p>@enderror
            </div>
            <div x-show="participant_type !== 'eaut_staff'">
              <label for="promo_code" class="block text-sm font-medium text-gray-700 mb-1">Special / Promo Code (Optional)</label>
              <div class="flex gap-2">
                <input type="text" name="promo_code" id="promo_code" x-ref="promoCode" x-model="promo_code"
                  @input="promo_verified = false; is_free_promo = false; window.__isFreePromo = false; promo_message = ''; if (window.__updateRegistrationFee) window.__updateRegistrationFee();"
                  @keydown.enter.prevent="verifyPromoCode()"
                  placeholder="Enter special code if you have one"
                  autocomplete="off"
                  class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                <button type="button" @click="verifyPromoCode()" :disabled="promo_checking"
                  class="shrink-0 rounded-lg bg-primary px-4 py-2 text-sm font-bold text-white hover:bg-primary-dark disabled:opacity-50">
                  <span x-text="promo_checking ? 'Applying…' : 'Apply'">Apply</span>
                </button>
              </div>
              <p x-show="promo_message" x-text="promo_message"
                :class="promo_verified ? 'text-green-700 font-medium' : 'text-red-600'" class="mt-1 text-sm"></p>
              @error('promo_code')<p class="mt-1 text-sm text-red-600" x-show="!promo_message">{{ $message }}</p>@enderror
            </div>
          </div>

          <p id="selected-fee" class="text-sm font-semibold text-primary"></p>

          <div id="student-proof-section" class="hidden rounded-lg border border-green-200 bg-green-50 p-4 space-y-2">
            <label for="student_proof" class="block text-sm font-semibold text-green-900">
              Upload Proof of Student Status (Enrollment Verification / Certificate of Enrollment) *
            </label>
            <p class="text-sm text-green-800/80">
              Required for student participants. Please upload a valid Student ID or enrollment certificate.
            </p>
            <x-file-input name="student_proof" />
            <p class="text-xs text-green-700/70">Allowed file formats: .jpg, .jpeg, .png, .pdf (max 5 MB)</p>
            @error('student_proof')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
          </div>
        </div>

        {{-- 3. Payment Method --}}
        <div class="rounded-xl border border-gray-200 p-6 space-y-4" x-show="!isFreeRegistration()" x-cloak>
          <h2 class="text-xl font-bold text-gray-900">3. Payment Method</h2>

          <div class="space-y-3">
            {{-- OnePay option --}}
            <label class="flex items-start gap-3 rounded-lg border border-gray-200 p-4 cursor-pointer hover:border-primary/50 transition-colors"
              :class="payment_method === 'onepay' ? 'border-primary bg-primary/5' : ''">
              <input type="radio" name="payment_method" value="onepay" x-model="payment_method"
                :disabled="isFreeRegistration()"
                class="mt-1 text-primary focus:ring-primary">
              <div class="space-y-1">
                <span class="block font-semibold text-gray-900">OnePay (Credit / Debit Card / Domestic ATM / QR Code)</span>
                <span class="block text-xs text-gray-600">
                  Pay securely online with Visa, MasterCard, JCB, American Express, Domestic ATM cards, or QR Code (+6% OnePay platform fee, processed in VND).
                </span>
                <span class="block text-xs text-primary font-medium">
                  Instant confirmation upon successful payment.
                </span>
              </div>
            </label>

            {{-- Bank Transfer option --}}
            <label class="flex items-start gap-3 rounded-lg border border-gray-200 p-4 cursor-pointer hover:border-primary/50 transition-colors"
              :class="payment_method === 'bank_transfer' ? 'border-primary bg-primary/5' : ''">
              <input type="radio" name="payment_method" value="bank_transfer" x-model="payment_method"
                :disabled="isFreeRegistration()"
                class="mt-1 text-primary focus:ring-primary">
              <div class="space-y-1">
                <span class="block font-semibold text-gray-900">International Bank Transfer (SWIFT)</span>
                <span class="block text-xs text-gray-600">
                  Direct wire transfer to the conference bank account. Bank charges must be paid at your expense.
                </span>
              </div>
            </label>
          </div>

          {{-- Bank Transfer Details (conditional) --}}
          <div x-show="payment_method === 'bank_transfer'" x-cloak class="rounded-lg border border-gray-200 bg-gray-50/50 p-4 space-y-2 text-sm text-gray-700">
            <p class="text-sm font-semibold text-gray-900">Bank Transfer Details</p>
            <p class="text-sm text-gray-600">Bank charges must be paid at your expense.</p>
            <p><strong>Account Holder:</strong> {{ $wireTransfer['account_holder'] }}</p>
            <p><strong>Account Number:</strong> {{ $wireTransfer['account_number'] }}</p>
            <p><strong>Bank:</strong> {{ $wireTransfer['bank'] }}</p>
            <p><strong>Bank Address:</strong> {{ $wireTransfer['bank_address'] }}</p>
            <p><strong>SWIFT Code:</strong> {{ $wireTransfer['swift_code'] }}</p>
            <p class="pt-2 font-bold text-gray-900">
              After submitting, you will receive your Registration ID on the next screen and by email.
              Please keep this ID for conference check-in.
              Make the transfer using “{{ $wireTransfer['reference_hint'] }}” as the reference,
              then upload your proof of payment on the result screen, via the confirmation email link, or on the
              <a href="{{ route('registration.payment.proof.find') }}" class="text-primary underline">Upload Payment Proof</a> page.
            </p>
          </div>

          {{-- OnePay Notice (conditional) --}}
          <div x-show="payment_method === 'onepay'" x-cloak class="rounded-lg border border-blue-200 bg-blue-50/50 p-4 text-sm text-blue-900 space-y-1">
            <p class="font-semibold">OnePay Online Checkout (+6% platform fee)</p>
            <p class="text-xs text-blue-800">
              A 6% OnePay platform fee is added to the conference fee for online transaction processing (charged in VND). You will be redirected to OnePay's secure checkout page to complete your payment. Instant confirmation will be issued upon completion.
            </p>
          </div>

          @error('payment_method')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        {{-- 4. Invoice & Certificate (Free: Certificate only) --}}
        <div class="rounded-xl border border-gray-200 p-6 space-y-4">
          <h2 class="text-xl font-bold text-gray-900" x-text="isFreeRegistration() ? '3. Certificate' : '4. Invoice & Certificate'">4. Invoice & Certificate</h2>

          <div x-show="!isFreeRegistration()" x-cloak>
            <p class="text-sm font-medium text-gray-700 mb-2">Do you require an Invoice?</p>
            <div class="flex flex-wrap gap-6">
              <label class="inline-flex items-center gap-2 text-sm">
                <input type="radio" name="invoice_required" value="1" x-model="invoice_required" :disabled="isFreeRegistration()">
                Yes
              </label>
              <label class="inline-flex items-center gap-2 text-sm">
                <input type="radio" name="invoice_required" value="0" x-model="invoice_required" :disabled="isFreeRegistration()">
                No
              </label>
            </div>
            @error('invoice_required')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>

          <div class="grid gap-4 sm:grid-cols-2" x-show="invoice_required === '1' && !isFreeRegistration()" x-cloak>
            <div>
              <label for="invoice_name" class="block text-sm font-medium text-gray-700 mb-1">Invoice Name *</label>
              <input type="text" name="invoice_name" id="invoice_name" value="{{ old('invoice_name') }}"
                :required="invoice_required === '1' && !isFreeRegistration()" :disabled="invoice_required !== '1' || isFreeRegistration()"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
              @error('invoice_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
              <label for="invoice_tax_code" class="block text-sm font-medium text-gray-700 mb-1">Tax Code *</label>
              <input type="text" name="invoice_tax_code" id="invoice_tax_code" value="{{ old('invoice_tax_code') }}"
                :required="invoice_required === '1' && !isFreeRegistration()" :disabled="invoice_required !== '1' || isFreeRegistration()"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
              @error('invoice_tax_code')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
              <label for="invoice_address" class="block text-sm font-medium text-gray-700 mb-1">Address *</label>
              <textarea name="invoice_address" id="invoice_address" rows="2"
                :required="invoice_required === '1' && !isFreeRegistration()" :disabled="invoice_required !== '1' || isFreeRegistration()"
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
          <h2 class="text-xl font-bold text-gray-900" x-text="(isFreeRegistration() ? '4' : '5') + '. Consent *'">5. Consent *</h2>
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
            :disabled="submitting || !{{ $registrationOpen ? 'true' : 'false' }}"
            class="inline-flex items-center justify-center rounded-lg bg-primary px-6 py-2.5 text-sm font-bold text-white hover:bg-primary-dark disabled:opacity-50 disabled:cursor-not-allowed">
            <span x-text="submitting ? 'Submitting…' : (isFreeRegistration() ? 'Complete Registration' : (payment_method === 'onepay' ? 'Proceed to OnePay' : 'Proceed to Payment'))">Proceed to Payment</span>
          </button>
        </div>
      </form>
    </div>
  </section>

  @push('scripts')
    <script>
      (function () {
        const fees = @json($fees);
        const currentCategory = @json($currentCategory);
        const participantEl = document.getElementById('participant_type');
        const studentSection = document.getElementById('student-proof-section');
        const selectedFeeEl = document.getElementById('selected-fee');

        const toggleStudentProof = () => {
          const show = participantEl.value === 'student';
          studentSection.classList.toggle('hidden', !show);
          const studentProofInput = document.getElementById('student_proof');
          studentProofInput.required = show;
          studentProofInput.disabled = !show;
        };

        const getPaymentMethod = () => {
          const checked = document.querySelector('input[name=payment_method]:checked');
          return checked ? checked.value : 'onepay';
        };

        window.__isFreePromo = false;

        const updateFee = () => {
          const category = currentCategory;
          const type = participantEl.value;
          const fee = category ? fees[category]?.[type] : null;
          const isOnePay = getPaymentMethod() === 'onepay' && type !== 'eaut_staff';

          if (window.__isFreePromo) {
            selectedFeeEl.innerHTML = '<span class="text-green-700 font-semibold">Selected conference fee: Free (Special code applied - 100% discount)</span>';
          } else if (fee && Number(fee.usd) <= 0) {
            selectedFeeEl.textContent = 'Selected conference fee: Free (no payment required)';
          } else if (fee) {
            const baseUsd = Number(fee.usd);
            const baseVnd = Number(fee.vnd);
            if (isOnePay) {
              const feeUsd = Math.round(baseUsd * 0.06 * 100) / 100;
              const totalUsd = Math.round((baseUsd + feeUsd) * 100) / 100;
              const feeVnd = Math.round(baseVnd * 0.06);
              const totalVnd = baseVnd + feeVnd;
              selectedFeeEl.innerHTML = `Selected conference fee: ${baseUsd.toFixed(2)} USD (${new Intl.NumberFormat('en-US').format(baseVnd)} VND) + 6% OnePay fee: ${feeUsd.toFixed(2)} USD (${new Intl.NumberFormat('en-US').format(feeVnd)} VND) &rarr; <strong>Total: ${totalUsd.toFixed(2)} USD / ${new Intl.NumberFormat('en-US').format(totalVnd)} VND</strong>`;
            } else {
              selectedFeeEl.innerHTML = `Selected conference fee: ${baseUsd.toFixed(2)} USD / ${new Intl.NumberFormat('en-US').format(baseVnd)} VND`;
            }
          } else {
            selectedFeeEl.textContent = '';
          }
        };

        window.__updateRegistrationFee = updateFee;

        participantEl.addEventListener('change', () => { toggleStudentProof(); updateFee(); });
        document.querySelectorAll('input[name=payment_method]').forEach(el => el.addEventListener('change', updateFee));

        toggleStudentProof();
        updateFee();

        // Keep session alive while the user is filling the registration form
        setInterval(() => {
          fetch(@js(route('home')), { method: 'HEAD', credentials: 'same-origin' }).catch(() => {});
        }, 10 * 60 * 1000);
      })();
    </script>
  @endpush
@endsection

