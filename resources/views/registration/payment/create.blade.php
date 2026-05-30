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
      'bank_code' => '',
      'language' => 'en',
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
      'passport_number' => '',
      'phone' => '+84 912 345 678',
      'email' => 'test@example.com',
      'dietary_requirement' => 'None',
      'participant_type' => 'delegate',
      'bank_code' => 'VNBANK',
      'language' => 'en',
    ];
  @endphp

  <section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" x-data="{ title: '{{ old('title', $defaults['title']) }}', dietary_requirement: '{{ old('dietary_requirement', $defaults['dietary_requirement']) }}' }">
      <h1 class="text-4xl font-bold text-gray-900 mb-2">Registration Form</h1>
      <p class="text-gray-600 mb-8">
        Complete the form below to register for ICDSAIA 2026. Fields marked with * are required.
      </p>

      <form action="{{ route('registration.payment.store') }}" method="post" enctype="multipart/form-data"
        class="space-y-8">
        @csrf
        <input type="hidden" name="language" value="{{ old('language', $defaults['language']) }}">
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
              <label for="other_title" class="block text-sm font-medium text-gray-700 mb-1">Other title *</label>
              <input type="text" name="other_title" id="other_title" value="{{ old('other_title') }}"
                :required="title === 'Other'" :disabled="title !== 'Other'"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
              @error('other_title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
          </div>

          <div>
            <label for="affiliation" class="block text-sm font-medium text-gray-700 mb-1">Affiliation / Organization
              *</label>
            <input type="text" name="affiliation" id="affiliation" value="{{ old('affiliation', $defaults['affiliation']) }}" required
              class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
            @error('affiliation')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>

          <div>
            <label for="home_address" class="block text-sm font-medium text-gray-700 mb-1">Home Address / Residential
              Address *</label>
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
              <label for="swift_code" class="block text-sm font-medium text-gray-700 mb-1">SWIFT Code / SWIFT-BIC
                *</label>
              <input type="text" name="swift_code" id="swift_code" value="{{ old('swift_code', $defaults['swift_code']) }}" required
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
              @error('swift_code')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
          </div>

          <div class="grid gap-4 sm:grid-cols-2">
            <div>
              <label for="bank_account_number" class="block text-sm font-medium text-gray-700 mb-1">Bank Account Number
                *</label>
              <input type="text" name="bank_account_number" id="bank_account_number"
                value="{{ old('bank_account_number', $defaults['bank_account_number']) }}" required
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
              @error('bank_account_number')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
              <label for="account_holder_name" class="block text-sm font-medium text-gray-700 mb-1">Account Holder Name
                *</label>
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
              <label for="passport_number" class="block text-sm font-medium text-gray-700 mb-1">Passport Number</label>
              <input type="text" name="passport_number" id="passport_number" value="{{ old('passport_number', $defaults['passport_number']) }}"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
              @error('passport_number')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
          </div>

          <div id="passport-upload-section" class="hidden">
            <label for="passport" class="block text-sm font-medium text-gray-700 mb-1">Upload your Passport *</label>
            <input type="file" name="passport" id="passport" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-sm">
            <p class="text-xs text-gray-500 mt-1">Allowed formats: .jpg, .jpeg, .png, .pdf</p>
            @error('passport')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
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
              <label for="dietary_requirement" class="block text-sm font-medium text-gray-700 mb-1">Special dietary
                requirement *</label>
              <select x-model="dietary_requirement" name="dietary_requirement" id="dietary_requirement" required
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                @foreach ($dietaryRequirements as $option)
                  <option value="{{ $option }}" @selected(old('dietary_requirement', $defaults['dietary_requirement']) === $option)>{{ $option }}
                  </option>
                @endforeach
              </select>
            </div>
            <div x-show="dietary_requirement === 'Other'" x-cloak>
              <label for="dietary_other" class="block text-sm font-medium text-gray-700 mb-1">Other dietary
                requirement *</label>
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
                      <td class="px-3 py-2">{{ $fee['usd'] }} USD / {{ number_format($fee['vnd']) }} VND</td>
                    @endforeach
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          <div class="grid gap-4 sm:grid-cols-2">
            {{-- <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Registration period</label>
              @if ($registrationOpen)
              <input type="hidden" name="category" id="category" value="{{ $currentCategory }}">
              <p class="rounded-lg border border-primary/20 bg-primary/5 px-3 py-2 text-sm text-gray-900">
                <span class="font-semibold">{{ $categories[$currentCategory]['label'] }}</span>
                <span class="text-gray-600">({{ $categories[$currentCategory]['dates'] }})</span>
              </p>
              <p class="text-xs text-gray-500 mt-1">Determined automatically based on the current date.</p>
              @else
              <p class="rounded-lg border border-amber-300 bg-amber-50 px-3 py-2 text-sm text-amber-900">
                Registration is not open at this time. Please check back during an active registration period.
              </p>
              @endif
              @error('category')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div> --}}
            <div>
              <label for="participant_type" class="block text-sm font-medium text-gray-700 mb-1">Participant type
                *</label>
              <select name="participant_type" id="participant_type" required
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                @foreach ($participantTypes as $key => $item)
                <option value="{{ $key }}" @selected(old('participant_type', $defaults['participant_type']) === $key)>{{ $item['label'] }}
                </option>
                @endforeach
              </select>
            </div>
          </div>

          <p id="selected-fee" class="text-sm font-semibold text-primary"></p>

          <div id="student-proof-section" class="hidden">
            <label for="student_proof" class="block text-sm font-medium text-gray-700 mb-1">Proof of Student Status
              *</label>
            <input type="file" name="student_proof" id="student_proof" accept=".jpg,.jpeg,.png,.pdf"
              class="w-full text-sm">
            <p class="text-xs text-gray-500 mt-1">Enrollment Verification / Certificate of Enrollment. Allowed: .jpg,
              .jpeg, .png, .pdf</p>
            @error('student_proof')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>
        </div>

        {{-- 3. Payment Method (VNPAY) --}}
        <div class="rounded-xl border border-gray-200 p-6 space-y-4">
          <h2 class="text-xl font-bold text-gray-900">3. Payment Method</h2>

          <p class="text-sm text-gray-600">
            Payment is processed via VNPAY. Some errors that may cause a transaction to fail include incorrect card information,
            payment exceeding the card limit, or payment declined by the issuing bank. In the event of a failed payment,
            please contact the issuing bank to verify and confirm the purpose of the transaction, if necessary.
          </p>

          <div>
            <p class="text-sm font-medium text-gray-700 mb-2">VNPAY payment type *</p>
            <div class="space-y-2">
              @foreach ($vnpayBankCodes as $code => $label)
                <label class="flex items-start gap-3 cursor-pointer">
                  <input type="radio" name="bank_code" value="{{ $code }}" class="mt-1"
                    @checked(old('bank_code', $defaults['bank_code']) === $code)>
                  <span class="text-sm text-gray-700">{{ $label }}</span>
                </label>
              @endforeach
            </div>
            @error('bank_code')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>
        </div>

        <div class="flex flex-wrap gap-4">
          <button type="submit" @disabled(!$registrationOpen)
            class="inline-flex items-center justify-center rounded-lg bg-primary px-6 py-2.5 text-sm font-bold text-white hover:bg-primary-dark disabled:opacity-50 disabled:cursor-not-allowed">
            Submit Registration
          </button>
          <a href="{{ route('registration.payment.check') }}"
            class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-6 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
            Check payment status
          </a>
        </div>
      </form>
    </div>
  </section>

  @push('scripts')
    <script>
      (function () {
        const fees = @json($fees);
        const currentCategory = @json($currentCategory);
        const countryEl = document.getElementById('country');
        const participantEl = document.getElementById('participant_type');
        const categoryEl = document.getElementById('category');
        const passportSection = document.getElementById('passport-upload-section');
        const studentSection = document.getElementById('student-proof-section');
        const selectedFeeEl = document.getElementById('selected-fee');

        const togglePassport = () => {
          const show = countryEl.value && countryEl.value !== 'Vietnam';
          passportSection.classList.toggle('hidden', !show);
          const passportInput = document.getElementById('passport');
          const passportNumberInput = document.getElementById('passport_number');
          passportInput.required = show;
          passportInput.disabled = !show;
          passportNumberInput.required = show;
          passportNumberInput.disabled = !show;
        };

        const toggleStudentProof = () => {
          const show = participantEl.value === 'student';
          studentSection.classList.toggle('hidden', !show);
          const studentProofInput = document.getElementById('student_proof');
          studentProofInput.required = show;
          studentProofInput.disabled = !show;
        };

        const updateFee = () => {
          const category = categoryEl?.value || currentCategory;
          const fee = category ? fees[category]?.[participantEl.value] : null;
          if (fee) {
            selectedFeeEl.textContent = `Selected fee: ${fee.usd} USD / ${new Intl.NumberFormat('en-US').format(fee.vnd)} VND`;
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